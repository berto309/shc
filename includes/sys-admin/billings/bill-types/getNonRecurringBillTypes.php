<?php
require_once '../../../../class/Builder.php';
require_once '../../../../function/functions.php';


try {
    
    $queryBuilder = new Builder($db);
  
    // get non recurring bill types
    $nonRecurringBillTypes = $queryBuilder->table('billing_types')
                        ->select(columns: ['id', 'name', 'code', 'fee', 'frequency', 'default_amount', 'glcode'])
                        ->where('frequency', 'Non Recurring')
                        ->orWhere('name', GROUND_RENT_ARREARS)
                        ->orderBy('name', 'ASC')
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

