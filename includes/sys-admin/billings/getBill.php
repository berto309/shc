<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
  

$id = isset($_GET['id']) ? $_GET['id'] : false;;

try {
    
    $query = new Builder($db);
    $consolidatedQuery = new Builder($db);
    $consolidatedBills = [];
    $totalOutStandConsolidatedAmt = 0;
    $totalConsolidatedBillAmount = 0;
    
  
  
   
        try {

             // get bill
            $billDetail = $query->table('billings')
            ->join(table: 'estate_owners', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
            ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id', type: 'LEFT')
            ->select(columns: [
                'billings.id',
                'billings.type',
                'client',
                'client_contact',
                'estate_owners.phone',
                'estate_owners.email',
                'estates.estate_address', 
                'estates.account_no',
                'billings.class',
                'billings.bill_amount',
                '(select name from estate_codes where id = estates.estate_code_id) as estate_name',
                'estates.lease_expiry_date',
                'estates.file_no',
                'billings.class',
                'outstanding_amount',
                'billings.estate_owner_id',
                'billings.bill_generated_date',
                'billings.inv_no',
                'billings.bill_arrears',
                'billings.bill_year',
                'billings.discount',
                'billings.penalty',
                'billings.paid_amount',
                'billings.credit_balance',
                'billings.credit_bal_paymethod',
                'billings.bill_type',
                'billings.bill_year',
                'billings.estate_id',
                'billings.from_year',
                'billings.to_year',
                'billings.consolidated_batchid',
                '(bill_amount - paid_amount + penalty - discount) as bill_outstanding'
            ])
            ->where('billings.inv_no', $id)
            ->firstOrFail();

                
            if(isConsolidatedBill($billDetail)) {

                $consolidatedBills = $consolidatedQuery->table('billings')
                                                        ->where('consolidated_batchid', $billDetail['consolidated_batchid'])
                                                        ->select([
                                                            'id',
                                                            'inv_no',
                                                            'bill_amount',
                                                            'paid_amount',
                                                            'bill_type',
                                                            'type',
                                                            '(bill_amount - paid_amount + penalty - discount) as bill_outstanding'
                                                        ])
                                                        ->get();
                

                $totalOutStandConsolidatedAmt = array_reduce($consolidatedBills, function($carry, $bill){
                        return $carry + $bill['bill_outstanding'];
                }, 0);

                $totalConsolidatedBillAmount = array_reduce($consolidatedBills, function($carry, $bill){
                        return $carry + $bill['bill_amount'];
                }, 0);
                
                

                
            }
            
          
        
        } catch (\Exception  $e) {

            // redirect to error 404 page if record is not found.  
             
            
            header ('location: ' . '../../pages/errors/404.php');
          
        
         } 
        
            
    $totalArrearsQuery = new Builder($db);
    $totalArrearsOnBillQuery = new Builder($db);
    $totalPaymentsQuery = new Builder($db);
    $oldBillsQuery = new Builder($db);
    $oldBillsSql = "SELECT (bill_amount - paid_amount + penalty - discount) AS out_amount, bill_year, from_year, to_year FROM billings WHERE estate_id = ? AND bill_year < ? AND billings.type IS NULL ORDER BY bill_year ASC";
    

    $currentBillYear = $billDetail['bill_year'];
    $currentEstate = $billDetail['estate_id'];
    $oldBillsBindings = [$currentEstate, $currentBillYear]; 
    
    $totalArrearsOnBillSql = "SELECT IFNULL(SUM(bill_amount - paid_amount + penalty - discount),0) AS arrears FROM billings WHERE (bill_amount - paid_amount + penalty - discount) > 0 AND estate_id = ? AND bill_year < ? AND billings.type IS NULL";
    $totalArrearsOnBill = $totalArrearsOnBillQuery->statement(sql: $totalArrearsOnBillSql, bindings: $oldBillsBindings, first: true);
  
    $totalAmountToBePaid = $totalArrearsOnBill['arrears'] + $billDetail['bill_outstanding'];

   
    
    $previousBills = $oldBillsQuery->statement(sql: $oldBillsSql, bindings: $oldBillsBindings);
   
    // $outstandingPayments = $totalPaymentsQuery->table('billings')->where('bill_type', $billDetail['bill_type'])
    //                                     ->where('estate_id', $billDetail['estate_id'])
    //                                     ->where('bill_year', '<', $billDetail['bill_year'])
    //                                     ->sum('paid_amount');

    // $totalPayments = $billDetail['paid_amount'] + $outstandingPayments;
    
    $id_inv = $billDetail['id'];

    // for the payment detail Sum
    $totalQuery = "SELECT IFNULL(SUM(amount),0) AS amt FROM payments where billing_id='$id_inv' and status = 'success'";
    $res_total = mysqli_query($conn, $totalQuery);
    $totalAmount = mysqli_fetch_assoc($res_total);

    $estateOwnerQuery = new Builder($db);
    $owner = $estateOwnerQuery->table('estate_owners')->where('id', $billDetail['estate_owner_id'])->select(['id', 'owner_wallet'])->firstOrFail();

    $outStandingBalanceQuery  = new Builder($db);

    // Outstanding Account Balance
    $estateOwnerOutstandingAmount =  $outStandingBalanceQuery->table('estate_owners')
    ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
    ->where('billings.estate_owner_id', $owner['id'])
    ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
    ->whereNull('billings.type')
    ->sum(column: "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount)");

    $accountBal = $estateOwnerOutstandingAmount - $owner['owner_wallet'];
       
    // get payments
    $payQuery = new Builder($db);
  
    // get bill payment history
       $payments = $payQuery->table('payments')->select(columns: [
        'payments.id',
        'bill_type',
        'payments.billing_id',
        'transaction_id',
        'cashier',
        'account_no',
        'payer_name',
        'phone',
        'payer_contact',
        'transaction_id',
        'payment_source',
        'payments.status as payment_status',
        "CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client", 
        'payment_mode',
        'payment_type',
        'bank_name',
        'bank_branch',
        'payment_source',
        'payment_date',
        'paid_by',
        'amount',
        'arrears',
        'status',
        'bill_amount',
        'payment_date'
    ])
    ->join(table: 'billings', first: 'payments.billing_id', operator: '=', second: 'billings.id')
    ->join(table: 'estate_owners', first: 'estate_owners.id', operator: '=', second: 'billings.estate_owner_id')
    ->join(table: 'estates', first: 'estates.id', operator: '=', second: 'billings.estate_id', type: 'LEFT')
    ->where('payments.billing_id', $billDetail['id'])
    ->get();
    
    

    

 } catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     header('location:' . $_SERVER['HTTP_REFERER']);

 } else {
     // Handle other PDO exceptions
     $msg = "Error: " . $e->getMessage();
     notify('danger',  $msg);
     
     header('location:' . $_SERVER['HTTP_REFERER']);
 }
}



