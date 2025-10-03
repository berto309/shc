<?php
require_once '../../includes/class/Builder.php';



try {

    $userAccountsQuery = new Builder($db);

     // user account stats
     $userAccountStatsQuery = new Builder($db);

   
     $userAccountStats = $userAccountStatsQuery->table('users')->select([
         "COUNT(CASE WHEN status = '" . ACTIVE . "' THEN 1 END) AS active_users",
         "COUNT(CASE WHEN status = '" . INACTIVE .  "' THEN 1 END) AS inactive_users"
         ])
         ->first();

       
     

      $sql = "SELECT users.id, users.first_name, users.other_names, users.last_name, userrole, status, username,  created_at FROM users";
           
     
        

        
        $users =  $userAccountsQuery->statement(sql: $sql);
   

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



