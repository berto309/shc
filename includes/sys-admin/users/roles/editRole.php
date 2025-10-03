<?php
require_once '../../includes/class/Builder.php';
require_once '../../includes/function/functions.php';

if (cannot(EDIT_USER_ROLE)) {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

$label = isset($_GET['label']) ? $_GET['label'] : false;;
    
            try {
        

               try {
                $roleQuery  = new Builder($db);   
                $role = $roleQuery->table('roles')->where('slug', $label)->firstOrFail();
                
                } catch (Exception $e) {
            
                    // redirect to error 404 page if record is not found.
                    header ('location: ' . '../../../pages/errors/404.php');
                    
                }

                $accessQuery = new Builder($db);
                $access_rights = $accessQuery->table('role_access_rights')
                                            ->join('access_rights', 'role_access_rights.access_right_id', '=' , 'access_rights.id')
                                            ->where('role_id', $role['id'])
                                            ->select(['access_right_id', 'grouped_under'])->get();
              
                $modules = array_column($access_rights, 'grouped_under');
                $selectedModules = array_unique($modules);   
                $permissionIds = array_column($access_rights, 'access_right_id');
        
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    notify('danger', "Duplicate entry. Please enter unique values.");
                } else {
                    // Handle other PDO exceptions
                    $msg =  "Error: " . $e->getMessage();
                   
                }

             

            }
            

   
