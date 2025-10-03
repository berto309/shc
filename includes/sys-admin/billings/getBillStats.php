<?php
require_once '../../includes/class/Builder.php';
require_once '../../includes/function/functions.php';

if(cannot(BILL_DASHBOARD)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
  
try {
    
    $queryBuilder = new Builder($db);
  
    $sql = "SELECT IFNULL(SUM(bill_amount),0) as total_bills, 
            IFNULL(SUM(paid_amount),0) as total_paid_amts, 
            IFNULL(SUM(bill_amount + penalty - discount - paid_amount),0) AS total_outstand from billings";
    
    $billStats = $queryBuilder->raw(sql: $sql, perPage: null);
    $stats = $billStats[0];

    $defaultedQuery = new Builder($db);

    $stats['defaulted_bills'] =  $defaultedQuery->table('billings')->where('paid_amount', 0)->sum('bill_amount + penalty - discount - paid_amount');

    $payQuery = new Builder($db);
    $partialPayments = $payQuery->table('payments')->where('payment_type', PART_PAYMENT)->sum('amount');
    
  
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

 