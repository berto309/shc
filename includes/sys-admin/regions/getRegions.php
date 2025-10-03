<?php
require_once('../../includes/class/Builder.php');


if(cannot(REGIONS))  {
      // redirect to error 403 page if user does not have access rights/permission
      production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
      return;
}
try {
    $queryBuilder = new Builder($db);      
    $regions = $queryBuilder->table('regions')->select('*')->orderBy(direction: 'DESC')->get();

    
    
} catch (Exception $e) {

    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
    } else {
        // Handle other PDO exceptions
        $_SESSION['danger'] =  "Error: " . $e->getMessage();
    }
}


