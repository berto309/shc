<?php
require_once('../../links/session.php');
require_once '../../../includes/links/role-access-constants.php';
require_once('../../function/functions.php');
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/class/Mail.php';
require_once '../../../includes/class/SMS.php';


if(cannot(DISTRIBUTE_GROUND_RENT_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/error/403.php');
    
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
 
    $year = $_POST['year'];

    $billQuery = new Builder($db); 
   
      $invoices =  $billQuery->table('estate_owners')->select(columns: [
        "estates.id",
        "estates.account_no",
        "estate_owners.id as owner", 
        "CONCAT(estate_owners.owner_title, ' ' , estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client",
        "estate_owners.phone as client_contact", 
        "estate_owners.email", 
        "billings.inv_no",
        "billings.bill_amount",
        "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt",
        "billings.bill_year"
    ])
    ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
    ->where('billings.bill_year', $year)
    ->whereNull('billings.type')
    ->orderBy('billings.id', 'DESC')
    ->get();



        $notifyVia = $_POST['notify_via'];

     

        if (!in_array($notifyVia, [SMS,EMAIL,BOTH])) {

            if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                echo "<script>alert('Select valid way to distribute bills!'); window.location='../../../../pages/billings/billing-dashboard.php'</script>";
                return;
            }else {
                echo "<script>alert('Select valid way to distribute bills!'); window.location='../../../../pages/billings/all-bills.php'</script>";
                return;
            }
        }

        
        if (count($invoices) == 0) {

            if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                echo "<script>alert('No bills generated for this year!'); window.location='../../../../pages/billings/billing-dashboard.php'</script>";
                return;
            } else {
                echo "<script>alert('No bills generated for this year!'); window.location='../../../../pages/billings/all-bills.php'</script>";
                return;
            }
        }
  
      
        try {
            
         
            if ($notifyVia === EMAIL) {

                // Send an email
                
                foreach($invoices as $index => $inv) {
              

                    try {

                        $subject = 'SHC Portal';
                        $name = $inv['client'];
                        $email = $inv['email'];
                        $billId = $inv['inv_no'];
                        $account_no = $inv['account_no'];
                        $amount = $inv['bill_amount'];
                        $phone = $inv['client_contact'];

                        $message = "Dear $name, A new bill of ID $billId has been generated on your property with account number $account_no of an amount of GHS $amount";
                        
                        $mail = new Mail();
                        $sent = $mail->send(to: $email, subject: $subject, body: $message);
              
                    } catch (Exception $e) {
                      
                        if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                            echo "<script>alert('Fail to send email!'); window.location='../../../../pages/billings/billing-dashboard.php'</script>";
                            return;
                        }else {
                            echo "<script>alert('Fail to send email!'); window.location='../../../../pages/billings/all-bills.php'</script>";
                            return;
                        }
                    }
                }
    
          
     } else if($notifyVia === SMS) {
         
        foreach($invoices as $index => $inv) {

          try {
            $billId = $inv['inv_no'];
            $account_no = $inv['account_no'];
            $phone = $inv['client_contact'];
            $name = $inv['client'];
            $amount = $inv['bill_amount'];

            $message = "Dear $name, A new bill of ID $billId has been generated on your property with account number $account_no of an amount of GHS $amount";
          
            $sms = new SMS();
            $sms->sendSMS(phone: $phone, message: $message);


            
  
          } catch (\Exception $e) {
            
            if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                echo "<script>alert('Failed to send SMS!'); window.location='../../../../pages/billings/billing-dashboard.php'</script>";
                return;
            }else {
                echo "<script>alert('Failed to send SMS!'); window.location='../../../../pages/billings/all-bills.php'</script>";
                return;
            }
          }

        }
  
     } else {
  
           foreach($invoices as $index => $inv) {
                // Send an email
                try {
                 
                    $subject = 'SHC Portal';
                    $name = $inv['client'];
                    $email = $inv['email'];
                    $billId = $inv['inv_no'];
                    $account_no = $inv['account_no'];
                    $phone = $inv['client_contact'];
                    $amount = $inv['bill_amount'];

                    $message = "Dear $name, A new bill of ID $billId has been generated on your property with account number $account_no of an amount of GHS $amount";
                    
                    $mail = new Mail();
                    $sent = $mail->send(to: $email, subject: $subject, body: $message);
          
                } catch (Exception $e) {
                 
                    if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                        echo "<script>alert('Failed to send e-mail!'); window.location='../../../../pages/billings/billing-dashboard.php'</script>";
                        return;
                    }else {
                        echo "<script>alert('Failed to send e-mail!'); window.location='../../../../pages/billings/all-bills.php'</script>";
                        return;
                    }
                }

            }
  
            foreach($invoices as $index => $inv) {

                try {
                
                    $billId = $inv['inv_no'];
                    $account_no = $inv['account_no'];
                    $phone = $inv['client_contact'];
                    $name = $inv['client'];
                    $amount = $inv['bill_amount'];
        
                    $message = "Dear $name, A new bill of ID $billId has been generated on your property with account number $account_no of an amount of GHS $amount";
                
                    $sms = new SMS();
                 $sms->sendSMS(phone: $phone, message: $message);
                 
                 
                 
              } catch (\Exception $e) {
                 
                if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                    echo "<script>alert('Failed to send SMS'); window.location='../../../../pages/billings/billing-dashboard.php'</script>";
                    return;
                }else {
                    echo "<script>alert('Failed to send SMS'); window.location='../../../../pages/billings/all-bills.php'</script>";
                    return;
                }
              }

            }
     }


           
     $AuditQuery = new Builder($db);
     $AuditQuery->table('audit_trail')->insert(data: [
         'user_id' => $login_userid,
         'action' => 'Distribute Ground Rent Bills',
         'audit_type' => USER_AUDIT,
         'role_name' => $login_roleName,
         'module' => BILLING_MANAGEMENT,
         'status' => 'Success',
         'description' => "$login_session distributed ground rent bills to estate owners via $notifyVia.",
         'ip_address' => $_SERVER['REMOTE_ADDR'],
         'channel' => 'Web'
     ]);
  
     if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
        echo "<script>alert('Bulk Bill Distribution has been completed succcessfully!'); window.location='../../../pages/billings/billing-dashboard.php'</script>";
        return;
    }else {
        echo "<script>alert('Bulk Bill Distribution has been completed succcessfully!'); window.location='../../../pages/billings/all-bills.php'</script>";
        return;
    }


        }  catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                $msg =  "Duplicate entry. Please enter unique values.";
                notify('danger', $msg);
            } else {
       
                // Handle other PDO exceptions
                $msg =  "Error: " . $e->getMessage();
       
                notify('danger', $msg);
                
                if (str_contains($_SERVER['HTTP_REFERER'], 'billing-dashboard')) {
                    echo "<script>alert('Bulk Bill Distribution has failed! window.location='../../../pages/billings/billing-dashboard.php'</script>";
                    return;
                } else {
                    echo "<script>alert('Bulk Bill Distribution has failed! window.location='../../../pages/billings/all-bills.php'</script>";
                    return;
                }
       
            }
           }

        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



