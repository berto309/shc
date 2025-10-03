<?php
require_once '../../includes/class/Builder.php';

if (cannot(VIEW_USERS)) {
    // redirect to error 403 page if user does not have access rights/permission
   production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
   return;
 }

try {

    $userAccountsQuery = new Builder($db);
    $userRoleQuery = new Builder($db);
    $allRolesQuery = new Builder($db);

     // user account stats
     $userAccountStatsQuery = new Builder($db);

   
     $userAccountStats = $userAccountStatsQuery->table('users')->select([
         "COUNT(CASE WHEN status = '" . ACTIVE . "' THEN 1 END) AS active_users",
         "COUNT(CASE WHEN status = '" . INACTIVE .  "' THEN 1 END) AS inactive_users"
         ])
         ->first();

       
     

      $sql = "SELECT users.id, users.first_name, users.other_names, users.last_name, status, userrole, username,  created_at FROM users ORDER BY users.id DESC";
           
     
        
        $allRoles = $allRolesQuery->table('roles')->select(['id', 'name'])->get();
        
        $users =  $userAccountsQuery->statement(sql: $sql);
        $userIds = array_column($users, 'id');

        $roles = $userRoleQuery->table('roles')
        ->join(table: 'role_users', first: 'roles.id', operator: '=', second: 'role_users.role_id')
        ->whereIn('role_users.user_id', $userIds)
        ->select(['roles.id AS role_id','roles.name'])
        ->orderBy('role_users.user_id', 'DESC')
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



