<?php
require_once '../../../includes/links/session.php';
require_once '../../../includes/links/role-access-constants.php';
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/links/config.php';
require_once '../../../includes/class/Mail.php';
require_once '../../../includes/class/SMS.php';
require_once '../../../includes/class/PDF.php';
require_once '../../../includes/class/Date.php';
require_once('../../function/functions.php');

use PHPMailer\PHPMailer\Exception;

require_once './../../../vendor/autoload.php';


if(cannot(ALL_BILLS)) {
    
  // redirect to error 403 page if user does not have access rights/permission
  production() ? header('location: ' . '../..../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
  return;
}



$account_no = mysqli_real_escape_string($conn, $_POST['account_no']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$notify = inputValue($_POST['notify_via']);
$phone = inputValue($_POST['payer_contact']);
$yearFrom = inputValue($_POST['year_from']);
$yearTo = inputValue($_POST['year_to']);
$message = '';





  $data = [
      'bill_detail' => [],
      'total_bills' => 0,
      'total_discount' => 0,
      'total_penalty' => 0,
      'total_paid' => 0,
      'total_penalty' => 0,
      'total_outstand' => 0,
      'amount_tobe_paid' => 0,
      'lease_expiry_date' => null,
      'is_multiple' => null,
      'year_range' => isset($yearTo) ? $yearFrom . ' - ' . $yearTo : $yearFrom,
      'account_balance' => 0,
      'total_cash_credits' => 0
  ];

if ($_SERVER['REQUEST_METHOD'] === "POST") {

try {

     $estPropQuery = new Builder($db);
     $totalArrearsOnBillQuery = new Builder($db);

    try {
        $estProp = $estPropQuery->table('estates')->where('account_no', $account_no)->select(['id', 'estate_owner_id'])->firstOrFail();
        
        $estateId = $estProp['id'];
        $clientId = $estProp['estate_owner_id'];

    } catch (\Exception) {
        echo "<script>alert('Estate not selected!'); window.location='../../../pages/estates/view-estate.php?id=$account_no'</script>";
        return;
    }

     if(isset($yearTo)) {
        if($yearFrom > $yearTo) {
          
            echo "<script>alert('Bill Year From cannot be greater than Bill Year To'); window.location='../../../pages/estates/view-estate.php?id=$account_no'</script>";
            return;
        }
    }

    try {

        $billQuery = new Builder($db);

        $invoiceQuery =  $billQuery->table('estate_owners')->select(columns: [
            "estates.id",
            "estate_owners.id as owner", 
            "CONCAT(estate_owners.owner_title, ' ', estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client",
            'client_contact',
            'estate_owners.country_code',
            'estate_owners.phone',
            "email",
            "estates.account_status", 
            "estate_owners.owner_wallet",
            "estates.account_no",
            "estates.estate_address",
            "estates.lease_expiry_date",
            "billings.bill_amount",
            "billings.class",
            "billings.penalty",
            "billings.discount",
            "billings.paid_amount",
            "billings.credit_balance",
            "billings.credit_bal_paymethod",
            "billings.bill_generated_date",
            "billings.inv_no",
            "billings.bill_year",
            "billings.bill_type",
            "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt"
        ])
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->where('billings.estate_id', $estateId)
        ->whereNull('billings.type');

        if(isset($yearTo)){
          $invoiceQuery->where('bill_year', '>=', $yearFrom)
                      ->where('bill_year', '<=', $yearTo);

        } else {
            $invoiceQuery->where('bill_year', '>=', $yearFrom);
        }
        
          $invoices = $invoiceQuery->orderBy('billings.bill_year', 'DESC')->get();
       
          $estProp = $invoices[0] ?? [];

          $isBillMultiple = count($invoices) > 1 ?  true : false;
        
         // if "from" and "to" have values in query parameter we use the "to" to check for total arrears
         // otherwise we use the first invoice bill year (since invoices are ordered DESC) to check for total arrears
         $firstInvoice = $estProp;
         $selectedYear = isset($yearTo) ? $yearTo : $firstInvoice['bill_year'];
         $totalArrearsBindings = [$estateId, $selectedYear];
         $totalArrearsSql = "SELECT IFNULL(SUM(bill_amount - paid_amount + penalty - discount),0) AS arrears FROM billings WHERE (bill_amount - paid_amount + penalty - discount) > 0 AND estate_id = ? AND bill_year < ? AND billings.type IS NULL";
         $totalBillRangeArrears = $totalArrearsOnBillQuery->statement(sql: $totalArrearsSql, bindings: $totalArrearsBindings, first: true);
       

         $outStandingBalanceQuery  = new Builder($db);

         // Outstanding Account Balance
        $estateOwnerOutstandingAmount =  $outStandingBalanceQuery->table('estate_owners')
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->where('billings.estate_owner_id', $estProp['owner'])
        ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
        ->whereNull('billings.type')
        ->sum(column: "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount)");

        $accountBal = $estateOwnerOutstandingAmount - $estProp['owner_wallet'];

       
        $billAmounts = array_column($invoices, 'bill_amount');
        $penaltyAmounts = array_column($invoices, 'penalty');
        $paidAmounts = array_column($invoices, 'paid_amount');
        $discountAmounts = array_column($invoices, 'discount');
        $outStandingAmounts = array_column($invoices, 'out_amt');
   
        
        $totalBillAmount = array_reduce($billAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalPenaltyAmount = array_reduce($penaltyAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalPaidAmount = array_reduce($paidAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalOutstandingAmount = array_reduce($outStandingAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalDiscountAmount = array_reduce($discountAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);    
        
         $cashCredits = array_filter($invoices, function($item){
            return $item['credit_bal_paymethod'] === CASH;
        });

        $totalCashCredits = array_reduce($cashCredits, function($carry, $item){
            return $carry + $item['credit_balance'];
        }, 0);

        $totalArrears = $totalBillRangeArrears['arrears'];

        $totalAmountToBePaid = $totalArrears + $totalOutstandingAmount;
    
    }  catch (\PDOException  $e) {
     if ($e->getCode() == '23000') {
         // Handle unique constraint violation
         $msg =  "Duplicate entry. Please enter unique values.";
         notify('danger', $msg);
     } else {

         // Handle other PDO exceptions
         $msg =  "Error: " . $e->getMessage();

     }
    }


          
      
        $message = 'Dear '.$name;


        if($notify === EMAIL) {
          
          if(isset($yearTo)) {
            $message .= ', Your total bill year range summary of bills on ' . $account_no . ' from ' . $yearFrom . ' to ' . $yearTo . '. ';
          } else {
            $message .= ', Your total bill year range summary of bills on ' . $account_no . ' from ' . $yearFrom . '. ';
          }

        } else {

          
          if(isset($yearTo)) {
            $message .= ', Your total bill year range summary of bills on ' . $account_no . ' from ' . $yearFrom . ' to ' . $yearTo . ' is as follows. ';
          } else {
            $message .= ', Your total bill year range summary of bills on ' . $account_no . ' from ' . $yearFrom . ' is as follows. ';
          }
          
        }
        



        
        if($notify === EMAIL) {
          $data['bill_detail'] = $estProp;
          $data['total_bills'] = $totalBillAmount;
          $data['total_discount'] = $totalDiscountAmount;
          $data['total_penalty'] = $totalPenaltyAmount;      
          $data['total_paid'] = $totalPaidAmount;
          $data['total_outstand'] = $totalOutstandingAmount;      
          $data['total_arrears'] = $totalArrears;
          $data['amount_tobe_paid'] = $totalAmountToBePaid;
          $data['account_balance'] = $accountBal;
          $data['total_cash_credits'] = $totalCashCredits;
          $data['is_multiple'] = $isBillMultiple;      
     

        } else {
          $message .= 'Total Bills: GHS ' . number_format($totalBillAmount) . '. ';
          $message .= 'Total Discount: GHS ' . number_format($totalDiscountAmount) . '. ';
          $message .= 'Total Penalty: GHS ' . number_format($totalPenaltyAmount) . '. ';
          $message .= 'Total Payments: GHS ' . number_format($totalPaidAmount) . '. ';
          $message .= 'Total Arrears: GHS ' . number_format($totalArrears) . '. ';

          if($accountBal > 0) {

            $message .= 'Total Amount Due : GHS ' . number_format($totalAmountToBePaid) . '. ';
            $message .= 'Total Amount Due Credit : GHS ' . number_format(0) . '. ';
          } else {

            $message .= 'Total Amount Due : GHS ' . number_format(0) . '. ';
            $message .= 'Total Amount Due Credit : GHS ' . number_format($totalCashCredits) . '. ';
          }

        }
    


      

                    
                if ($notify === EMAIL) {

                  // Generate PDF and Send email
                  try {

                    $id = generateShortId();
                    $file = "bill-" . $id . '.pdf';
                    
                    
                    $billPdf = Pdf::generate(data: $data, template: "templates/pdf/bill-range-pdf-template.php", file: $file);
              
                    $subject = 'SHC Portal';

                    $attachments = [
                      [ 
                        'path' => $billPdf,
                        'name' => "bill-range-" . $id
                      ]
                    ];

                    $mail = new Mail();
                    $sent = $mail->send(to: $email, subject: $subject, body: $message, attachments: $attachments);

            
                  } catch (Exception $e) {
                    
                    echo "<script>alert('Failed to send email.'); window.location='../../../pages/estates/view-estate.php.php?id=$account_no'</script>";
                    return;
                  }

              } else  {

              try {
                                
                // send sms          
                $sms = new SMS();
                $sms->sendSMS(phone: $phone, message: $message);
                
              } catch (\Exception $e) {
                unset($_SESSION['id']);
                echo "<script>alert('Failed to send SMS'); window.location='../../../pages/estates/view-estate.php.php?id=$account_no'</script>";
                return;
              }

              }
       
          
                                                       
              $AuditQuery = new Builder($db);
              $AuditQuery->table('audit_trail')->insert(data: [
                  'user_id' => $login_userid,
                  'action' => 'Send year range of bills to estate owner via ' . $notify,
                  'audit_type' => USER_AUDIT,
                  'role_name' => $login_roleName,
                  'module' => BILLING_MANAGEMENT,
                  'status' => 'Success',
                  'description' => "$login_session sent year range of bills to $name via $notify with message: $message.",
                  'ip_address' => $_SERVER['REMOTE_ADDR'],
                  'channel' => 'Web'
              ]);

  echo "<script>alert('Message sent successfully'); window.location='../../../pages/estates/view-estate.php?id=$account_no'</script>";
   

    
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