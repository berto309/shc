<?php
require_once '../../includes/class/Builder.php';

if(cannot(USER_ACTIVITY_LOGS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {

    $bindings = [USER_AUDIT];

    $sqlUserAudit = "SELECT a.*, u.first_name, u.other_names, u.last_name, u.userrole
                                 FROM audit_trail AS a
                                 JOIN users AS u
                                 ON a.user_id = u.id
                        WHERE a.audit_type=? ORDER BY a.id DESC";
   
   $userAuditQuery = new Builder($db);
   $resultUserAudit = $userAuditQuery->statement(sql: $sqlUserAudit, bindings: $bindings);
   $count_useraudit = count($resultUserAudit);

   
    
    
} catch (Exception $e) {

    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger', "Duplicate entry. Please enter unique values.");
    } else {
        // Handle other PDO exceptions
        $msg =  "Error: " . $e->getMessage();
        notify('danger', $msg);
    }
}