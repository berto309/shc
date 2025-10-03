<?php
require_once '../../includes/class/Builder.php';

if(cannot(PROPERTY_CLASSES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
  
try {
    
    $queryBuilder = new Builder($db);
  
    // get estates with their owners
    $propertyClasses = $queryBuilder->table('property_classes')
    ->select(columns: '*')
    ->orderBy('id', 'DESC')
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

