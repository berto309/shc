<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/SMS.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';

    /**
     * We will get all outstanding bills relating to the selected estate account number. Payment will be made in
     * a first in first out fashion. This means that if an estate has two outstanding bills that have not been 
     * paid for, the amount submitted will be checked against the first bill whether the amount can fully be paid that 
     * bill amount. 
     * 
     * If the first bill amount can fully be paid with the amount then the bill amount of the first bill will be deducted from 
     * the submitted amount and proceed to the second/next bill if they submitted amount left is enought to be 
     * used to make full/partial payment of the second/next bill pay.
     * 
     * If the first bill amount cannot fully be paid with the amount then the amount will be deducted from the first bill
     * and the process will end after the first bill payment whether full/partial.
     */


       if(cannot(PAY_CONSOLIDATED_BILLS)) {
    
        // redirect to error 403 page if user does not have access rights/permission
        production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
        return;
      }

 

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $accNo = $_POST['account_no'] ?? null;

    if(is_null($accNo)) {
        
        echo "<script>alert('Estate Account No type is  required'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
        return;
    }

    $inputAmt = $_POST['amountPaid'];

    $data = [
        'estate_owner_id' => inputValue($_POST['estate_owner_id']),
        'payment_type' => inputValue($_POST['payment_type']),
        'payment_source' => inputValue($_POST['payment_source']),
        'amount' => $inputAmt,
        'paid_by' => inputValue($_POST['paid_by']),
        'payer_name' => inputValue($_POST['payer_name']),
        'payer_contact' => inputValue($_POST['payer_contact']),
        'cheque_no' => inputValue($_POST['cheque_no']),
        'bank_name' => inputValue($_POST['bank_name']) !== OTHERS ? inputValue($_POST['bank_name']) : inputValue($_POST['bank_name_input']),
        'bank_branch' => inputValue($_POST['bank_branch']),
        'payment_mode' => CONSOLIDATED_PAYMENT
    ];

  
    $billIds = $_POST['billtypes'] ?? [];
  
    $estOwnerId = $data['estate_owner_id'];
    $paymentMode = $data['payment_mode'];
    $paymentSource = $data['payment_source'];
    $paidBy = $data['paid_by'];
    $paymentType = inputValue($_POST['payment_type']);
    
    // Proceed with further processing (e.g., saving to database)
    $billQuery  = new Builder($db);

    // Get estate owner
    $ownerQuery = new Builder($db);
    $owner = $ownerQuery->table('estate_owners')->where('id', $data['estate_owner_id'])->select(["CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client", "phone"])->firstOrFail();
    $customer = $owner['client'];
    $phone = $owner['phone'];

    if($paidBy === SELF) {
        $data['payer_name'] = $owner['client'];
        $data['payer_contact'] = $owner['phone'];
    }

    // Get estate account no
    // $estateQuery = new Builder($db);
    // $estate = $estateQuery->table('estates')->where('id', $estId)->select(['account_no'])->firstOrFail();
    // $accNo = $estate['account_no'];

    
    if(count($billIds) == 0) {
        
        echo "<script>alert('Bill/Service type is  required'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$billInvNo'</script>";
        return;
    }
    
    $paySms = "Below is the payment on account breakdown of bills.";
    $amount = $data['amount'];
    $auditEndMsg = '';
   
    $billBreakdown = [];
    $paymentForBills = [];
    $bills = [];
     
     
      $allBills = $_SESSION['all_bills'] ?? [];
      $consolidatedPayments = $_SESSION['consolidated_payment_summary']  ?? [];
      $uniqueConsolidatedBatchIds = array_unique(array_column($allBills, 'consolidated_batchid')); 


      // Creating Generated Individual bills of consolidated bills
      // we generate the inv no, cashier/user id
      $billGenQuery = new Builder($db);
      $billCreateQuery = new Builder($db);
      $billConsolidatedQuery = new Builder($db);
      $billCount = $billGenQuery->table('billings')->count();
      $newSerial = $billCount + 1;
    


      $allBills = array_map(function ($bill, $i) use($newSerial, $login_userid) {
           
         $updatedSerial = $newSerial + $i;

         $inv = match(true) {
            $bill['bill_type'] === GROUND_RENT =>  generateBillCode($bill['code'], $bill['bill_year'], $updatedSerial),
            $bill['bill_type'] === GROUND_RENT_ARREARS =>  generateBillCode($bill['code'], $bill['bill_year'], $updatedSerial, arrears: true),
            default =>  generateBillCode($bill['code'], $bill['bill_year'], $updatedSerial)
         };

         $bill['inv_no'] = $inv;
         $bill['user_id'] = $login_userid;

         return $bill;

        }, $allBills, array_keys($allBills));

        // we create individual bills of each consolidated bill then we make payments on them 
        // based on amount entered during payment. we get the bills created using the consolidatedbatchid
        // because we want to get the bills created during that time by a cashier to prevent 

        $billCreateQuery->table('billings')->bulkInsert(data: $allBills);

        $bills = $billConsolidatedQuery->table(table: 'billings')
                        ->whereIn(column: 'consolidated_batchid', values: $uniqueConsolidatedBatchIds)
                        ->select(columns: [
                            'id',
                            'inv_no',
                            'bill_amount',
                            'outstanding_amount',
                            'paid_amount',
                            'client',
                            'client_contact',
                            'discount',
                            'penalty',
                            '(bill_amount - paid_amount + penalty - discount) AS out_amount',
                            'estate_owner_id', 
                            'estate_id', 
                            'bill_type', 
                            'bill_type_id', 
                            'user_id', 
                            'bill_year', 
                            'bill_generated_date'
                        ])->get();

      
        if(count($bills) == 0) {
                
                echo "<script>alert('No outstanding bills for this account'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";

                return;
        }

        

            $totalOutstandingAmount = array_reduce($bills, function($carry, $bill){
                return $carry + $bill['out_amount']; 
            }, 0);

            $bindings = [
                'estate_owners',
                $estOwnerId,
                $_SESSION['code']
            ];

            $checkBindings = [
                'estate_owners',
                $estOwnerId,
                ACTIVE
            ];
        
            // Check for OTP whose expiry is due
            $checkCurDate = date('Y-m-d H:i:s');
            $expiredSql = "UPDATE otps  SET otp_status = '" . EXPIRED  . "' WHERE model_type = ? and model_id = ? and otp_status = ? and expires_at < '$checkCurDate'";
            $updateExpiredOTPQuery = new Builder($db);
            $updateExpiredOTPQuery->statement($expiredSql, $checkBindings, first: true);


        
            // Verify OTP
            $q = new Builder($db);
            $otp = $q->statement("SELECT * FROM otps WHERE model_type = ? and model_id = ? and code = ? LIMIT 1", $bindings, first: true);
    
        
        

            if(isset($otp['code']) && $otp['otp_status'] === INVALID) {
                
                echo "<script>alert('The OTP is invalid. Generate new code.'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
                return;
              

            }else if(isset($otp['code']) && $otp['otp_status'] === EXPIRED) {
                
                echo "<script>alert('The OTP is expired. Generate new code.'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
                return;
                

            } else if(isset($otp['code']) && $otp['otp_status'] === USED) {
                
                echo "<script>alert('The OTP has been used. Generate new code.'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
                return;
                

            }


            // Update Otp to Used
            if(isset($otp['code'])) {

                $otpQuery = new Builder($db);
                $otpQuery->table('otps')->where('code', $otp['code'])->update(['otp_status' => USED ]);
            
            } else {

                echo "<script>alert('The OTP cannot be found. Generate new code.'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
                return;
            }


            
              // validate amount 
              if($data['amount'] > $totalOutstandingAmount ) {
               
                  echo "<script>alert('Amount can not be greater than total outstanding amount for bills'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
                
                 return;
            }
            
            try {

                  
                $oldBillUpdateQuery = new Builder($db);
                $oldBillPayQuery = new Builder($db);
                $payHistoryQuery = new Builder($db);
                $paymentsCountQuery = new Builder($db);

                $oldBillsPayments = [];                    
                $oldBillUpdates = [];
                
                $amountToBePaid = $data['amount'];               
                $amount = $amountToBePaid;
                

                $receipient = null;

                if($paymentSource === CASH || $paymentSource === CHEQUE) {
                    $receipient = $login_fullName;
                }

               
                   
                if($paymentSource === CASH) {
                    $payHistoryStatus = SUCCESS;
                } else {
                    $payHistoryStatus = PENDING;

                   
                }

              
              

             
               $payables = $bills;
               $transacId = uniqid();


                foreach ($consolidatedPayments as $pay) {
                    $paySms.= $pay['description'];
                }


                // Generate Individual bills
                

            if($data['payment_source'] !== CHEQUE) {

                $payHistoryQuery->table('payment_histories')->insert(data: [
                    'estate_owner_id' => $data['estate_owner_id'],
                    'transaction_id' => $transacId,
                    'cashier' => $receipient,
                    'payment_source' => $data['payment_source'],
                    'cheque_no' => $data['cheque_no'] ?? null,
                    'payment_type' => $data['payment_type'],
                    'paid_by' => $data['paid_by'],
                    'payer_name' => $data['payer_name'],
                    'payer_contact' => $data['payer_contact'],
                    'transaction_channel' => 'Web',
                    'bank_name' => $data['bank_name'],
                    'bank_branch' => $data['bank_branch'],
                    'amount' => $amount,
                    'status' => SUCCESS,
                    'payment_mode' => CONSOLIDATED_PAYMENT
                 ]);
                    
                    while(!empty($payables) && $amount > 0) {

                      

                        $currentBill = array_shift($payables); // Get the first bill and remove it from the array
        
                       
                        if($amount >= $currentBill['out_amount']) {
                             // since 1500 > 1000 for bill 1
                             // 1500 - 1000
                             // outstanding = 0. fully paid bill 1
                             // remaining amount 500
                             $amount -= $currentBill['out_amount'];

                            

                             
                       
                   
                             $oldBillsPayments[] = [
                                'billing_id' => $currentBill['id'],
                                'estate_owner_id' => $estOwnerId,
                                'payment_source' => $data['payment_source'],
                                'amount' => $currentBill['out_amount'],
                                'paid_by' => $data['paid_by'],
                                'payer_name' => $data['payer_name'],
                                'cashier' => $receipient,
                                'status' => SUCCESS,
                                'payer_contact' => $data['payer_contact'],
                                'payment_mode' => CONSOLIDATED_PAYMENT,
                                'payment_type' => FULL_PAYMENT,
                                'transaction_channel' => 'Web',
                                'bank_name' => $data['bank_name'],
                                'bank_branch' => $data['bank_branch'],
                                'transaction_id' => $transacId,      
                             ];

                                
                            $oldBillUpdates[] = [
                                'id' => $currentBill['id'],
                                'outstanding_amount' => 0,
                                'client' => $currentBill['client'],
                                'client_contact' => $currentBill['client_contact'],
                                'paid_amount' => $currentBill['paid_amount'] + $currentBill['out_amount'],
                                'estate_owner_id' => $currentBill['estate_owner_id'],
                                'bill_type_id' => $currentBill['bill_type_id'],
                                'user_id' => $currentBill['user_id'],
                                'bill_year' => $currentBill['bill_year']
                            ];
        
                           
        
                        } else {
                            // since remaining amount = 500 and bill 2 is 2000. partial payment can be made for bill 2
                             // 2000 - 500
                             // outstanding = 1500. fully paid bill 1
                             // remaining amount 0
                             $currentBill['bill_amount'] -= $amount;
                            $currentDate = date('Y-m-d');

                           
                           

                        
                             $oldBillsPayments[] = [
                                'billing_id' => $currentBill['id'],
                                'estate_owner_id' => $estOwnerId,
                                'payment_source' => $data['payment_source'],
                                'amount' => $amount, 
                                'paid_by' => $data['paid_by'],
                                'payer_name' => $data['payer_name'],
                                'cashier' => $receipient,
                                'status' => SUCCESS,
                                'payer_contact' => $data['payer_contact'],
                                'payment_mode' => CONSOLIDATED_PAYMENT,
                                'payment_type' => PART_PAYMENT,
                                'transaction_channel' => 'Web',
                                'bank_name' => $data['bank_name'],
                                'bank_branch' => $data['bank_branch'],
                                'transaction_id' => $transacId
                             ];

                                   
                            $oldBillUpdates[] = [
                                'id' => $currentBill['id'],
                                'outstanding_amount' => $currentBill['out_amount'] - $amount,
                                'client' => $currentBill['client'],
                                'client_contact' => $currentBill['client_contact'],
                                'paid_amount' => $currentBill['paid_amount'] + $amount,
                                'estate_owner_id' => $currentBill['estate_owner_id'],
                                'bill_type_id' => $currentBill['bill_type_id'],
                                'user_id' => $currentBill['user_id'],
                                'bill_year' => $currentBill['bill_year']
                            ];
        
                            
                            array_unshift($payables); // Put the partially paid bill back at the start of the array
                            $amount = 0;
                        }
                    }

                    $oldBillUpdateQuery->table('billings')->upsert(rows: $oldBillUpdates, uniqueKeys: ['id']);
                    $oldBillPayQuery->table('payments')->bulkInsert($oldBillsPayments);

                

            } else {
                // If payment source = Cheque
                       
                         
                       $payHistoryQuery->table('payment_histories')->insert([
                        'estate_owner_id' => $data['estate_owner_id'],
                        'transaction_id' => $transacId,
                        'cashier' => $receipient,
                        'payment_source' => $data['payment_source'],
                        'cheque_no' => $data['cheque_no'] ?? null,
                        'payment_type' => $data['payment_type'],
                        'paid_by' => $data['paid_by'],
                        'payer_name' => $data['payer_name'],
                        'payer_contact' => $data['payer_contact'],
                        'transaction_channel' => 'Web',
                        'bank_name' => $data['bank_name'],
                        'bank_branch' => $data['bank_branch'],
                        'amount' => $amount,
                        'status' => PENDING,
                        'payment_mode' => CONSOLIDATED_PAYMENT
                       ]);

                    while(!empty($payables) && $amount > 0) {
                        $currentBill = array_shift($payables); // Get the first bill and remove it from the array
        
                       
                        if($amount >= $currentBill['out_amount']) {
                             // since 1500 > 1000 for bill 1
                             // 1500 - 1000
                             // outstanding = 0. fully paid bill 1
                             // remaining amount 500
                             $amount -= $currentBill['out_amount'];

                          
                           
                           
                             $oldBillsPayments[] = [
                                'billing_id' => $currentBill['id'],
                                'estate_owner_id' => $estOwnerId,
                                'payment_source' => $data['payment_source'],
                                'amount' => $currentBill['out_amount'],
                                'paid_by' => $data['paid_by'],
                                'payer_name' => $data['payer_name'],
                                'cheque_no' => inputValue($_POST['cheque_no']),
                                'cashier' => $receipient,
                                'status' => PENDING,
                                'payer_contact' => $data['payer_contact'],
                                'payment_mode' => CONSOLIDATED_PAYMENT,
                                'payment_type' => FULL_PAYMENT,
                                'transaction_channel' => 'Web',
                                'bank_name' => $data['bank_name'],
                                'bank_branch' => $data['bank_branch'],
                                'transaction_id' => $transacId
                             ];
        
                        } else {
                            // since remaining amount = 500 and bill 2 is 2000. partial payment can be made for bill 2
                             // 2000 - 500
                             // outstanding = 1500. fully paid bill 1
                             // remaining amount 0
                             $currentBill['bill_amount'] -= $amount;
                            $currentDate = date('Y-m-d');

                          
                             $oldBillsPayments[] = [
                                'billing_id' => $currentBill['id'],
                                'estate_owner_id' => $estOwnerId,
                                'payment_source' => $data['payment_source'],
                                'amount' => $amount, 
                                'paid_by' => $data['paid_by'],
                                'payer_name' => $data['payer_name'],
                                'cheque_no' => inputValue($_POST['cheque_no']),
                                'cashier' => $receipient,
                                'status' => PENDING,
                                'payer_contact' => $data['payer_contact'],
                                'payment_mode' => CONSOLIDATED_PAYMENT,
                                'payment_type' => PART_PAYMENT,
                                'transaction_channel' => 'Web',
                                'bank_name' => $data['bank_name'],
                                'bank_branch' => $data['bank_branch'],
                                'transaction_id' => $transacId
                             ];

                             // for cheque, company have to withdraw from bank and update the payment
                             // to success for paid bills to reflect in the system
        
                            
                            array_unshift($payables); // Put the partially paid bill back at the start of the array
                            $amount = 0;
                        }
                    }


                        $oldBillPayQuery->table('payments')->bulkInsert($oldBillsPayments);
                        $dateTime = (new Date())->getCurrentDate('jS F Y H:i A');                     
            }
 
            if($paymentSource === CHEQUE) {
                $paySms .= "Payment with Cheque will have to be withdrawn from bank to reflect successful payment.";
                
            }

            if($data['paid_by'] === OTHERS) {
                $payer = $data['payer_name'];
                $payerContact = $data['payer_contact'];

                $paySms.= ".Payment made by {$payer} ({$payerContact}) for estate owner {$customer}.";
                
            }
                 
             
        
            try {
            
                $sms = new SMS();
  
                if($paidBy === SELF) {
                  // we send sms to only estate owner
                   
                    $sms->sendSMS(phone:  $phone, message: $paySms);
  
                }  else {
                  // we send sms to both estate owner and the person who paid
                  // on behalf of the estate owner
                  
                  $otherPhone = $data['payer_contact'];
                  $contacts = [$otherPhone, $phone];
                  
                  $sms->sendBulkSMS(contacts: $contacts, message: $paySms);
  
                }
  
  
          } catch (\Exception $e) {
        
            echo "<script>alert('Could not send message'); window.location='../../../../pages/billings/generate-and-pay-consolidated-bills.php?id=$accNo'</script>";
        }
    
     
        unset($_SESSION['code']);
        unset($_SESSION['all_bills']);
        unset($_SESSION['consolidated_payment_summary']);

        $amtEntered = number_format($amountToBePaid,2);
      
        $auditMsg = "Consolidated payment of GHS $amtEntered made with $paymentSource by {$data['payer_name']}.";
        
        $auditMsg .= $paySms;
      
      

        if($paymentSource === CHEQUE) {

            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Generate and pay consolidated bills',
                'audit_type' => 'TransactionAudit',
                'role_name' => $login_roleName,
                'module' => BILLING_MANAGEMENT,
                'status' => 'Success',
                'description' => $auditMsg,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
            
         echo "<script>alert('Consolidated payment successful with Cheque. Pending bank withdrawal.'); window.location='../../../../pages/estates/estates.php'</script>";
          
        } else  {

            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Generate and pay consolidated bills',
                'audit_type' => 'TransactionAudit',
                'role_name' => $login_roleName,
                'module' => BILLING_MANAGEMENT,
                'status' => 'Success',
                'description' => $auditMsg,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);

         echo "<script>alert('Consolidate payment successful.'); window.location='../../../../pages/estates/estates.php'</script>";
        }

                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {

                    if($paymentSource === CHEQUE) {

                    $AuditQuery = new Builder($db);
                    $AuditQuery->table('audit_trail')->insert(data: [
                        'user_id' => $login_userid,
                        'action' => 'Generate and pay consolidated bills',
                        'audit_type' => 'TransactionAudit',
                        'role_name' => $login_roleName,
                        'module' => BILLING_MANAGEMENT,
                        'status' => 'Failed',
                        'description' => "A cheque payment of GHS {$data['amount']} failed.",
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'channel' => 'Web'
                    ]);
          
        } else  {

                    $AuditQuery = new Builder($db);
                    $AuditQuery->table('audit_trail')->insert(data: [
                        'user_id' => $login_userid,
                        'action' => 'Generate and pay consolidated bills',
                        'audit_type' => 'TransactionAudit',
                        'role_name' => $login_roleName,
                        'module' => BILLING_MANAGEMENT,
                        'status' => 'Failed',
                        'description' => "An payment of GHS {$data['amount']}",
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'channel' => 'Web'
                    ]);
        }
                    // Handle unique constraint violation
                   
                    // notify('danger', "Duplicate entry. Please enter unique values.");
                } else {
                    // Handle other PDO exceptions
            
                    $msg =  "Error: " . $e->getMessage();
                  
                    dd('danger', $msg);
                }

            }
}