<?php
require_once '../../includes/class/Builder.php';

if (cannot(EDIT_USER_ACCOUNT)) {
    // redirect to error 403 page if user does not have access rights/permission
   production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
   return;
 }
 
    $id = isset($_GET['id']) ? $_GET['id'] : false;;

  try {  
    
    try {
        $queryBuilder = new Builder($db); 
        $roleQuery = new Builder($db);
        $userPermissionsQuery = new Builder($db);
        $auditQuery = new Builder($db);
        $accessQuery = new Builder($db);
        $roleAccessRights = [];
        

        $user = $queryBuilder->table('users')->where('id', $id)
        ->select([
            'id', 
            'first_name', 
            'other_names', 
            'last_name',
            'phone',
            'email',    
            'country_code',
            'username',
            'userrole',
            'department_id', 
            'status', 
            'created_at'
            ])
            ->firstOrFail();

    
     
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }


    $userRole = $roleQuery->table('roles')
    ->join(table: 'role_users', first: 'roles.id', operator: '=', second: 'role_users.role_id')
    ->where('role_users.user_id', $user['id'])
    ->select(['roles.id', 'roles.name'])
    ->first();

     
        
     if($userRole['name'] !== SYSTEM_ADMIN) {
           $roleAccessRights = $accessQuery->table('role_access_rights')
                                    ->join('access_rights', 'role_access_rights.access_right_id', '=' , 'access_rights.id')
                                    ->where('role_id', $userRole['id'])
                                    ->select(['name', 'grouped_under'])->get();
     
     }

   
    

   $userPermissions =  $userPermissionsQuery->table('user_access_rights')
                            ->join('access_rights', 'access_rights.id', '=', 'user_access_rights.access_right_id')
                            ->where('user_id', $id)
                            ->select(['name', 'user_access_rights.access_right_id','grouped_under'])
                            ->get();

    $sqlAudit = "SELECT a.*, u.first_name, u.other_names, u.last_name, u.userrole
    FROM users AS u
    JOIN audit_trail AS a
    ON a.user_id = u.id
    WHERE a.user_id= ? ORDER BY a.id DESC";

    $audits = $auditQuery->statement(sql: $sqlAudit, bindings: [$id]);

   if($user['department_id']) {

    $departQuery = new Builder($db);
    $userDepartment = $departQuery->table('departments')->where('id', $user['department_id'])->select('name')->first();
   } else {
    $userDepartment = '';
   }

                       
   $permissionIds = array_column($userPermissions, 'access_right_id');
  

} catch (\PDOException  $e) {
    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        echo "Duplicate entry. Please enter unique values.";
    } else {
        // Handle other PDO exceptions
        dd($e->getMessage());
        echo "Error: " . $e->getMessage();
    }
   }
   
   

   


 
