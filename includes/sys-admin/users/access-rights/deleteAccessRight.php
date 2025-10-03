<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/FormValidator.php';
require_once '../../../../includes/function/functions.php';

if(cannot(DELETE_ACCESS_RIGHT))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

$id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
    // Proceed with further processing (e.g., saving to database)

    
    try {
        
        $accessQuery = new Builder($db);

        $accessRight = $accessQuery->table('access_rights')->where('id', $id)->firstOrFail();
        
        $queryBuilder = new Builder($db);
        $queryBuilder->table('access_rights')->where('id', $id)->delete();

        
        $AuditQuery = new Builder($db);
        $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Delete Access Right',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => USER_ACCOUNT_MANAGEMENT,
            'status' => 'Success',
            'description' => "$login_session deleted access right: {$accessRight['name']}",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
        ]);
        
        
            echo "<script>alert('Access Right deleted!'); window.location='../../../../pages/settings/access-rights.php'</script>";
        

    } catch (\PDOException  $e) {
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
            notify('danger', "Duplicate entry. Please enter unique values.");
        } else {
            // Handle other PDO exceptions
            $msg = "Error: " . $e->getMessage();
            notify('danger', $msg);
            
        }
    }
    
   



    
} else {
    
     // Validation failed, show errors in HTML form page
     $_SESSION['errors'] = $validator->getErrors();
        
     // redirect back
     header ('location: '.$_SERVER['HTTP_REFERER']);


}





