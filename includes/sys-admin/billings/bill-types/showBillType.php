<?php
require_once '../../includes/class/Builder.php';


if(cannot(EDIT_BILL_RATE)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
    try {
        $queryBuilder = new Builder($db);      
        $billType = $queryBuilder->table('billing_types')->select('*')->where('id', $id)->firstOrFail();
       
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }



 
