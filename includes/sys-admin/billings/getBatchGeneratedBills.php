<?php
require_once '../../includes/class/Builder.php';

if(cannot(BATCH_BILL_GENERATION)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
  
$id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
try {
    $queryBuilder = new Builder($db);   
       
    $batch = $queryBuilder->table('batch_bills')->select('*')->where('id', $id)->firstOrFail();

} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}

// this is for the computation and analysis for the whole billing table
try {
    $db1 = new Builder($db);
  
    // get billings
    $invoices1 = $db1->table('billings')
                    ->join(table: 'estate_owners', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
                    ->orderBy('billings.id', 'DESC')
                    ->where('batch_id', $batch['id'])
                    ->select(columns: ['SUM(bill_amount) as sumBill', 'COUNT(billings.id) as numberBil'])
                    ->first();
    
} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}

// End of the computation and analysis for the billing table


try {
    
    $db = new Builder($db);
  
    // get billings
    $invoices = $db->table('billings')
                    ->join(table: 'estate_owners', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
                     ->join(table: 'estates', first: 'estates.id', operator: '=', second: 'billings.estate_id')
                     ->join(table: 'users', first: 'billings.user_id', operator: '=', second: 'users.id')
                    ->orderBy('billings.id', 'DESC')
                    ->where('batch_id', $batch['id'])
                    ->select(columns: [
                        'client',
                        'client_contact', 
                        'file_no', 
                        'account_no',
                        'users.username as created_by',
                        "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt",
                        'billings.*'                
                    ])
                    ->get();
    
} catch (\PDOException  $e) {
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

