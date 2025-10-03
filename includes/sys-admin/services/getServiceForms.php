<?php
require_once './../../includes/class/Builder.php';


try {
    
    
    $queryBuilder = new Builder($db);
 
    // get billing types
    $billingTypes = $queryBuilder->table('billing_types')->orderBy('name')->select(['id', 'name', 'code', 'fee'])->get();

 
} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     header('location: ' . $_SERVER['HTTP_REFERER']);
 } else {
     // Handle other PDO exceptions
     $msg =  $e->getMessage();

     notify('danger',  "Error: " . $msg);
     header('location: ' . $_SERVER['HTTP_REFERER']);
 }
}

