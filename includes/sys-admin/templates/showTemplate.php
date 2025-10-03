<?php
require_once '../../includes/class/Builder.php';

if(cannot(EDIT_MESSAGE_TEMPLATES))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}
    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
    try {
        $queryBuilder = new Builder($db);      
        $template = $queryBuilder->table('msg_templates')->select('*')->where('id', $id)->firstOrFail();


      
        
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        // header ('location: ' . '../../../pages/errors/404.php');
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
          $msg =   $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";

           

        } else {
            // Handle other PDO exceptions
           $msg =  $_SESSION['danger'] =  "Error: " . $e->getMessage();
       
        }
        
    }


 
