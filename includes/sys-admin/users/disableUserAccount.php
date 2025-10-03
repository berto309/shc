<?php
require_once('../../../includes/links/session.php');
require_once('../../../includes/links/role-access-constants.php');
require_once('../../../includes/function/functions.php');
require_once('../../../includes/class/FormValidator.php');
require_once('../../../includes/class/Builder.php');


if (cannot(EDIT_USER_ACCOUNT)) {
    // redirect to error 403 page if user does not have access rights/permission
   production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
   return;
 }

$id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

    
  

        
        // Proceed with further processing (e.g., saving to database)
          $userAccountQuery = new Builder($db);
          $foundUserQuery = new Builder($db);
         
         
          try {
             
            $user = $foundUserQuery->table('users')->where('id', $id)->select(["first_name", "other_names", "last_name"])->firstOrFail();
            $userFullName = $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'];

            $userAccountQuery->table('users')->where('id', $id)->update(['status' => INACTIVE]);


            
           // this is for audit records....
           $AuditQuery = new Builder($db);
           $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Disable User Account',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => USER_ACCOUNT_MANAGEMENT,
            'status' => 'Success',
            'description' => "$login_session disabled {$userFullName} account.",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
           ]);

            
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
          
          

        // show session alert
        if(production()) {
            echo "<script>alert('User Account disabled!'); window.location='../../../pages/settings/view-users.php'</script>";
        } else {
            echo "<script>alert('User Account disabled!'); window.location='../../../../pages/settings/view-users.php'</script>";
        }
   
  
  
}









