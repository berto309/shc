<?php
require_once '../../includes/class/Builder.php';


if(cannot(ALL_ESTATE_PROPERTIES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$estateName = isset($_GET['estate']) ? $_GET['estate'] : false;;

   
try {
    $estateQuery = new Builder($db);      
    $estateCode = $estateQuery->table('estate_codes')->select('id')->where('name', $estateName)->firstOrFail();
  
} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}

try {

    $queryBuilder = new Builder($db);

    $estates =  $queryBuilder->table('estate_owners')->select(columns: [
        "estates.id",
        "account_no", 
        "estate_owners.id as owner", 
        "estate_owners.first_name", 
        "estate_owners.last_name", 
        "estate_owners.other_names", 
        "estate_owners.phone", 
        "estates.lease_expiry_date", 
        "estate_owners.email"
    ])
    ->join(table: 'estates', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estate_codes', first: 'estates.estate_code_id', operator: '=', second: 'estate_codes.id')
    ->join(table: 'users', first: 'estates.user_id', operator: '=', second: 'users.id')
    ->where(column: 'estates.account_status', value: EXPIRED)
    ->where(column: 'estate_code_id', value: $estateCode['id'])
    ->orderBy('estates.id', 'DESC')
    ->get();
     
   
    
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




