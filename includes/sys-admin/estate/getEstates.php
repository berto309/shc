<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_ESTATE_PROPERTIES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {

    $queryBuilder = new Builder($db);

    $estates =  $queryBuilder->table('estate_owners')->select(columns: [
        "estates.id",
        "account_no", 
        "estate_owners.id as owner", 
        "estate_owners.owner_title", 
        "estate_owners.first_name", 
        "estate_owners.last_name", 
        "estate_owners.other_names", 
        "estate_owners.phone", 
        "estates.account_status", 
        "estate_owners.email", 
        "users.username as created_by", 
        "estate_codes.name as estate_name", 
        "estate_address",
        "estates.created_at",
        "(select file_name from media where model_id = estates.id and collection_name = 'property-imgs' and model_type = 'properties' limit 1) as media"
    ])
    ->join(table: 'estates', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estate_codes', first: 'estates.estate_code_id', operator: '=', second: 'estate_codes.id')
    ->join(table: 'users', first: 'estates.user_id', operator: '=', second: 'users.id')
    ->orderBy('estates.id', 'DESC')
    ->get();
     

    $estCountQuery = new Builder($db);
    $estateCount = $estCountQuery->table('estates')
        ->select("
        COUNT(CASE WHEN account_status = 'Active' THEN 1 END) AS active_count, 
        COUNT(CASE WHEN account_status != 'Active' THEN 1 END) AS inactive_count
        ")
        ->first();
   
  
    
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




