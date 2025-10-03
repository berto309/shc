<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/SMS.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';

// $billId = isset($_GET['id']) ? $_GET['id'] : false;;
// $estOwnerId =  isset($_GET['estate_owner_id']) ? $_GET['estate_owner_id'] : false;;
$billId = mysqli_real_escape_string($conn, $_POST['billId']);
$billInvNo = mysqli_real_escape_string($conn, $_POST['billInvNo']);
$estOwnerId = mysqli_real_escape_string($conn, $_POST['estOwnerId']);


if(cannot(PAYMENT_ON_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $data = [
        'billing_id' => $billId,
        'estate_owner_id' => $estOwnerId,
        'payment_source' => inputValue($_POST['payment_source']),
        'amount' => inputValue($_POST['amount']),
        'paid_by' => inputValue($_POST['paid_by']),
        'payer_name' => inputValue($_POST['payer_name']),
        'cheque_no' => inputValue($_POST['cheque_no']),
        'payer_contact' => inputValue($_POST['payer_contact']),
        'payment_mode' => SINGLE_BILL_PAYMENT,
        'payment_type' => inputValue($_POST['payment_type']),
        'bank_name' => inputValue($_POST['bank_name']) !== OTHERS ? inputValue($_POST['bank_name']) : inputValue($_POST['bank_name_input']),
        'bank_branch' => inputValue($_POST['bank_branch']),      
    ];

    
    $payData = $data;
        
    try {
        $smsChequeQuery = new Builder($db);
        $smsChequeMsg = $smsChequeQuery->table('msg_templates')->where('template_name', CHEQUE_PAYMENT)->select('template_text')->firstOrFail();
        
        $smsChequeTemplate = $smsChequeMsg['template_text'];
        
    } catch (\Exception $e) {

        echo "<script>alert('Cheque Payment SMS template not found'); window.location='../../../../pages/transactions/bill-details.php?id=$billInvNo'</script>";
        return;
    }
      

        
    try {
        $otherPaymentQuery = new Builder($db);
        $smsOtherMsg = $otherPaymentQuery->table('msg_templates')->where('template_name', OTHER_PAYMENT_SOURCE_SMS)->select('template_text')->firstOrFail();
        
        $smsOtherTemplate = $smsOtherMsg['template_text'];
        
    } catch (\Exception $e) {

        echo "<script>alert('Other Payment Source SMS template not found'); window.location='../../../../pages/transactions/bill-details.php?id=$billInvNo'</script>";
        return;
    }
      
        // Proceed with further processing (e.g., saving to database)
      
            try {

                
               
                
                $bindings = [
                    'estate_owners',
                    $estOwnerId,
                    $_SESSION['code']
                ];
            
                // Verify OTP
                $q = new Builder($db);
                $otp = $q->statement("SELECT * FROM otps WHERE model_type = ? and model_id = ? and code = ? LIMIT 1", $bindings, first: true);
        
            
            

                if(isset($otp['code']) && $otp['otp_status'] === INVALID) {
                    
                    echo "<script>alert('The OTP is invalid. Generate new code.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                    return;
                  

                } else if(isset($otp['code']) && $otp['otp_status'] === EXPIRED) {
                    
                    echo "<script>alert('The OTP is expired. Generate new code.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                    return;
                    

                } else if(isset($otp['code']) && $otp['otp_status'] === USED) {
                    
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

            
                // Perform db operation
                $payQuery = new Builder($db);
                $paidBy = $data['paid_by'];
                $paymentMode = $data['payment_mode'];
                $paymentType = $data['payment_type'];
                $amountToBePaid = $data['amount'];

                if($data['payment_source'] === CASH || $data['payment_source'] === CHEQUE) {
                    $data['cashier'] = $login_fullName;
                    $payData['cashier'] = $login_fullName;
                }
                            
                $paymentSource = $data['payment_source'];

                // for payment by cheque, the cheque has to be used to withdraw the paid
                // amount before the user can update the payment to status to success
                // before the paid amount can be subtracted from the outstanding amount to
                // get the current outstanding amount
                
                $billQuery = new Builder($db);
                // this is the current bill
                $bill =  $billQuery->table('billings')->where('id', $billId)->select([
                    'id', 
                    'inv_no', 
                    'type',
                    'bill_amount',  
                    'outstanding_amount', 
                    'paid_amount', 
                    'discount',
                    'client',
                    'client_contact',
                    'penalty', 
                    '(bill_amount - paid_amount + penalty - discount) AS out_amount', 
                    'estate_owner_id',
                    'estate_id', 
                    'bill_type',
                    'user_id',
                    'bill_type_id',
                    'bill_year', 
                    'bill_generated_date'
                    ])->firstOrFail();

                
                // validate amount and check for arrears

                $currentOutstanding = $bill['bill_amount'] - $bill['paid_amount'] + $bill['penalty'] - $bill['discount'];
                $oldBillsSql = "SELECT id, inv_no, client, client_contact, bill_amount, outstanding_amount, paid_amount, discount, penalty,
                 (bill_amount - paid_amount + penalty - discount) AS out_amount, estate_owner_id, estate_id, bill_type, bill_type_id, user_id, bill_year,bill_generated_date FROM billings WHERE (bill_amount - paid_amount + penalty - discount) > 0 AND estate_id = ? AND bill_year < ? AND billings.type IS NULL ORDER BY bill_year ASC";

                $oldBillQuery = new Builder($db);  
                $currentBillYear = $bill['bill_year'];
                $currentEstate = $bill['estate_id'];
                $oldBillsBindings = [$currentEstate, $currentBillYear]; 
                
                // Get the previous old outstanding bills if any
                $oldBills = $oldBillQuery->statement(sql: $oldBillsSql, bindings: $oldBillsBindings);


                $totalArrears = array_reduce($oldBills, function($carry, $bill){
                    return $carry + $bill['out_amount'];
                }, 0);
                
                $totalAmountToBePaid = $currentOutstanding + $totalArrears;
               

                if ($bill['bill_amount']  <  $totalAmountToBePaid  && $data['amount'] < $bill['bill_amount']) {
                                      
                    echo "<script>alert('Kindly use payment on account page to manage this payment.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                    return;
                  
                  } else if($bill['bill_amount']  <  $totalAmountToBePaid && $data['amount']  ==  $bill['bill_amount'] ) {
                  
                    echo "<script>alert('Client must clear outstanding amount on all old bills before making payment on this bill.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                    return;

                  } else if($data['amount'] > $totalAmountToBePaid) {
                  
                    echo "<script>alert('Kindly use payment on account page to manage this payment.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                    return;

                  } else if($bill['bill_amount'] <  $totalAmountToBePaid && $data['amount']  == $totalAmountToBePaid) {
                  
                    echo "<script>alert('Kindly use payment on account page to manage this payment.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
                    return;
                }

                 
                
                $oldBillUpdateQuery = new Builder($db);
                $oldBillPayQuery = new Builder($db);
                $payHistoryQuery = new Builder($db);
                $payHistoryCountQuery = new Builder($db);
                
                $auditEndMsg = '';
                $oldBillsPayments = [];                    
                $oldBillUpdates = [];
                
                $amount = $amountToBePaid;
                $oldBills[] = $bill;
                $receipient = null;

                if($paymentSource === CASH || $paymentSource === CHEQUE) {
                    $receipient = $login_fullName;
                }

           

                if($paymentSource === CASH) {
                    $payHistoryStatus = SUCCESS;
                } else {
                    $payHistoryStatus = PENDING;

                 
                }

                // Get Estate owner
                 $ownerQuery = new Builder($db);
                 $owner = $ownerQuery->table('estate_owners')->where('id', $data['estate_owner_id'])->select(["id", "CONCAT(estate_owners.owner_title, ' ' , estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client", "phone"])->firstOrFail();
                  
            if($paidBy === SELF) {
                $customer = $owner['client'];
                $phone = $owner['phone'];

                $data['payer_name'] = $owner['client'];
                $data['payer_contact'] = $owner['phone'];
                $payData['payer_name'] = $owner['client'];
                $payData['payer_contact'] = $owner['phone'];

            } else {
               // Get phone number of the person paying on behalf of estate owner
               $phone = $data['payer_contact'];
            }



              // Bills to be paid for if pay amount > current bill outstanding
               $payables = $oldBills;
               $transacId = uniqid();


                // payment is cash, momo etc but not cheque
                if($data['payment_source'] !== CHEQUE) {
                    
                    // if paying for outstanding amount of old bills
                    if($payData['amount'] > $currentOutstanding) {

                        $auditEndMsg .= "Below is the breakdown of single bill payments of bills.";
                    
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
                        'amount' => $payData['amount'],
                        'status' => SUCCESS,
                        'payment_mode' => SINGLE_BILL_PAYMENT
                     ]);
                      
                        while(!empty($payables) && $amount > 0) {
    
                            $currentBill = array_shift($payables); // Get the first bill and remove it from the array
            
                           
                            if($amount >= $currentBill['out_amount']) {
                                 // since 1500 > 1000 for bill 1
                                 // 1500 - 1000
                                 // outstanding = 0. fully paid bill 1
                                 // remaining amount 500
                                 $amount -= $currentBill['out_amount'];

                                 $msg1 = "Fully paid GHS " .  " " .number_format($currentBill['out_amount'],2)  . " for bill ". $currentBill['inv_no']  . ' with amount GHS' . number_format($currentBill['out_amount'],2) . '.';
                                 $auditEndMsg .= $msg1;
                               
                                 $oldBillsPayments[] = [
                                    'billing_id' => $currentBill['id'],
                                    'estate_owner_id' => $estOwnerId,
                                    'payment_source' => $payData['payment_source'],
                                    'amount' => $currentBill['out_amount'],
                                    'paid_by' => $payData['paid_by'],
                                    'payer_name' => $payData['payer_name'],
                                    'cheque_no' => $payData['cheque_no'],
                                    'cashier' => $receipient,
                                    'status' => SUCCESS,
                                    'payer_contact' => $payData['payer_contact'],
                                    'payment_mode' => SINGLE_BILL_PAYMENT,
                                    'payment_type' => $payData['payment_type'],
                                    'transaction_channel' => 'Web',
                                    'bank_name' => $payData['bank_name'],
                                    'bank_branch' => $payData['bank_branch'], 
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
            
                                 $msg2 = "Paid GHS " . " " . number_format($amount,2) . " for bill " . $currentBill['inv_no'] .  '.' 
                                 . 'Remaining amount for this bill: GHS' . number_format($currentBill['out_amount'] - $amount,2) . '.'   ;
                                 $auditEndMsg .= $msg2;

                                 $oldBillsPayments[] = [
                                    'billing_id' => $currentBill['id'],
                                    'estate_owner_id' => $estOwnerId,
                                    'payment_source' => $payData['payment_source'],
                                    'amount' => $amount, 
                                    'paid_by' => $payData['paid_by'],
                                    'payer_name' => $payData['payer_name'],
                                    'cheque_no' => $payData['cheque_no'],
                                    'cashier' => $receipient,
                                    'status' => SUCCESS,
                                    'payer_contact' => $payData['payer_contact'],
                                    'payment_mode' => SINGLE_BILL_PAYMENT,
                                    'payment_type' => $payData['payment_type'],    
                                    'transaction_channel' => 'Web',
                                    'bank_name' => $payData['bank_name'],
                                    'bank_branch' => $payData['bank_branch'], 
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
                      
                        // calculate outstanding_amount without arrears  for this bill
                        $outStand =  $currentOutstanding - $data['amount'];
                        $paidAmt = $bill['paid_amount'] + $data['amount'];
                        $data['status'] = SUCCESS;
                        $data['transaction_id'] = $transacId;
                        $data['arrears'] = $outStand;

                        $auditEndMsg = "$paymentType of GHS " . number_format($data['amount'], 2) . " on bill $billInvNo. Outstanding amount: GHS " . number_format($outStand, 2) . ".";
                      
                        $payHistoryQuery = new Builder($db);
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
                            'amount' => $data['amount'],
                            'status' => SUCCESS,
                            'payment_mode' => SINGLE_BILL_PAYMENT
                         ]);

                        $bQuery = new Builder($db);
                        $bQuery->table('billings')->where('id', $billId)->update(['outstanding_amount' => $outStand, 'bill_arrears' => $outStand, 'paid_amount' => $paidAmt]);

                        // default transaction channel should be Web;
                        $data['transaction_channel'] = 'Web';
                        $payId =  $payQuery->table('payments')->insert($data);
                    }
                 

                } else {
                    // If payment source = Cheque
                
                    // if paying for outstanding amount of old bills
                    if($payData['amount'] > $currentOutstanding) {

                        $auditEndMsg .= 'Below is the breakdown of single bill payments of bills.';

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
                        'amount' => $payData['amount'],
                        'status' => PENDING,
                        'payment_mode' => SINGLE_BILL_PAYMENT
                       ]);

                    
                                    
                             
                        while(!empty($payables) && $amount > 0) {
                            $currentBill = array_shift($payables); // Get the first bill and remove it from the array
            
                           
                            if($amount >= $currentBill['out_amount']) {
                                 // since 1500 > 1000 for bill 1
                                 // 1500 - 1000
                                 // outstanding = 0. fully paid bill 1
                                 // remaining amount 500
                                 $amount -= $currentBill['out_amount'];

                                 $msg1 = "Fully paid GHS " .  " " . number_format($currentBill['out_amount'],2)  . " for bill ". $currentBill['inv_no'] .  ' with amount GHS' . number_format($currentBill['out_amount'],2) . '.';
                                 $auditEndMsg .= $msg1;
                               
                                 $oldBillsPayments[] = [
                                    'billing_id' => $currentBill['id'],
                                    'estate_owner_id' => $estOwnerId,
                                    'payment_source' => $payData['payment_source'],
                                    'amount' => $currentBill['out_amount'],
                                    'paid_by' => $payData['paid_by'],
                                    'payer_name' => $payData['payer_name'],
                                    'cheque_no' => $payData['cheque_no'],
                                    'cashier' => $receipient,
                                    'status' => PENDING,
                                    'payer_contact' => $payData['payer_contact'],
                                    'payment_mode' => SINGLE_BILL_PAYMENT,
                                    'payment_type' => $payData['payment_type'],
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
                                 
                                 $msg2 = "Paid GHS " . " " . number_format($amount,2) . " for bill " . $currentBill['inv_no'] .  '.' 
                                 . 'Remaining amount for this bill: GHS' . number_format($currentBill['out_amount'] - $amount,2) . '.'   ;
                           
                                 $auditEndMsg .= $msg2;
                                 
                                 $oldBillsPayments[] = [
                                    'billing_id' => $currentBill['id'],
                                    'estate_owner_id' => $estOwnerId,
                                    'payment_source' => $payData['payment_source'],
                                    'amount' => $amount, 
                                    'paid_by' => $payData['paid_by'],
                                    'payer_name' => $payData['payer_name'],
                                    'cheque_no' => $payData['cheque_no'],
                                    'cashier' => $receipient,
                                    'status' => PENDING,
                                    'payer_contact' => $payData['payer_contact'],
                                    'payment_mode' => SINGLE_BILL_PAYMENT,
                                    'payment_type' => $payData['payment_type'],  
                                    'transaction_channel' => 'Web',
                                    'bank_name' => $payData['bank_name'],
                                    'bank_branch' => $payData['bank_branch'], 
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
                         
                    
                    } else {

                       
                        // calculate outstanding_amount without arrears  for this bill
                        
                        $outStand =  $currentOutstanding - $data['amount'];
                        $paidAmt = $bill['paid_amount'] + $data['amount'];
                        $data['transaction_id'] = $transacId;
                        $chequeOutStand = $data['arrears'] = $outStand;

                        $auditEndMsg = "$paymentType of GHS " . number_format($data['amount'], 2) . " on bill $billInvNo.";

                        $payHistoryQuery = new Builder($db);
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
                            'amount' => $data['amount'],
                            'status' => PENDING,
                            'payment_mode' => SINGLE_BILL_PAYMENT
                         ]);

                        // default transaction channel should be Web;
                        $data['transaction_channel'] = 'Web';
                        
                        $payId =  $payQuery->table('payments')->insert($data);
                        $dateTime = (new Date())->getCurrentDate('jS F Y H:i A');
                    }
                    
                }
            
            
            // We build payment success message that will be sent when OTP is verified
             
                    
            // Get Estate owner
            $customer = $owner['client'];
            $phone = $owner['phone'];

            // Get estate account no
            if($bill['type'] !== ONETIME) {
                $estateQuery = new Builder($db);
                $estate = $estateQuery->table('estates')->where('id', $bill['estate_id'])->select(['account_no'])->first();
                $accNo = $estate['account_no'];
            } else {
                $invNo = $bill['inv_no'];
                $accNo = "Bill $invNo";
            }
        
            // We let the estate owner know who paid the bill on their behalf when the 'paid_by' is 'Others'
            if(isset($data['paid_by']) && $data['paid_by'] === 'Others') {
                $payer = $data['payer_name'];
                $payerContact = $data['payer_contact'];

             
            }

          
            
            $key = "MkH5aKGP6mBfP69hDLbIJMJqP";
            $title = SHC;


            if ($paymentSource === CHEQUE) {
                
               
                $chequeTempData = [
                    'account' => $accNo,
                    'datetime' => $dateTime
                ];

                $chequeSMS = replaceTemplatePlaceholders($chequeTempData, $smsChequeTemplate);
               
                if($paidBy === SELF) {
                    $chequeUrl = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$chequeSMS&sender_id=$title";
                    $response = file_get_contents($chequeUrl);
                } else {
                    $otherPhone = $data['payer_contact'];
                    $contacts = [$otherPhone, $phone];

                    foreach ($contacts as $phone) {
                        $chequeUrl = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$chequeSMS&sender_id=$title";
                        $response = file_get_contents($chequeUrl);
                    }
                }
                
            } else {

                $currentBillQuery = new Builder($db);
                $totalArrearsOnBillQuery = new Builder($db);

                $billDetail = $currentBillQuery->table('billings')->where('id', $bill['id'])->select('(bill_amount - paid_amount + penalty - discount) as bill_outstanding')->firstOrFail();
                $totalArrearsOnBillSql = "SELECT IFNULL(SUM(bill_amount - paid_amount + penalty - discount),0) AS arrears FROM billings WHERE (bill_amount - paid_amount + penalty - discount) > 0 AND estate_id = ? AND bill_year < ? AND billings.type IS NULL";
                $totalArrearsOnBill = $totalArrearsOnBillQuery->statement(sql: $totalArrearsOnBillSql, bindings: $oldBillsBindings, first: true);
              
                $totalAmountToBePaid = $totalArrearsOnBill['arrears'] + $billDetail['bill_outstanding'];

                $otherPayTempData = [
                    'paysource' => $paymentSource,
                    'amount' => number_format($data['amount'], 2),
                    'paytype' => $paymentType,
                    'account' => $accNo,
                    'outstanding' => number_format($totalAmountToBePaid,2)
                ];

                $otherPaySMS = replaceTemplatePlaceholders($otherPayTempData, $smsOtherTemplate);
            

                if($paidBy === SELF) {

                    $otherPaymentUrl = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$otherPaySMS&sender_id=$title";
                    $response = file_get_contents($otherPaymentUrl);

                } else {

                    $otherPhone = $data['payer_contact'];
                    $contacts = [$otherPhone, $phone];

                    foreach ($contacts as $phone) {
                        $otherPaymentUrl = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$otherPaySMS&sender_id=$title";
                        $response = file_get_contents($otherPaymentUrl);
                    }

                }
            }

            unset($_SESSION['code']);

            $amtEntered = number_format($data['amount'],2);
            
            $auditMsg = "Single Bill Payment of GHS $amtEntered made with $paymentSource by {$data['payer_name']}.";
           
            $auditMsg .= $auditEndMsg;

            if($paymentSource === CHEQUE) {

            $auditEndMsg.= "Cheque with cheque number: {$data['cheque_no']} will have to be withdrawn to reflect successfull payment of bill(s).";

            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => SINGLE_BILL_PAYMENT,
                'audit_type' => 'TransactionAudit',
                'role_name' => $login_roleName,
                'module' => ACCOUNT_MANAGEMENT,
                'status' => 'Success',
                'description' => $auditMsg,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
                
             echo "<script>alert('Single bill payment made with Cheque. Pending bank withdrawal.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";

            } else  {

            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => SINGLE_BILL_PAYMENT,
                'audit_type' => 'TransactionAudit',
                'role_name' => $login_roleName,
                'module' => ACCOUNT_MANAGEMENT,
                'status' => 'Success',
                'description' => $auditMsg,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);

             echo "<script>alert('Single bill payment made.'); window.location='../../../../pages/billings/bill-details.php?id=$billInvNo'</script>";
            }

            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    // notify('danger', "Duplicate entry. Please enter unique values.");
                  
                    
                } else {
                    // Handle other PDO exceptions
                    $msg =  "Error: " . $e->getMessage();
                    notify('danger', $msg);
                   
                    dd($e->getTrace());
                }

             
            }
        
  
}




