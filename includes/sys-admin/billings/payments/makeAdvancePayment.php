<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/SMS.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';

  if(cannot(ADVANCE_PAYMENT)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
   

    $inputAmt = $_POST['amountPaid'];

    $data = [
        'estate_owner_id' => inputValue($_POST['estate_owner_id']),
        'payment_type' => ADVANCE_PAYMENT,
        'payment_source' => inputValue($_POST['payment_source']),
        'amount' => $inputAmt,
        'paid_by' => inputValue($_POST['paid_by']),
        'payer_name' => inputValue($_POST['payer_name']),
        'payer_contact' => inputValue($_POST['payer_contact']),
        'cheque_no' => inputValue($_POST['cheque_no']),
        'bank_name' => inputValue($_POST['bank_name']) !== OTHERS ? inputValue($_POST['bank_name']) : inputValue($_POST['bank_name_input']),
        'bank_branch' => inputValue($_POST['bank_branch']),
        'payment_mode' => ADVANCE_PAYMENT
    ];

  
    
    $estOwnerId = $data['estate_owner_id'];
    $paymentMode = $data['payment_mode'];
    $paymentSource = $data['payment_source'];
    $paidBy = $data['paid_by'];
    $paymentType = ADVANCE_PAYMENT;
    
    // Proceed with further processing (e.g., saving to database)
    $billQuery  = new Builder($db);

    // Get estate owner
    $ownerQuery = new Builder($db);
    $owner = $ownerQuery->table('estate_owners')->where('id', $estOwnerId)->select(["CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client", "phone", "owner_wallet"])->firstOrFail();
    $customer = $owner['client'];
    $phone = $owner['phone'];
    $ownerWalletBalance = $owner['owner_wallet'];

    if($paidBy === SELF) {
        $data['payer_name'] = $owner['client'];
        $data['payer_contact'] = $owner['phone'];
    }

    // Get estate account no
    // $estateQuery = new Builder($db);
    // $estate = $estateQuery->table('estates')->where('id', $estId)->select(['account_no'])->firstOrFail();
    // $accNo = $estate['account_no'];

    
    // if(count($estIds) == 0) {
        
    //     echo "<script>alert('Estate Account Number is required'); window.location='../../../../pages/transactions/advance-payment.php'</script>";
        
    //     return;
    // }

    if(empty($estOwnerId)) {
        echo "<script>alert('Please select an estate owner'); window.location='../../../../pages/transactions/advance-payment.php'</script>";

        return;
    }
    
   

    $amount = $data['amount'];
   
    $billBreakdown = [];
    $paymentForBills = [];
    $paySms = '';
    $auditEndMsg = '';
      
      $bills = $billQuery->table('estate_owners')->select(columns: [
        "billings.id", 
        "inv_no", 
        "bill_amount", 
        "bill_year", 
        "client",
        "client_contact",
        "paid_amount", 
        "penalty", 
        "discount", 
        "bill_generated_date",
        "billings.estate_owner_id",
        "billings.bill_type_id",
        "billings.user_id",
        "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amount"
    ])
    ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
    ->where('billings.estate_owner_id', $estOwnerId)
    ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
    ->whereNull('billings.type')
    ->orderBy('billings.bill_year')
    ->get();
    
    
    
    $estateQuery = new Builder($db);        
    $hasEstates = $estateQuery->table('estates')->where('estate_owner_id', $estOwnerId)->exists();
    
             if(!$hasEstates) {
                
                echo "<script>alert('No active estate account numbers for this selected owner.'); window.location='../../../../pages/transactions/advance-payment.php'</script>";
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
                
                echo "<script>alert('The OTP is invalid. Generate new code.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                return;
              

            } else if(isset($otp['code']) && $otp['otp_status'] === EXPIRED) {
                
                echo "<script>alert('The OTP is expired. Generate new code.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                return;
                

            }  else if(isset($otp['code']) && $otp['otp_status'] === USED) {
                
                echo "<script>alert('The OTP has been used. Generate new code.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                return;
                

            }


            // Update Otp to Used
            if(isset($otp['code'])) {

                $otpQuery = new Builder($db);
                $otpQuery->table('otps')->where('code', $otp['code'])->update(['otp_status' => USED ]);
            
            } else {

                echo "<script>alert('The OTP cannot be found. Generate new code.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                return;
            }

                


                if($totalOutstandingAmount > 0) {

                 $paySms = "Below is the advance payment breakdown of bills.";
                }

             // validate amount
            try {

                  
                $oldBillUpdateQuery = new Builder($db);
                $oldBillPayQuery = new Builder($db);
                $payHistoryQuery = new Builder($db);
                $paymentsCountQuery = new Builder($db);
                $advanceWalletQuery = new Builder($db);
                $auditQuery = new Builder($db);

                $payHistoryData = [];
                $oldBillsPayments = [];                    
                $oldBillUpdates = [];
                
                $amountToBePaid = $data['amount'];
                $chequeAmountToBePaid = $amountToBePaid;

                // $advWalletAmt = $advanceWalletQuery->table('estate_owners')->where('id', $estOwnerId)->select(['advance_wallet'])->firstOrFail();
                // $totalAdvWallet = $advWalletAmt['advance_wallet'] + $amountToBePaid;
                // $advanceWalletQuery->table('estate_owners')->update(['advance_wallet' => $totalAdvWallet ]);


                if($data['payment_type'] === ADVANCE_PAYMENT) {
                    // Check if payment type is Advance payment 
                    // We use amount paid in advance on behalf on the estate owner to make future payments on bills.
                    // If amount left in advance is 0 then we alert the user.

                   // scenarios after advance payment was selected
                   // scenario 1 - initial wallet balance = 0 , totaloutstand = 1000, given amount 800
                   // scenario 2 - initial wallet balance = 0 , totaloutstand = 1000, given amount 1000 
                   // scenario 3 - initial wallet balance = 0 , totaloutstand = 1000, given amount 2000 
                   // scenario 4 - initial wallet balance = 1500 , totaloutstand = 1200, given amount 1500 
                   // scenario 5 - initial wallet balance = 0 , total outstand = 0, given amount 3000


                   $propertyOwnerQuery = new Builder($db);
                   $propOwner = $propertyOwnerQuery->table('estate_owners')->where('id', $estOwnerId)->select('owner_wallet')->firstOrFail();

        

                 
                   if($totalOutstandingAmount > 0 && $amountToBePaid <= $totalOutstandingAmount) {

                    // scenario 1 fails here
                    // scenario 2 fails here
                    // scenario 3 passes
                    // scenario 4 passes
                    // scenario 5 passes
                    echo "<script>alert('Please enter an amount greater than outstanding amount.'); window.location='../../../../pages/transactions/advance-payment.php'</script>";
                     return;
                    }

                  

                } else {
                    
                    
                    $amount = $amountToBePaid;
                }

                $receipient = null;

                if($paymentSource === CASH || $paymentSource === CHEQUE) {
                    $receipient = $login_fullName;
                }

         

                if($paymentSource === CASH) {
                    $payHistoryStatus = SUCCESS;
                    
                  
                } else {
                    $payHistoryStatus = PENDING;


                }

                
                    
                                        
                    // Record payment history

                    $transacId = generateShortId();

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
                        'status' => $payHistoryStatus,
                        'payment_mode' => ADVANCE_PAYMENT
                    ]);

   
            if($totalOutstandingAmount > 0) {
                
                $payables = $bills;
            

                if($data['payment_source'] !== CHEQUE) {
                        

                        while(!empty($payables) && $amount > 0) {

    
                            $currentBill = array_shift($payables); // Get the first bill and remove it from the array

                           
                           
                            if($amount >= $currentBill['out_amount']) {
                                 // since 1500 > 1000 for bill 1
                                 // 1500 - 1000
                                 // outstanding = 0. fully paid bill 1
                                 // remaining amount 500
                                 $amount -= $currentBill['out_amount'];
                                                                                                                                                                                           
                                 $msg1 = "Fully paid GHS " .  " " .number_format($currentBill['out_amount'],2)  . " for bill ". $currentBill['inv_no']  . ' with amount GHS ' . number_format($currentBill['out_amount'],2) . '.';
                                 $paySms .=  $msg1;
                                 
                              
                       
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
                                    'payment_mode' => ADVANCE_PAYMENT,
                                    'payment_type' => FULL_PAYMENT,
                                    'transaction_channel' => 'Web',   
                                    'bank_name' => $data['bank_name'],
                                    'bank_branch' => $data['bank_branch'],   
                                    'transaction_id' => $transacId
                                 ];
    

                                 // we also update the credit balance of the current Bill 
                                 // and the credit bal pay method

                                    
                                $oldBillUpdates[] = [
                                    'id' => $currentBill['id'],
                                    'outstanding_amount' => 0,
                                    'client' => $currentBill['client'],
                                    'client_contact' => $currentBill['client_contact'],
                                    'paid_amount' => $currentBill['paid_amount'] + $currentBill['out_amount'],
                                    'credit_balance' => $amount,
                                    'credit_bal_paymethod' => CASH,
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
                               
                                 $msg2 = "Paid GHS " . " " . number_format($amount,2) . " for bill " . $currentBill['inv_no'] .  '.' 
                                 . 'Remaining amount for this bill: GHS' . number_format($currentBill['out_amount'] - $amount,2) . '.'   ;
                                 $paySms .= $msg2;

                                 
                                 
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
                                    'payment_mode' => ADVANCE_PAYMENT,
                                    'payment_type' => PART_PAYMENT,
                                    'transaction_channel' => 'Web', 
                                    'bank_name' => $data['bank_name'],
                                    'bank_branch' => $data['bank_branch'],      
                                    'transaction_id' => $transacId
                                 ];
    
                                // we update only the credit balance of the current Bill to 0
                                // and update the credit bal paymethod to Cash
                                // since the outstanding amt to be paid for is bigger than the amount left
                                
                                       
                                $oldBillUpdates[] = [
                                    'id' => $currentBill['id'],
                                    'outstanding_amount' => $currentBill['out_amount'] - $amount,
                                    'client' => $currentBill['client'],
                                    'client_contact' => $currentBill['client_contact'],
                                    'paid_amount' => $currentBill['paid_amount'] + $amount,
                                    'credit_balance' => 0,
                                    'credit_bal_paymethod' => CASH,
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
                           
                             
                        while(!empty($payables) && $amount > 0) {

                           

                            $currentBill = array_shift($payables); // Get the first bill and remove it from the array
            
                           
                            if($amount >= $currentBill['out_amount']) {
                                 // since 1500 > 1000 for bill 1
                                 // 1500 - 1000
                                 // outstanding = 0. fully paid bill 1
                                 // remaining amount 500
                                 $amount -= $currentBill['out_amount'];
    
                              
                                 $msg1 = "Fully paid GHS " .  " " . number_format($currentBill['out_amount'],2)  . " for bill ". $currentBill['inv_no'] .  ' with amount GHS ' . number_format($currentBill['out_amount'],2) . '.';
                                 $paySms .=  $msg1;
                                 
                                 
                             
                               
                                 $oldBillsPayments[] = [
                                    'billing_id' => $currentBill['id'],
                                    'estate_owner_id' => $estOwnerId,
                                    'payment_source' => $data['payment_source'],
                                    'amount' => $currentBill['out_amount'],
                                    'paid_by' => $data['paid_by'],
                                    'payer_name' => $data['payer_name'],
                                    'cheque_no' => $data['cheque_no'],
                                    'cashier' => $receipient,
                                    'status' => PENDING,
                                    'payer_contact' => $data['payer_contact'],
                                    'payment_mode' => ADVANCE_PAYMENT,
                                    'payment_type' => FULL_PAYMENT, 
                                    'transaction_channel' => 'Web', 
                                    'bank_name' => $data['bank_name'],
                                    'bank_branch' => $data['bank_branch'],      
                                    'transaction_id' => $transacId
                                 ];


                                 // we update only the credit balance of the current Bill for cheque payments
                                 // which will be updated to 0 later when cheque amount
                                 // has been withdrawn to reflect payment.

                                $oldBillUpdates[] = [
                                    'id' => $currentBill['id'],
                                    'outstanding_amount' => $currentBill['out_amount'],
                                    'client' => $currentBill['client'],
                                    'client_contact' => $currentBill['client_contact'],
                                    'paid_amount' => $currentBill['paid_amount'],
                                    'credit_balance' => $amount,
                                    'credit_bal_paymethod' => CHEQUE,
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

                                // we update only the credit balance of the current Bill for cheque payments to 0
                                // since the outstanding amt to be paid for is bigger than the amount left
                                

                                 $currentBill['bill_amount'] -= $amount;
            
                                 $msg2 = "Paid GHS " . " " . number_format($amount,2) . " for bill " . $currentBill['inv_no'] .  '.' 
                                 . 'Remaining amount for this bill: GHS' . number_format($currentBill['out_amount'] - $amount,2) . '.'   ;
                                 $paySms .= $msg2;
                                 
                                    
                              
    
                                 $oldBillsPayments[] = [
                                    'billing_id' => $currentBill['id'],
                                    'estate_owner_id' => $estOwnerId,
                                    'payment_source' => $data['payment_source'],
                                    'amount' => $amount, 
                                    'paid_by' => $data['paid_by'],
                                    'payer_name' => $data['payer_name'],
                                    'cheque_no' => $data['cheque_no'],
                                    'cashier' => $receipient,
                                    'status' => PENDING,
                                    'payer_contact' => $data['payer_contact'],
                                    'payment_mode' => ADVANCE_PAYMENT,
                                    'payment_type' => PART_PAYMENT, 
                                    'transaction_channel' => 'Web',
                                    'bank_name' => $data['bank_name'],
                                    'bank_branch' => $data['bank_branch'],       
                                    'transaction_id' => $transacId
                                 ];

                                 
                                  // we update only the credit balance of the current Bill to 0
                                  // and update the credit bal paymethod to Cheque
                                  // since the outstanding amt to be paid for is bigger than the amount left
                                 
                                $oldBillUpdates[] = [
                                    'id' => $currentBill['id'],
                                    'outstanding_amount' => $currentBill['out_amount'],
                                    'client' => $currentBill['client'],
                                    'client_contact' => $currentBill['client_contact'],
                                    'paid_amount' => $currentBill['paid_amount'],
                                    'credit_balance' => 0,
                                    'credit_bal_paymethod' => CHEQUE,
                                    'estate_owner_id' => $currentBill['estate_owner_id'],
                                    'bill_type_id' => $currentBill['bill_type_id'],
                                    'user_id' => $currentBill['user_id'],
                                    'bill_year' => $currentBill['bill_year']
                                ];
    
                                 // for cheque, company have to withdraw from bank and update the payment
                                 // to success for paid bills to reflect in the system
            
                                
                                array_unshift($payables); // Put the partially paid bill back at the start of the array
                                $amount = 0;
                            }
                        }
    
                            $oldBillUpdateQuery->table('billings')->upsert(rows: $oldBillUpdates, uniqueKeys: ['id']);
                            $oldBillPayQuery->table('payments')->bulkInsert(data: $oldBillsPayments);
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

                if($paymentSource !== CHEQUE) {

                    
                    $paySms .=  'All bills paid. Remaining advance amount: GHS' . " " . number_format($amount,2) ;
                    

                    $updateEstateWalletQuery = new Builder($db);
                    $updateEstateWalletQuery->table('estate_owners')->where('id', $estOwnerId)->update(['owner_wallet' => $amount]);
                } else {

                    $paySms .=  ' Current Advance Balance: GHS ' .number_format($ownerWalletBalance,2) .  '.Advance Balance will be updated when Cheque is withdrawn successfully.' ;
                    
                } 
               
            } else {

                // if there are no outstanding bills/amount
               

                $paySms .=  'Paid Advance amount: GHS' . " " . number_format($amount,2) ;
                

                if($paymentSource === CHEQUE) {
                    $paySms .= ".Payment with Cheque will have to be withdrawn from bank to reflect successful payment.";
                    
                }
    
                if($data['paid_by'] === OTHERS) {
                    $payer = $data['payer_name'];
                    $payerContact = $data['payer_contact'];
    
                    $paySms.= ".Payment made by {$payer} ({$payerContact}) for estate owner {$customer}.";
                }

               
                if($paymentSource !== CHEQUE) {

                    $updateEstateWalletQuery = new Builder($db);
                    $addAmount = $ownerWalletBalance + $amount;
    
                    $paySms .=  ' Previous Advance Balance GHS ' .number_format($ownerWalletBalance,2) .  '. Current Advance Balance: GHS ' . " " . number_format($addAmount,2) ;
                 

                    $updateEstateWalletQuery->table('estate_owners')->where('id', $estOwnerId)->update(['owner_wallet' => $addAmount]);
                } else {

                    $paySms .=  ' Current Advance Balance: GHS ' .number_format($ownerWalletBalance) . '.Pending Cheque amount GHS ' . number_format($amount,2) .'. Advance Balance will be updated when is withdrawn successfully.' ;
                    
                } 

                   
            }
            
             $amtEntered = number_format($inputAmt,2);

             $auditMsg = "Advance Payment of GHS $amtEntered made with $paymentSource by {$data['payer_name']}.";
            
             $auditMsg .= $paySms;
           
           
            if($paymentSource === CHEQUE) {

                $auditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => ADVANCE_PAYMENT,
                    'audit_type' => 'TransactionAudit',
                    'module' => 'Account Management',
                    'role_name' => $login_roleName,
                    'status' => 'Success',
                    'description' => $auditMsg,
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);

            } else {

                $auditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => ADVANCE_PAYMENT,
                    'audit_type' => 'TransactionAudit',
                    'module' => 'Account Management',
                    'role_name' => $login_roleName,
                    'status' => 'Success',
                    'description' => $auditMsg,
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);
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
        
            echo "<script>alert('Could not send message'); window.location='../../../../pages/transactions/advance-payment.php'</script>";
        }
    
     
        unset($_SESSION['code']);

        if($paymentSource === CHEQUE) {
            
         echo "<script>alert('Advance payment made with Cheque. Pending bank withdrawal.'); window.location='../../../../pages/transactions/advance-payment.php'</script>";
          
        } else  {

         echo "<script>alert('Advance payment made.'); window.location='../../../../pages/transactions/advance-payment.php'</script>";
        }

                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    
                    if($paymentSource === CHEQUE) {

                        $auditQuery = new Builder($db);
                        $auditQuery->table('audit_trail')->insert(data: [
                            'user_id' => $login_userid,
                            'action' => ADVANCE_PAYMENT,
                            'audit_type' => 'TransactionAudit',
                            'module' => 'Account Management',
                            'role_name' => $login_roleName,
                            'status' => 'Failed',
                            'description' => 'A cheque advance payment of GHS '.$inputAmt.' failed.',
                            'ip_address' => $_SERVER['REMOTE_ADDR'],
                            'channel' => 'Web'
                        ]);
    
                    } 
                    else  {
    
                        $auditQuery = new Builder($db);
                        $auditQuery->table('audit_trail')->insert(data: [
                            'user_id' => $login_userid,
                            'action' => ADVANCE_PAYMENT,
                            'audit_type' => 'TransactionAudit',
                            'module' => 'Account Management',
                            'role_name' => $login_roleName,
                            'status' => 'Failed',
                            'description' => 'An advance payment of GHS '.$inputAmt.' failed.',
                            'ip_address' => $_SERVER['REMOTE_ADDR'],
                            'channel' => 'Web'
                        ]);
                    }
                    notify('danger', "Duplicate entry. Please enter unique values.");
                } else {
                    // Handle other PDO exceptions
                   
                    $msg =  "Error: " . $e->getMessage();
                  
                }

                echo "<script>alert('Advance payment failed.'); window.location='../../../../pages/transactions/advance-payment.php'</script>";

            }
            

            


  
}


