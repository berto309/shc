<?php
require_once '../../includes/class/Builder.php';
require_once '../../includes/function/functions.php';


if(cannot(GENERAL_SETTINGS))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}
    
            try {
        
                $accessQuery  = new Builder($db);
                // Proceed with further processing (e.g., saving to database)
            
               $settings = $accessQuery->table('general_settings')->orderBy('grouped_under')->orderBy('grouped_under')->get();
            
               $uniqueGroups = array_unique(array_column($settings, 'grouped_under'));

               $groupedSettings = array_reduce($settings, function($result, $item){
                    $result[$item['grouped_under']][] = $item;
                    return $result;
               }, []);
             
             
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
            

   
