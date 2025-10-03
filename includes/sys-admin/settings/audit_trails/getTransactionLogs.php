<?php
require_once '../../includes/class/Builder.php';

if(cannot(TRANSACTION_LOGS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {
 
    $bindings = [TRANSACTION_AUDIT];

    $sqlTransactionAudit = "SELECT a.*, u.first_name, u.other_names, u.last_name, u.userrole
                                 FROM audit_trail AS a
                                 JOIN users AS u
                                 ON a.user_id = u.id
                                WHERE a.audit_type= ? ORDER BY a.id DESC";
   
    $transacQuery = new Builder($db);
    $resultTransactionAudit = $transacQuery->statement(sql: $sqlTransactionAudit, bindings: $bindings);
    $count_transactinaudit = count($resultTransactionAudit);

    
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