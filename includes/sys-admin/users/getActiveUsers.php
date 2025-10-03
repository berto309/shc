<?php
require_once '../../includes/class/Builder.php';

if (cannot(VIEW_USERS)) {
   // redirect to error 403 page if user does not have access rights/permission
  production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
  return;
}

try {

    $userAccountsQuery = new Builder($db);

    
     

     
        

        
        $users =  $userAccountsQuery->table('users')->where('status', ACTIVE)
                                                    ->select([
                                                        'users.id', 
                                                        'users.first_name', 
                                                        'users.other_names', 
                                                        'users.last_name', 
                                                        'userrole', 
                                                        'status', 
                                                        'username',  
                                                        'created_at'
                                                    ])
                                                    ->get();
   

} catch (Exception $e) {

    
    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger', "Duplicate entry. Please enter unique values.");
    } else {
        // Handle other PDO exceptions
        $msg =  "Error: " . $e->getMessage();
        dd($msg);
        notify('danger', $msg);
    }

}



