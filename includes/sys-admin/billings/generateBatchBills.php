<?php
require_once '../../../includes/links/session.php';
require_once '../../../includes/links/role-access-constants.php';
require_once '../../../includes/function/functions.php';
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/class/FormValidator.php';


if(cannot(GENERATE_BATCH_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $data = [
        'bill_type_id' => inputValue($_POST['bill_type_id']),
        'estate_code_id' => inputValue($_POST['estate_code_id']),
        'year' => inputValue($_POST['year']),
    ];

    $bill_type_id = $data['bill_type_id'];
    $year = $data['year'];
    $estId = $data['estate_code_id'];

    if ((int) $year > date('Y')) {
        echo "<script>alert('Bill can not be generated for this year'); window.location='../../../../pages/billings/generate-batch-bills.php'</script>";
      return;
  }
     
    $rules = [
        'bill_type_id' => 'required',   
        'estate_code_id' => 'required',   
        'year' => 'required',   
    ];

    $customAttributes = [
        'bill_type_id' => 'Bill Type',
        'estate_code_id' => 'Estate',
    ];

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();

        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
                    $btypeQuery = new Builder($db);

                    $bill_type = $btypeQuery->table('billing_types')->where('id', $bill_type_id)->select(['id', 'name'])->firstOrFail();

                    $btypeId = $bill_type['id'];
                    $btypeName = $bill_type['name'];
                        
                        // check if there are billings for estates with given bill type and bill year. If an estate is selected
                        // then all properties in that estate will have bills generated for. Else if 'All' is selected then
                        // Bills will be generated for all estates with given year and bill type

                        // This is to avoid bill duplicates of given bill year and given bill type

                        $bindings = [$btypeId, $year, ACTIVE];
                
                        $title = 'All Estates';

                        $sql = "
                                select 
                                estates.plot_size, 
                                YEAR(DATE_ADD(purchase_date, INTERVAL lease_period YEAR)) - YEAR(NOW()) AS number_of_years,
                                (select name from property_classes where id = property_class_id) as property_class, 
                                (select rate from property_classes where id = property_class_id) as property_class_rate,
                                billing_types.code, 
                                estates.estate_owner_id as owner, 
                                CONCAT(owner_title, ' ', first_name, ' ' , other_names, ' ',  last_name) as client,
                                estate_owners.phone as client_contact,
                                estates.id as est_id from estates 
                                JOIN estate_owners ON estate_owners.id = estates.estate_owner_id
                                JOIN billing_types ON billing_types.id = ?
                                and not EXISTS (
                                select 1 from billings where billings.estate_id = estates.id
                                    and billings.bill_year = ?
                                    and billings.bill_type_id = billing_types.id
                                )
                                where estates.account_status = ?
                        ";

                        if($estId !== 'All'){
                            $sql .= " and  estates.estate_code_id = ?";
                            $bindings[] = $estId;

                            $estateQuery = new Builder($db);
                            $estCode = $estateQuery->table('estate_codes')->where('id', $estId)->select(['name'])->firstOrFail();

                            $title = $estCode['name'];
                        }
                    
                        $billQuery = new Builder($db);
                        $estatesBillings = $billQuery->raw(sql: $sql, bindings: $bindings, perPage: null);
                        
                        $billGenQuery = new Builder($db);
                        $billCount = $billGenQuery->table('billings')->count();
                    
                        if (count($estatesBillings) > 0) {
                          
                            $batchBillQuery = new Builder($db);

                            $batch = $batchBillQuery->table('batch_bills')->insert(
                                [
                                    'bill_type' => $btypeName,
                                    'est_name' => $title,
                                    'generated_by' => $login_userid,
                                    'batch_year' => $year
                                ]
                            );

                            $batchBills = [];

                             foreach ($estatesBillings as $key => $estBill) {

                                    $plotSize = $estBill['plot_size'];
                                    $propClassRate = $estBill['property_class_rate'];
                                    $numOfYears = $estBill['number_of_years'];
                                    
                                    $billTotal = calculateBillAmount($numOfYears, $propClassRate, $plotSize);
       
                                    $data = [
                                        'estate_owner_id' => $estBill['owner'],
                                        'client' => $estBill['client'],
                                        'client_contact' => $estBill['client_contact'],
                                        'estate_id' => $estBill['est_id'],
                                        'bill_type' =>$btypeName,
                                        'bill_type_id' => $btypeId,
                                        'bill_amount' => $billTotal,
                                        'code' => $estBill['code'],
                                        'inv_no' => getBillCode($estBill['code'], $year, $billCount, $key),
                                        'billing_type' => NORMAL_BILL,
                                        'class' => $estBill['property_class'],
                                        'rate_multiplier' => $plotSize > DEFAULT_PLOT_SIZE ?  RATE_MULTIPLIER : 1,
                                        'outstanding_amount' => $billTotal,
                                        'plot_size' => $plotSize,
                                        'rate' => $propClassRate,
                                        'no_of_years' => $numOfYears,
                                        'batch_id' => $batch,
                                        'user_id' => $login_userid,
                                        'bill_year' => $year
                                    ];

                                    $batchBills[] = $data;

                            }   
                   
                            // generate bills in batch
                                $billQuery->table('billings')->bulkInsert(data: $batchBills);

                                $bills = $billQuery->table('estate_owners')->select(columns: [
                                    "billings.id", 
                                    "inv_no", 
                                    "bill_amount", 
                                    "bill_year", 
                                    "paid_amount", 
                                    'credit_balance',
                                    'credit_bal_paymethod',
                                    "client",
                                    "client_contact",
                                    "penalty", 
                                    "discount", 
                                    "bill_generated_date",
                                    "billings.estate_owner_id",
                                    "billings.bill_type_id",
                                    "billings.user_id",
                                    "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amount"
                                ])
                                ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
                                ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id', type: 'LEFT')
                                ->where(column: '(bill_amount - paid_amount + penalty - discount)', operator: '>', value: 0)
                                ->whereNull('billings.type')
                                ->orderBy(column: 'billings.bill_year')
                                ->get();

                            // Check if advance payment can be made 
                                // we group outstanding bills by estate owners id
                                $groupedOutstandingBills = array_reduce($bills, function($carry, $item) {
                                    $carry[$item['estate_owner_id']][] = $item;
                                    return $carry;
                                }, []);
                                
                                $estateOwnerIds = array_keys($groupedOutstandingBills);

                         

                            foreach ($estateOwnerIds as $key => $ownerId) {
                              

                                $oldBillUpdateQuery = new Builder($db);
                                $oldBillPayQuery = new Builder($db);
                                $payHistoryQuery = new Builder($db);
                                $paymentsCountQuery = new Builder($db);
                                $estOwnerQuery = new Builder($db);
                                $pendingAdvanceQuery = new Builder($db);
                                $paymentsQuery = new Builder($db);
    
                                $payHistoryData = [];
                                $oldBillsPayments = [];                    
                                $oldBillUpdates = [];


                                $ownerWallet = $estOwnerQuery->table('estate_owners')->where('id', $ownerId)->select('owner_wallet')->firstOrFail();
                                
                                $amount = $ownerWallet['owner_wallet'];
                                
                            
                                $estOwnerBills = $groupedOutstandingBills[$ownerId];

                                $totalOutstandingAmount = array_reduce($estOwnerBills, function($carry, $bill){
                                    return $carry + $bill['out_amount'];
                                }, 0);

                                                                    
                                    $pendingAdvancePaymentHistories = $pendingAdvanceQuery->table('payment_histories')
                                    ->where('estate_owner_id', $ownerId)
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

                                  
                                 


                                $payables = $estOwnerBills;

                                 
                                $cashier = 'System Generated';
                                $paymentSource = 'Auto Debit';
                                $payerName = 'Auto Payment';
                                $payerContact = '0302221422';
                                $transChannel = 'Web';
                                $paymentMode = 'Auto Advance Payment';

                                  // if owner has wallet balance
                            if($amount > 0) {

                              
                            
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
                                            'estate_owner_id' => $ownerId,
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
                                            'estate_owner_id' => $ownerId,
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
                                        $updateEstateWalletQuery->table('estate_owners')->where('id', $ownerId)->update(['owner_wallet' => $amount]);

                        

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
                                'estate_owner_id' => $ownerId,
                                'payment_source' => $paymentSource,
                                'amount' => $currentBill['out_amount'],
                                'paid_by' => SELF,
                                'payer_name' => $payerName,
                                'cheque_no' => $payHistoryChequeNo,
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
                                'estate_owner_id' => $ownerId,
                                'payment_source' => $paymentSource,
                                'amount' => $amount, 
                                'paid_by' => SELF,
                                'payer_name' => $payerName,
                                'cheque_no' => $payHistoryChequeNo,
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
                            }


                                                        
                            $AuditQuery = new Builder($db);
                            $AuditQuery->table('audit_trail')->insert(data: [
                                'user_id' => $login_userid,
                                'action' => 'Generate Batch Bills',
                                'audit_type' => USER_AUDIT,
                                'role_name' => $login_roleName,
                                'module' => BILLING_MANAGEMENT,
                                'status' => 'Success',
                                'description' => "$login_session generated $year batch bills for $title.",
                                'ip_address' => $_SERVER['REMOTE_ADDR'],
                                'channel' => 'Web'
                            ]);
                                
                           
                            echo "<script>alert('Batch bill generated!'); window.location='../../../pages/billings/batch-bill-generation.php'</script>";
                    } 
                else {
                    // we notify the user that that bill type for the year has already been generated.

                    echo "<script>alert('Bill for this year and bill type has already been generated!'); window.location='../../../../pages/billings/generate-batch-bills.php'</script>";
                  
                  }

            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
                } else {
                    // Handle other PDO exceptions
                    $_SESSION['danger'] =  "Error: " . $e->getMessage();
                    dd($e->getMessage());
                }

            }
               
            } else {

                // set old data to retrieve later if validation fails 
                setOldInput($_POST);
                
                // Validation failed, show errors in HTML form page
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

        }

}

function getBillCode($code, $year, $billCount, $key, $arrears = false) {

    $newSerial = $billCount + $key + 1;

    if($code === GRT) {
        
       if($arrears) {

        $inv = 'INVA' . $code . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);

       } else {

        $inv = 'INVN' . $code . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);
       
       }

    } else {
        $inv = 'INVO' . $code . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);
    }

    return $inv;
}

