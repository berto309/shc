<?php
require_once '../../../includes/links/session.php';
require_once '../../../includes/links/role-access-constants.php';
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/function/functions.php';

// $clientId = isset($_SESSION['client_id']) ? $_SESSION['client_id'] : false;;
// $estateId = isset($_SESSION['estate_id']) ? $_SESSION['estate_id'] : false;;
// $billType = isset($_SESSION['bill_type']) ? $_SESSION['bill_type'] : false;;

$clientId = isset($_POST['client_id']) ? $_POST['client_id'] : false;;
$estateId = isset($_POST['estate_id']) ? $_POST['estate_id'] : false;;
$billType = isset($_POST['bill_type']) ? $_POST['bill_type'] : false;;

if(cannot(GENERATE_SINGLE_BILL)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

    $billYearType = inputValue($_POST['year_type']);
    $yearFrom = inputValue($_POST['year_from']);
    $yearTo = inputValue($_POST['year_to']);
    $billAmt = inputValue($_POST['bill_amount']);
    $billingType = singleYearSelected() ? NORMAL_BILL : $_POST['billing_type'];

   
if (!$clientId || !$estateId || !$billType) {
    echo "<script>alert('Something went wrong!'); window.location='../../../pages/estates/estates.php'</script>";
    return;
}





if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
 

        $year = inputValue($_POST['year']);

   
        if ((int) $year > date('Y') || (int) $yearFrom > date('Y')) {
        
            echo "<script>alert('Bill can not be generated for this year'); window.location='../../../pages/estates/estates.php'</script>";
            return;
            
                
        }
           
         if(!singleYearSelected()) {
             if ((int) $yearFrom >= (int) $yearTo) {
        
                echo "<script>alert('Bill Year From can not be greater than or equal to Bill Year To'); window.location='../../../pages/estates/estates.php'</script>";
                return;
            }
         }
    
 
        // Proceed with further processing (e.g., saving to database)
      
            try {
  
        // check if bill type has been created for a given year

        $billQuery = new Builder($db);
        $estateQuery = new Builder($db);

        $estateStatus = $estateQuery->table('estates')->where('id', $estateId)->select(['account_status'])->first();

          if($estateStatus['account_status'] === 'Pending') {
            echo "<script>alert('Bill can not be generated for this property. Property status is Pending.'); window.location='../../../pages/estates/estates.php'</script>";
            return;
        } 

        if($estateStatus['account_status'] === EXPIRED) {
            echo "<script>alert('Bill can not be generated for this property. Property status is Expired.'); window.location='../../../pages/estates/estates.php'</script>";
            return;
        } 

        
        // check if bills already exists based on 'Bill Year Type' selected
        if(singleYearSelected()) {

             $billsExists = $billQuery->table('billings')
                                ->where('estate_id', $estateId)
                                ->where('bill_type_id', $billType)
                                ->where('bill_year', $year)
                                ->exists();
        } else {

            $rangeYears = ($yearTo - $yearFrom) + 1;
            $yearsBetween = [];

            for ($i=0; $i < $rangeYears ; $i++) { 
                 $yearsBetween[] = $yearFrom + $i;
            }

            $billsExists = $billQuery->table('billings')
                                ->whereIn('bill_year', $yearsBetween)
                                ->where('estate_id', $estateId)
                                ->where('bill_type_id', $billType)
                                ->exists();
        }
       
                                        
        if (singleYearSelected() && $billsExists){
            echo "<script>alert('Bill has already been generated for given year or bill type!'); window.location='../../../pages/estates/estates.php'</script>";
            return;
        } elseif (!singleYearSelected() && $billsExists){
            echo "<script>alert('Bill has already been generated for some of the years between given year ranges or bill type!'); window.location='../../../pages/estates/estates.php'</script>";
            return;
        }

       

        $oBillQuery = new Builder($db);
        
         $totalOutStandFromPrevBills = $oBillQuery->table('billings')
                                      ->where('estate_id', $estateId)
                                      ->where('bill_type_id', $billType)
                                      ->where('bill_year', $year - 1)
                                      ->select("outstanding_amount")
                                      ->first();

         $billArrears = $totalOutStandFromPrevBills['outstanding_amount'] ?? 0;
        
        // Perform db operation
        $oneTimeQuery = new Builder($db);
            
        $estateOwnerInfo = $oneTimeQuery->table('estates')
        ->where('estates.id', $estateId)
        ->select(columns: [
            'account_no',
            'file_no',
            "(select name from billing_types where id = $billType) as bill_type",
            "(select id from billing_types where id = $billType) as bill_type_id",
            "(select code from billing_types where id = $billType) as code",
            "(select name from property_classes where id = property_class_id) as property_class",
            "(select rate from property_classes where id = property_class_id) as property_class_rate",
            'plot_size',
            'YEAR(DATE_ADD(purchase_date, INTERVAL lease_period YEAR)) - YEAR(NOW()) AS number_of_years',
            'CONCAT(owner_title, " " , first_name, " " , other_names, " ",  last_name) as client',
            'estate_owner_id as owner',
            'estates.id as estate_id',
            'estate_owners.owner_wallet',
            'estate_owners.phone',
            'estates.account_no',
        ])
        ->join(table: 'estate_owners', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->first();

        
        $plotSize = $estateOwnerInfo['plot_size'];
        $propClassRate = $estateOwnerInfo['property_class_rate'];
        $numOfYears = $estateOwnerInfo['number_of_years'];
        $propClass = $estateOwnerInfo['property_class'];
        $accNo = $estateOwnerInfo['account_no'];

        $billGenQuery = new Builder($db);
        $billCount = $billGenQuery->table('billings')->count();
        $newSerial = $billCount + 1;
        $billsToGenerate = [];

        if(singleYearSelected()) {
        
            $billTotal = calculateBillAmount($numOfYears, $propClassRate, $plotSize);
            
            if($estateOwnerInfo['bill_type'] === GROUND_RENT) {
                $inv = generateBillCode($estateOwnerInfo['code'], $year, $newSerial);

            } else {
                $inv = generateBillCode($estateOwnerInfo['code'], $year, $newSerial, arrears: true);
            }

                $billsToGenerate[] = [
                    'estate_owner_id' => $estateOwnerInfo['owner'],
                    'client' => $estateOwnerInfo['client'],
                    'client_contact' => $estateOwnerInfo['phone'],
                    'estate_id' => $estateOwnerInfo['estate_id'],
                    'bill_type' => $estateOwnerInfo['bill_type'],
                    'bill_type_id' => $estateOwnerInfo['bill_type_id'],
                    'inv_no' => $inv,
                    'billing_type' => $billingType === NORMAL_BILL ? NORMAL_BILL : FIXED_BILL,
                    'bill_amount' => $billTotal,
                    'code' => $estateOwnerInfo['code'],
                    'class' => $propClass,
                    'rate_multiplier' => $plotSize > DEFAULT_PLOT_SIZE ?  RATE_MULTIPLIER : 1,
                    'rate' => $estateOwnerInfo['property_class_rate'],
                    'plot_size' => $plotSize,
                    'outstanding_amount' => $billTotal + $billArrears,
                    'bill_year' =>  $year,
                    'no_of_years' => $numOfYears,
                    'bill_arrears' => $billArrears,
                    'user_id' => $login_userid
                ];


        } else {
            // $inv = generateBillCode($estateOwnerInfo['code'], $yearFrom, $newSerial, arrears: true);
            // Number of bills to generate in a loop when Year Range is selected as Bill Year Type
            $numOfBills = ($yearTo - $yearFrom) + 1;
            
            for ($i=0; $i < $numOfBills ; $i++) {           
               
                        
                $billTotal = $billingType === NORMAL_BILL ? calculateBillAmount($numOfYears, $propClassRate, $plotSize) : $billAmt;
                // generate new increments for bill id and bill year
                $updatedSerial = $newSerial + $i;
                $updatedYearFrom = $yearFrom + $i;
                
                if($estateOwnerInfo['bill_type'] === GROUND_RENT) {
                    $inv = generateBillCode($estateOwnerInfo['code'], $updatedYearFrom, $updatedSerial);

                } else {
                    $inv = generateBillCode($estateOwnerInfo['code'], $updatedYearFrom, $updatedSerial, arrears: true);
                }

                

                $billsToGenerate[] =  [
                    'estate_owner_id' => $estateOwnerInfo['owner'],
                    'client' => $estateOwnerInfo['client'],
                    'client_contact' => $estateOwnerInfo['phone'],
                    'estate_id' => $estateOwnerInfo['estate_id'],
                    'bill_type' => $estateOwnerInfo['bill_type'],
                    'bill_type_id' => $estateOwnerInfo['bill_type_id'],
                    'inv_no' => $inv,
                    'billing_type' => $billingType === NORMAL_BILL ? NORMAL_BILL : FIXED_BILL,
                    'bill_amount' => $billTotal,
                    'code' => $estateOwnerInfo['code'],
                    'class' => $propClass,
                    'rate_multiplier' => $plotSize > DEFAULT_PLOT_SIZE ?  RATE_MULTIPLIER : 1,
                    'rate' => $estateOwnerInfo['property_class_rate'],
                    'plot_size' => $plotSize,
                    'outstanding_amount' => $billTotal + $billArrears,
                    'bill_year' =>  $updatedYearFrom,
                    'no_of_years' => $numOfYears,
                    'bill_arrears' => $billArrears,
                    'user_id' => $login_userid
                ];

            }
        }

    
  
  
      $oneTimeQuery->table('billings')->bulkInsert(data: $billsToGenerate);

           

    // Check if advance payment can be made 


    $oldBillUpdateQuery = new Builder($db);
    $oldBillPayQuery = new Builder($db);
    $payHistoryQuery = new Builder($db);
    $paymentsCountQuery = new Builder($db);
    $paymentsQuery = new Builder($db);

    $payHistoryData = [];
    $oldBillsPayments = [];                    
    $oldBillUpdates = [];

    $amount = $estateOwnerInfo['owner_wallet'];
    $estOwnerId = $estateOwnerInfo['owner'];


    $pendingAdvanceQuery = new Builder($db);
    $lastPayHistory = null;


    $bills = $billQuery->table('estate_owners')->select(columns: [
        "billings.id", 
        "inv_no", 
        "bill_amount", 
        "bill_year", 
        "paid_amount", 
        "penalty", 
        "discount", 
        "client",
        "client_contact",
        "bill_generated_date",
        "billings.estate_owner_id",
        "billings.bill_type_id",
        "billings.user_id",
        "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amount"
    ])
    ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
    ->where('billings.estate_owner_id', $estateOwnerInfo['owner'])
    ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
    ->whereNull('billings.type')
    ->orderBy('billings.bill_year')
    ->get();


   
    $totalOutstandingAmount = array_reduce($bills, function($carry, $bill){
        return $carry + $bill['out_amount'];
    }, 0);

    $payables = $bills;

    
    $cashier = 'System Generated';
    $paymentSource = 'Auto Debit';
    $payerName = 'Auto Payment';
    $payerContact = '0302221422';
    $transChannel = 'Web';
    $paymentMode = 'Auto Advance Payment';

      
    $pendingAdvancePaymentHistories = $pendingAdvanceQuery->table('payment_histories')
    ->where('estate_owner_id', $estOwnerId)
    ->where('status', PENDING)
    ->where('payment_source', CHEQUE)
    ->where('payment_mode', ADVANCE_PAYMENT)
    ->select(['amount', 'transaction_id', 'payment_source', 'cheque_no'])
    ->get();

    $allPayHistoriesTransac = array_column($pendingAdvancePaymentHistories, 'transaction_id');
    $selectedCheque = [];
    $chequeToBeUsed = [];

    if(count($pendingAdvancePaymentHistories) > 0) {
        // we select which pending cheque that belongs to the should be used if the 
        // cheque has not yet been cleared. This cheque will be used for the advance payment until it 
        // is used up. if it is used up then we check for other pending cheques that belong to the estaete
        // owner. When the cheque is updated, then we updated the advance payments of bills to success and
        // add the remaining amount to the owner wallet

        $allAdvancePendingIds = array_column($pendingAdvancePaymentHistories, 'transaction_id');
        $allAdvancePendingPayments = $paymentsQuery->table('payments')->whereIn('transaction_id', $allAdvancePendingIds)->select(['transaction_id', 'amount', 'cheque_no'])->get();

       
        foreach($pendingAdvancePaymentHistories as $payHis) {

         
            $filteredPayments = array_filter($allAdvancePendingPayments, function($pay) use($payHis) {
              return $pay['transaction_id'] === $payHis['transaction_id'];
              });
        
              $totalBreakdownPayments = array_sum(array_column($filteredPayments, 'amount'));
        
              $breakdownTransacId = $payHis['transaction_id'];
                
               $amtLeft = $payHis['amount'] - $totalBreakdownPayments;
        
              if($amtLeft >= $totalOutstandingAmount) {
               
                  $selectedCheque[] = [
                      'transaction_id' => $payHis['transaction_id'],
                      'cheque_no' => $payHis['cheque_no'],
                      'amount' => $amtLeft // new amount to be used
                  ];

                  
              }
            }

           

          
    }


   
     $selectTransacId = $selectedCheque[0]['transaction_id'] ?? null;
     $selectedAmount = $selectedCheque[0]['amount'] ?? null;
     $selectedChequeNo = $selectedCheque[0]['cheque_no'] ?? null;

   
    // if owner has wallet balance
    if($amount > 0) {

     
        $payables = $bills;
        $index = 0;
  
           
                while(!empty($payables) && $amount > 0) {

                    
                    $transacId = generateShortId();
                    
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
                            'payment_source' => $paymentSource,
                            'amount' => $currentBill['out_amount'],
                            'paid_by' => SELF,
                            'payer_name' => $payerName,
                            'cashier' => $cashier,
                            'status' => SUCCESS,
                            'payer_contact' => $payerContact,
                            'payment_mode' => $paymentMode,
                            'payment_type' => FULL_PAYMENT,
                            'transaction_channel' => $transChannel,      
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
                        
                     
                         
                         $oldBillsPayments[] = [
                            'billing_id' => $currentBill['id'],
                            'estate_owner_id' => $estOwnerId,
                            'payment_source' => $paymentSource,
                            'amount' => $amount, 
                            'paid_by' => SELF,
                            'payer_name' => $payerName,
                            'cashier' => $cashier,
                            'status' => SUCCESS,
                            'payer_contact' => $payerContact,
                            'payment_mode' => $paymentMode,
                            'payment_type' => PART_PAYMENT, 
                            'transaction_channel' => $transChannel,      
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

            

        

            $updateEstateWalletQuery = new Builder($db);
            $updateEstateWalletQuery->table('estate_owners')->where('id', $estOwnerId)->update(['owner_wallet' => $amount]);

        
    
    } else if(!is_null($selectedAmount)) {
        // check is estate owner has a pending advance cheque with us. then
        // that amount will be used for the breakdown of payment of bills
        // the payment records on the bill will be pending 

        
    
        $amount = $selectedAmount;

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
                    'payment_source' => $paymentSource,
                    'amount' => $currentBill['out_amount'],
                    'paid_by' => SELF,
                    'payer_name' => $payerName,
                    'cheque_no' => $selectedChequeNo,
                    'cashier' => $cashier,
                    'status' => PENDING,
                    'payer_contact' => $payerContact,
                    'payment_mode' => $paymentMode,
                    'payment_type' => FULL_PAYMENT,
                    'transaction_channel' => 'Web',      
                    'transaction_id' => $selectTransacId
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


                 $oldBillsPayments[] = [
                    'billing_id' => $currentBill['id'],
                    'estate_owner_id' => $estOwnerId,
                    'payment_source' => $paymentSource,
                    'amount' => $amount, 
                    'paid_by' => SELF,
                    'payer_name' => $payerName,
                    'cheque_no' => $selectedChequeNo,
                    'cashier' => $cashier,
                    'status' => PENDING,
                    'payer_contact' => $payerContact,
                    'payment_mode' => $paymentMode,
                    'payment_type' => PART_PAYMENT,
                    'transaction_channel' => 'Web',      
                    'transaction_id' => $selectTransacId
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
            $oldBillPayQuery->table('payments')->bulkInsert($oldBillsPayments);
    }

                                                        
                $AuditQuery = new Builder($db);
                $AuditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => 'Generate Single Bill',
                    'audit_type' => USER_AUDIT,
                    'role_name' => $login_roleName,
                    'module' => BILLING_MANAGEMENT,
                    'status' => 'Success',
                    'description' => "$login_session generated a single bill with ID $inv for estate property with account number $accNo.",
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);

                if(singleYearSelected()) {

                    echo "<script>alert('Single bill generated!'); window.location='../../../pages/estates/estates.php'</script>";

                } else {

            
                
                  if(isset($yearTo)) {
                     echo "<script>alert('Year Range bills generated!'); window.location='../../../pages/estates/total-bill-year-range-summary.php?id=" . $accNo . "&from=" . $yearFrom .  "&to=" .  $yearTo .  "'</script>";
                    
                    } else {
                    
                        echo "<script>alert('Year Range bills generated!'); window.location='../../../pages/estates/total-bill-year-range-summary.php?id=" . $accNo . "&from=" . $yearFrom . "'</script>";
                    }
                }
                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
                    dd($e->getMessage());
                } else {
                    // Handle other PDO exceptions
                    // $_SESSION['danger'] =  "Error: " . $e->getMessage();
                    
                    dd($e->getMessage());
                }

             

            }
            

            
}


function singleYearSelected() {

    return inputValue($_POST['year_type']) === SINGLE_YEAR;
}