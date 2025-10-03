<?php
require_once '../../includes/class/Builder.php';

if(cannot(SYSTEM_LEVEL_LOGS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {

    $bindings = [SYSTEM_AUDIT];
 
    $sql = "SELECT a.*, u.first_name, u.other_names, u.last_name, u.userrole
                                 FROM audit_trail AS a
                                 JOIN users AS u
                                 ON a.user_id = u.id
                            WHERE a.audit_type=? ORDER BY a.id DESC";

                        

    $systemAuditQuery = new Builder($db);
    $resultSystemAudit = $systemAuditQuery->statement(sql: $sql, bindings: $bindings);
   
    $count_systemaudit = count($resultSystemAudit);
   
    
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