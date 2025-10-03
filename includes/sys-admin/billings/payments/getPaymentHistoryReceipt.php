<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_PAYMENT_HISTORIES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;;



try {
    
    $q = new Builder($db);
    $payQuery = new Builder($db);

    // get payment history receipt
    
    try {
        $receipt = $q->table('payment_histories')
            ->where('transaction_id', $id)
            ->firstOrFail();
        
    } catch (\Exception $e) {
        header('location: ' . '../../pages/errors/404.php');
    }

    $queryTransaction = new Builder($db);
    $consolidatedBillPayments = [];
    $paymentDetails = [];

    $paymentDetails =  $queryTransaction->table('payments')
                ->join('billings', 'payments.billing_id','=','billings.id')
                ->join('estates', 'billings.estate_id','=', 'estates.id')
                ->join('estate_codes', 'estate_codes.id','=', 'estates.estate_code_id')
                ->where('payments.transaction_id', $id)
                ->select([
                    'payments.id',
                    'bill_type', 
                    'bill_year', 
                    'consolidated_batchid', 
                    'payment_mode', 
                    'payment_type', 
                    'amount', 
                    'inv_no',
                    'plot_no',
                    'estate_codes.name as estate_name',
                    'estates.account_no',
                    'type as onetime'
                ])
                ->get();

        
    
      
            
    

      $accNoMultiple = count(array_column($paymentDetails, 'acount_no')) > 1 && count(array_unique(array_column($paymentDetails, 'account_no'))) > 1 ? true : false ;
      $billMultiple = count(array_column($paymentDetails, 'inv_no')) > 1 ? true : false ;

      $receiptEstate = $paymentDetails[0]['estate_name'];
      $receiptBillNo = $paymentDetails[0]['inv_no'];
      $receiptAccNo = $paymentDetails[0]['account_no'];
      $receiptPltNo = $paymentDetails[0]['plot_no'];



  

} catch (\PDOException  $e) {
    notify('danger', $e->getMessage());
    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger',  "Duplicate entry. Please enter unique values.");
        
    } else {
        // Handle other PDO exceptions
        $msg = "Error: " . $e->getMessage();
        dd($msg);
        notify('danger',  $msg);

        
    }
}


function isConsolidatedPayment(array $receipt) {
    return $receipt['payment_mode'] === CONSOLIDATED_PAYMENT;
}
