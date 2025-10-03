<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;;



try {
    
    $q = new Builder($db);
  
    // get payments receipt
    try {
        
          
    $receipt = $q->table('payments')
    ->join(table: 'estate_owners', first: 'payments.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->join(table: 'billings', first: 'payments.billing_id', operator: '=', second: 'billings.id')
    ->join(table: 'estates', first: 'estates.id', operator: '=', second: 'billings.estate_id', type: 'LEFT')
        ->select(
            columns: [
            "payments.id",
            "payments.status",
            "payment_date",
            "payment_source",
            "payer_name",
            "payer_contact",
            "cheque_no",
            "cashier",
            "payment_mode",
            "amount",
            "payment_type",
            "bank_name",
            "bank_branch",
            "estates.account_no",
            "client", 
            "estate_owners.id as owner_id",
            "estates.plot_no",
            "estates.file_no",
            "billings.inv_no",
            "billings.bill_type",
            "(SELECT (name) from estate_codes WHERE id = estates.estate_code_id) AS estate_name"
            ]
        )
        ->where('payments.id', $id)
        ->firstOrFail();
    
    } catch (\Exception $e) {
        header('location: ' . '../../pages/errors/404.php');
    }

} catch (\PDOException  $e) {
    notify('danger', $e->getMessage());
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
    
 } else {
     // Handle other PDO exceptions
     $msg = "Error: " . $e->getMessage();
     notify('danger',  $msg);

     
 }
}

