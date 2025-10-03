<?php
require_once '../../includes/class/Builder.php';
require_once '../../includes/function/functions.php';

 
if (cannot(ROLES)) {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

    
    
            try {
        
                $roleQuery  = new Builder($db);
                // Proceed with further processing (e.g., saving to database)
            
               $roles = $roleQuery->table('roles')->orderBy(direction: 'DESC')->get();
                // dd($roles);
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    notify('danger', "Duplicate entry. Please enter unique values.");
                } else {
                    // Handle other PDO exceptions
                    $msg =  "Error: " . $e->getMessage();
                    notify('danger', $msg);
                }

             

            }
            

   
