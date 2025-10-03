<?php
require_once '../../includes/class/Builder.php';

if(cannot(DEFAULTERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
  

try {

    $db = new Builder($db);

        
            $invoices =  $db->table('estate_owners')->select(columns: [
                "estates.id as est_id",
                "estates.account_no",
                "estates.file_no",
                "estate_owners.id as owner", 
                "client",
                "client_contact", 
                "estates.account_status", 
                "estate_owners.email", 
                "users.username as created_by", 
                "billings.*",
                "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt"
            ])
            ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
            ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id', type: 'LEFT')
            ->join(table: 'users', first: 'billings.user_id', operator: '=', second: 'users.id')
            ->where(column: 'billings.paid_amount', value: 0)
            ->orderBy('billings.id', 'DESC')
            ->get();
   
    
} catch (Exception $e) {

   if ($e->getCode() == '23000') {
      // Handle unique constraint violation
      notify('danger',  "Duplicate entry. Please enter unique values.");
      header('location:' . $_SERVER['HTTP_REFERER']);
 
  } else {
      // Handle other PDO exceptions
      $msg = "Error: " . $e->getMessage();
      notify('danger',  $msg);
      
      header('location:' . $_SERVER['HTTP_REFERER']);
  }
}




