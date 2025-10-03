<?php
require_once '../../includes/class/Builder.php';
require_once '../../includes/function/functions.php';


if(cannot(ESTATE_DASHBOARD)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {
    
    // estates stats
    $estateStatsQuery = new Builder($db);
    $estateOwnerQuery = new Builder($db);

    $estateStats = [
        'expired_estates' => 0,
        'active_estates' => 0,
        'inactive_estates' => 0,
        'pending_estates' => 0,
        'property_owners' => 0
    ];

    $sql = "SELECT 
    COUNT(CASE WHEN e.account_status = 'Expired' THEN e.id END) AS expired_estates,
    COUNT(CASE WHEN e.account_status = 'Active' THEN e.id END) AS active_estates,
    COUNT(CASE WHEN e.account_status = 'Inactive' THEN e.id END) AS inactive_estates,
    COUNT(CASE WHEN e.account_status = 'Pending' THEN e.id END) AS pending_estates,
    COUNT(e.id) AS total_estates,
    COUNT(eo.id) AS estate_owners
    FROM 
    estate_owners eo
    LEFT JOIN 
    estates e ON eo.id = e.estate_owner_id"; 

    $estateStats = $estateStatsQuery->statement(sql: $sql, first: true);

} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     header('location:' . $_SERVER['HTTP_REFERER']);

 } else {
     // Handle other PDO exceptions
     $msg = "Error: " . $e->getMessage();
     dd($msg);
     notify('danger',  $msg);

     header('location:' . $_SERVER['HTTP_REFERER']);
 }
}

