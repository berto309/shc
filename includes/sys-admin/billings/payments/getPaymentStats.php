<?php
require_once '../../includes/class/Builder.php';
require_once '../../includes/function/functions.php';

if(cannot(TRANSACTION_DASHBOARD)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {
    
    
    // get payments stats
    
    
    $payQuery = new Builder($db);
    $paymentStats = $payQuery->table('payments')
        ->select([
        "IFNULL(SUM(CASE WHEN status = '" . FAILED .  "' THEN amount ELSE 0 END), 0) AS failed_total", 
        "IFNULL(SUM(CASE WHEN status = '" . PENDING .  "' OR status = '" . PENDING_OTP . "' THEN amount ELSE 0 END), 0) AS pending_total",
        "IFNULL(SUM(CASE WHEN payment_source = '" . CASH .  "' THEN amount ELSE 0 END), 0) AS cash_total", 
        "IFNULL(SUM(CASE WHEN payment_source = '" . MOMO .  "' THEN amount ELSE 0 END), 0) AS momo_total", 
        "IFNULL(SUM(CASE WHEN payment_source = '" . CHEQUE .  "' THEN amount ELSE 0 END), 0) AS cheque_total", 
        "IFNULL(SUM(CASE WHEN payment_source = '" . BANK_TRANSFER .  "' THEN amount ELSE 0 END), 0) AS bank_total", 
        "IFNULL(SUM(CASE WHEN paid_by = '" . OTHERS .  "' THEN amount ELSE 0 END), 0) AS others_total"
        ])
        ->first();
       
  
    $billQuery = new Builder($db);

    $sql = "SELECT 
            IFNULL(SUM(bill_amount),0) as total_bills, 
            IFNULL(SUM(paid_amount),0) as total_payments from billings";
    
    $billStats = $billQuery->raw(sql: $sql, perPage: null);
    $billStats = $billStats[0];
 
} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     dd($e->getMessage());
     notify('danger',  "Duplicate entry. Please enter unique values.");
     header('location:' . $_SERVER['HTTP_REFERER']);

 } else {
     // Handle other PDO exceptions
     $msg = "Error: " . $e->getMessage();
     dd($msg);
     notify('danger',  $msg);

     header('location:' . $_SERVER['HTTP_REFERER']);
 }
}

