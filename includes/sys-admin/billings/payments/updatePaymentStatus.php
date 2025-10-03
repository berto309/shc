<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/function/functions.php';

if(cannot(UPDATE_PAYMENT_HISTORIES_STATUS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        // Proceed with further processing (e.g., saving to database)
         $status = $_POST['status'];
         
            if(!in_array($status, [SUCCESS, CANCELLED])) {
            echo "<script>alert('Invalid status entered!'); window.location='../../../../pages/transactions/all-payment-histories.php'</script>";
            return;
        }
       
        try {
            $smsTempQuery = new Builder($db);
            $smsTempMsg = $smsTempQuery->table('msg_templates')->where('template_name', CHEQUE_PAYMENT_CLEARS_SMS)->select('template_text')->firstOrFail();
            
            $smsTemplate = $smsTempMsg['template_text'];
            
        } catch (\Exception $e) {

            echo "<script>alert('Cheque Payment clears SMS template not found'); window.location='../../../../pages/transactions/all-payment-histories.php'</script>";
            return;
        }
             
        $payQuery  = new Builder($db);
        $payBillsQuery = new Builder($db);
        $payHistoryQuery = new Builder($db);
        $paymentsQuery = new Builder($db);
        $ownerQuery = new Builder($db);
        $updatePaymentQuery = new Builder($db);
        $updatePayHistoryQuery = new Builder($db);
        $oldBillUpdateQuery = new Builder($db);
        $oldBillPayQuery = new Builder($db);
        $oldBillsPayments = [];
        $oldBillUpdates = [];
        
        try {

         
            // 5000
            // 3000
            // 2000
         
        
            $payHistory = $payHistoryQuery->table('payment_histories')->where('id', $id)->firstOrFail();
    
            $amount = $payHistory['amount'];
            $transacID = $payHistory['transaction_id'];

            $payments = $paymentsQuery->table('payments')->where('transaction_id', $transacID)->where('status', PENDING)->select(['id','billing_id', 'estate_owner_id', 'amount', 'status'])->orderBy('id')->get();
            
            $billIds = array_values(array_column($payments, 'billing_id'));
        
            $payables = $payBillsQuery->table('billings')
            ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id', type: 'LEFT')
            ->whereIn('billings.id', $billIds)
            ->select(columns: [
                "billings.id", 
                "inv_no", 
                "bill_amount", 
                "bill_year", 
                "billings.paid_amount", 
                "billings.credit_balance",
                "billings.credit_bal_paymethod",
                "client",
                "client_contact",
                "billings.penalty", 
                "billings.discount", 
                "bill_generated_date",
                "estates.account_no",
                "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amount",
                "billings.estate_owner_id",
                "billings.estate_id"
            ])->orderBy('billings.bill_year')->get();
         
         
            $oldBillsPayments = [];
            $oldBillUpdates = [];
            $smsTemps = [];
            $estOwnerId = $payments[0]['estate_owner_id'];

            $owner = $ownerQuery->table('estate_owners')->where('id', $estOwnerId)->firstOrFail();
            
                if($status === SUCCESS) {
                    

                   

                    foreach ($payments as $key => $payment) {

                       if($amount > 0) {

                        $amount -= $payment['amount'];

                    
                            $oldBillsPayments[] = [
                            'id' => $payment['id'],
                            'billing_id' => $payables[$key]['id'],
                            'estate_owner_id' => $payables[$key]['estate_owner_id'],
                            'payment_source' => $payHistory['payment_source'],
                            'amount' => $payment['amount'],
                            'paid_by' => $payHistory['paid_by'],
                            'payer_name' => $payHistory['payer_name'],
                            'cashier' => $payHistory['cashier'],
                            'cheque_no' => $payHistory['cheque_no'],
                            'status' => SUCCESS,
                            'payer_contact' => $payHistory['payer_contact'],
                            'payment_mode' => $payHistory['payment_mode'],
                            'payment_type' => $payHistory['payment_type'],
                            'transaction_channel' => $payHistory['transaction_channel'],
                            'transaction_id' => $transacID,      
                            ];

                           
                            $oldBillUpdates[] = [
                                'id' => $payables[$key]['id'],
                                'outstanding_amount' => $payables[$key]['out_amount'] - $payment['amount'],
                                'paid_amount' => $payables[$key]['paid_amount'] + $payment['amount'],
                                'estate_owner_id' => $payables[$key]['estate_owner_id'],
                                'bill_year' => $payables[$key]['bill_year'],
                                'client' => $payables[$key]['client'],
                                'client_contact' => $payables[$key]['client_contact'],
                                'credit_bal_paymethod' => CASH
                            ];

                            if(is_null($payables[$key]['account_no'])) {
                                $accNo = null;
                            } else {
                
                                $accNo = $payables[$key]['account_no'];
                            }
                

                            $amountMsg = number_format($payment['amount'],2);
                            $payTypeMsg = $payHistory['payment_type'];
                            $outStandMsg = $payables[$key]['out_amount'] - $payment['amount'];

                            $smsTemps[] =   [
                                'amount' => $amountMsg,
                                'paytype' => $payTypeMsg,
                                'account' => $accNo,
                                'outstanding' => number_format($outStandMsg,2)
                            ];
                            
                       }
                    }

                  


                  


                    $oldBillUpdateQuery->table('billings')->upsert(rows: $oldBillUpdates, uniqueKeys: ['id']);
                    $oldBillPayQuery->table('payments')->upsert(rows: $oldBillsPayments, uniqueKeys: ['id']);
                    $updatePayHistoryQuery->table('payment_histories')->where('transaction_id', $transacID)->update(['status' => SUCCESS]);



                    if($amount > 0) {
                        $estateOwnerQuery = new Builder($db);
                        $updateEstateOwnerQuery = new Builder($db);

                        $newWalletBalance = $owner['owner_wallet'] + $amount;
                        $estateOwnerQuery->table('estate_owners')->where('id', $owner['id'])->update(['owner_wallet' => $newWalletBalance]);
                    }
                     

         
                } 
    

            

                  // Send sms 
                 
                    $phone = $owner['phone'];
                    $key = "MkH5aKGP6mBfP69hDLbIJMJqP";
                    $title = SHC;
                    
                    foreach ($smsTemps as $temp) {
                        

                      try {

                                $msg = replaceTemplatePlaceholders($temp, $smsTemplate);
                                $url = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$msg&sender_id=$title";
                
                                $response = file_get_contents($url);

                             } catch (\Exception $e) {
                
                                echo "<script>alert('Could not send SMS'); window.location='../../../../pages/transactions/all-payment-histories.php'</script>";
                                return;
            
                        }

                    }

                    $capitalizeStatus = strtoupper($status);

                    $AuditQuery = new Builder($db);
                    $AuditQuery->table('audit_trail')->insert(data: [
                        'user_id' => $login_userid,
                        'action' => 'Update Payment History',
                        'audit_type' => 'TransactionAudit',
                        'role_name' => $login_roleName,
                        'module' => ACCOUNT_MANAGEMENT,
                        'status' => 'Success',
                        'description' => "$login_session updated the status of the payment history with Transaction ID $transacID to $capitalizeStatus.",
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'channel' => WEB
                    ]);

               
        
                   
                        echo "<script>alert('Payment History updated!'); window.location='../../../../pages/transactions/all-payment-history.php'</script>";
                   
           

        

 
        } catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                $msg = "Duplicate entry. Please enter unique values.";
               
                notify('danger', $msg);
            } else {
                // Handle other PDO exceptions
                $msg =  "Error: " . $e->getMessage();
               
                // notify('danger', $msg);
               
            }
        }
        
     

        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



   
