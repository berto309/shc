<?php
require_once '../../../includes/links/session.php';
require_once '../../../includes/links/role-access-constants.php';
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/links/config.php';
require_once '../../../includes/class/Mail.php';
require_once '../../../includes/class/SMS.php';
require_once '../../../includes/class/PDF.php';
require_once('../../function/functions.php');

use PHPMailer\PHPMailer\Exception;

require_once './../../../vendor/autoload.php';


if(cannot(ALL_BILLS)) {
    
  // redirect to error 403 page if user does not have access rights/permission
  production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
  return;
}


$billId = mysqli_real_escape_string($conn, $_POST['billId']);
$account_no = mysqli_real_escape_string($conn, $_POST['account_no']);
$amount = mysqli_real_escape_string($conn, $_POST['amount']);
$creditBalance = mysqli_real_escape_string($conn, $_POST['credit_balance']);
$creditBalancePayMethod = mysqli_real_escape_string($conn, $_POST['credit_bal_paymethod']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$consolidatedId = mysqli_real_escape_string($conn, $_POST['consolidated_batchid']);
$arrears = isset($_POST['arrears']) ? mysqli_real_escape_string($conn, $_POST['arrears']) : 0; // total arrears on single bill
$notify = inputValue($_POST['notify_via']);
$phone = inputValue($_POST['payer_contact']);
$message = '';


 $totalAmountToBePaid = 0;
 $totalOutStandConsolidatedAmt = 0;
 $totalConsolidatedBillAmount = 0;
 $totalArrearsOnBill = 0;
 $allConsolidatedBills = [];

  $data = [
      'bill_detail' => [],
      'consolidated_bills' => [],
      'outstand_consolidated_bill_amount' => 0,
      'amount_tobe_paid' => 0,
      'consolidated_bill_amount' => [],
      'arrears_on_bill' => 0,
      'account_balance' => 0
  ];


if ($_SERVER['REQUEST_METHOD'] === "POST") {
try {

    $allConsolidatedBillsQuery = new Builder($db);

      if($notify === EMAIL) {

        try {
              
      $billDetail = (new Builder($db))->table('billings')
            ->join(table: 'estate_owners', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
            ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id', type: 'LEFT')
            ->select(columns: [
                'billings.id',
                'billings.type',
                'client',
                'client_contact',
                'estate_owners.id as owner',
                'estate_owners.owner_wallet',
                'estate_owners.phone',
                'estate_owners.email',
                'estates.estate_address', 
                'estates.account_no',
                'billings.class',
                'billings.bill_amount',
                '(select name from estate_codes where id = estates.estate_code_id) as estate_name',
                'estates.lease_expiry_date',
                'estates.file_no',
                'outstanding_amount',
                'billings.bill_generated_date',
                'billings.inv_no',
                'billings.bill_year',
                'billings.paid_amount',
                'billings.credit_balance',
                'billings.credit_bal_paymethod',
                'billings.discount',
                'billings.penalty',
                'billings.bill_type',
                'billings.bill_year',
                'billings.consolidated_batchid',
                'billings.from_year',
                'billings.to_year',
                '(bill_amount - paid_amount + penalty - discount) as bill_outstanding'
            ])
            ->where('billings.inv_no', $billId)
            ->firstOrFail();


            $data['bill_detail'] = $billDetail;

        } catch (\Exception $e) {
           echo "<script>alert('Error getting bill'); window.location='../../../pages/billings/bill-details.php?id=$billId'</script>";
        }
       
      }

        $outStandingBalanceQuery  = new Builder($db);

       // Outstanding Account Balance
    $estateOwnerOutstandingAmount =  $outStandingBalanceQuery->table('estate_owners')
    ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
    ->where('billings.estate_owner_id', $billDetail['owner'])
    ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
    ->whereNull('billings.type')
    ->sum(column: "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount)");

    $accountBal = $estateOwnerOutstandingAmount - $billDetail['owner_wallet'];


  
    if(strlen($consolidatedId) > 0) {
      // consolidated bill
      $allConsolidatedBills = $allConsolidatedBillsQuery->table('billings')
                                          ->where('consolidated_batchid', $consolidatedId)
                                          ->select([
                                              'id',
                                              'inv_no',
                                              'bill_amount',
                                              'paid_amount',
                                              'bill_type',
                                              'bill_year',
                                              'type',
                                              '(bill_amount - paid_amount + penalty - discount) as bill_outstanding'
                                          ])
                                          ->get();

        $filteredConsolidatedBills = array_filter($allConsolidatedBills,function($item){
          return $item['bill_outstanding'] > 0;
        });
      
       
        $totalOutStandConsolidatedAmt = array_reduce($allConsolidatedBills, function($carry, $bill){
            return $carry + $bill['bill_outstanding'];
        }, 0);

         $totalConsolidatedBillAmount = array_reduce($allConsolidatedBills, function($carry, $bill){
                        return $carry + $bill['bill_amount'];
        }, 0);
                



        if($notify === EMAIL) {
          $data['consolidated_bills'] = $allConsolidatedBills;
          $data['outstand_consolidated_bill_amount'] = $totalOutStandConsolidatedAmt;
          $data['consolidated_bill_amount'] = $totalConsolidatedBillAmount;
        }

        $message = 'Dear '.$name;

        if($totalOutStandConsolidatedAmt == 0) {

          $message .= ", All outstanding amounts paid for this bill $billId (CONSOLIDATED) ";

           if($account_no) {
            $message .= ' on your property with account number ' . $account_no . '.';
          } 
          
        } else {

            $message .= ', The following bills have outstanding amounts to be paid for.';

        }

          
            foreach($filteredConsolidatedBills as $bill) {
                  $message .= $bill['bill_type'] . ' '. $bill['bill_year'] . ' with amount GHS ' . number_format($bill['bill_outstanding'], 2) . '. ';
                }


             if($totalOutStandConsolidatedAmt > 0) {

            if($account_no) {

              $message .= 'These bills are to be paid on your property with account number ' . $account_no . ' of outstanding amount of GHS '.$amount.' .';
            }

          }

          if($notify === EMAIL) {

            $data['outstand_consolidated_bill_amount'] = $totalOutStandConsolidatedAmt;

          }
             
          $message .= 'Total Outstanding Amount GHS '. number_format($totalOutStandConsolidatedAmt,2) . '. ';

    }  else {
        // single bill
          
      
        $message = 'Dear '.$name;

        if($amount > 0) {

          if($account_no) {
            $message .= ' on your property with account number ' . $account_no . ' of outstanding amount of GHS '. number_format($amount,2) .' .';
          } else {
            $message .=  ' of outstanding amount of GHS '. number_format($amount, 2) .' .';
          }
        } else {

             $message .= ", All outstanding amounts paid for this bill $billId  ";
            if($account_no) {
            $message .= ' on your property with account number ' . $account_no . '.';
          } 
        }



        
        if($notify === EMAIL) {
          $data['arrears_on_bill'] = $arrears;
          $data['amount_tobe_paid'] = $amount;
          $data['account_balance'] = $accountBal;
         
        }
    }

      

                    
                if ($notify === EMAIL) {

                   $message .= 'Please find attached more details of bill. For further assistance, feel free to reach out.';

                  // Generate PDF and Send email
                  try {

                    $id = generateShortId();
                    $file = "bill-" . $id . '.pdf';
                    
                    $billPdf = Pdf::generate(data: $data, template: "templates/pdf/bill-pdf-template.php", file: $file);
              
                    $subject = 'SHC Portal';

                    $attachments = [
                      [ 
                        'path' => $billPdf,
                        'name' => "bill-" . $id
                      ]
                    ];

                    $mail = new Mail();
                    $sent = $mail->send(to: $email, subject: $subject, body: $message, attachments: $attachments);

            
                  } catch (Exception $e) {
                    
                    echo "<script>alert('Failed to send email.'); window.location='../../../pages/billings/bill-details.php?id=$billId'</script>";
                    return;
                  }

              } else  {

              try {
                                
                // send sms          
                $sms = new SMS();
                $sms->sendSMS(phone: $phone, message: $message);
                
              } catch (\Exception $e) {
                unset($_SESSION['id']);
                echo "<script>alert('Failed to send SMS'); window.location='../../../pages/billings/bill-details.php?id=$billId'</script>";
                return;
              }

              }
       
          
                                                       
              $AuditQuery = new Builder($db);
              $AuditQuery->table('audit_trail')->insert(data: [
                  'user_id' => $login_userid,
                  'action' => 'Send Bill to estate owner via ' . $notify,
                  'audit_type' => USER_AUDIT,
                  'role_name' => $login_roleName,
                  'module' => BILLING_MANAGEMENT,
                  'status' => 'Success',
                  'description' => "$login_session sent bill $billId to $name via $notify with message: $message.",
                  'ip_address' => $_SERVER['REMOTE_ADDR'],
                  'channel' => 'Web'
              ]);

  echo "<script>alert('Message sent successfully'); window.location='../../../pages/billings/bill-details.php?id=$billId'</script>";
   

    
} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     unset($_SESSION['id']);
     header('location' . $_SERVER['HTTP_REFERER']);

 } else {
     // Handle other PDO exceptions 
     $msg = "Error: " . $e->getMessage();
     dd($msg);
     notify('danger', $msg);
     unset($_SESSION['id']);
     header('location' . $_SERVER['HTTP_REFERER']);
 }
}

}