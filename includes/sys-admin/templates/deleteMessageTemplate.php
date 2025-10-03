<?php
require_once('./../../links/session.php');
require_once('./../../links/role-access-constants.php');
require_once('./../../function/functions.php');
require_once('./../../class/Builder.php');

if(cannot(DELETE_MESSAGE_TEMPLATES))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}
    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
    try {
        $queryBuilder = new Builder($db);      
        $templateQuery = new Builder($db);

        $foundTemplate = $templateQuery->table('msg_templates')->where('id', $id)->firstOrFail();
        $template = $queryBuilder->table('msg_templates')->where('id', $id)->delete();

        $AuditQuery = new Builder($db);
        $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Delete Message Template',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => USER_ACCOUNT_MANAGEMENT,
            'status' => 'Success',
            'description' => "$login_session deleted message template: {$foundTemplate['template_name']}",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
        ]);


        echo "<script>alert('Message Template Deleted!'); window.location='../../../pages/settings/message-templates.php'</script>";
        
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        // header ('location: ' . '../../../pages/errors/404.php');
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
          $msg =   $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";

           

        } else {
            // Handle other PDO exceptions
           $msg =  $_SESSION['danger'] =  "Error: " . $e->getMessage();
       
        }
        
    }


 
