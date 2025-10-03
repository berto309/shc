<?php
require_once '../../includes/class/Builder.php';

if(cannot(MESSAGE_TEMPLATES))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

try {
   
    $queryBuilder = new Builder($db);

    $msgTemplates =  $queryBuilder->table('msg_templates')->select('*')->get();

} catch (Exception $e) {

    
    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger', "Duplicate entry. Please enter unique values.");
    } else {
        // Handle other PDO exceptions
        $msg =  "Error: " . $e->getMessage();
        notify('danger', $msg);
    }

 
}




