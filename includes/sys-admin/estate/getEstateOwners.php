<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_PROPERTY_OWNERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {

    $db = new Builder($db);

    // get estates  owners
    $owners = $db->table('estate_owners')->orderBy('id', 'DESC')->get();
        
           

    
} catch (Exception $e) {

    
    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger',  "Duplicate entry. Please enter unique values.");
        header('location: ' . $_SERVER['HTTP_REFERER']);
    } else {
       dd($e->getMessage());
        // Handle other PDO exceptions
        $msg =  $e->getMessage();
   
        notify('danger',  "Error: " . $msg);
        header('location: ' . $_SERVER['HTTP_REFERER']);
    }
}





