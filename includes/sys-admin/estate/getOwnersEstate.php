<?php
require_once '../../includes/class/Builder.php';




try {

    $estBuilder = new Builder($db);

    $estates =  $estBuilder->table('estate_owners')->select(columns: ['estates.id','account_no', 'account_status', 'estate_owners.first_name', 'estate_owners.last_name', 'estate_owners.other_names', 'estate_owners.phone', 'estate_owners.email',  'users.username as created_by', 'estate_codes.name as estate_name', 'estate_address'])
    ->join(table: 'estates', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'estate_codes', first: 'estates.estate_code_id', operator: '=', second: 'estate_codes.id')
    ->join(table: 'users', first: 'estates.user_id', operator: '=', second: 'users.id')
    ->where('estate_owners.id', $id)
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



