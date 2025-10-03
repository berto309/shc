<?php
require_once '../../includes/class/Builder.php';

if(cannot(BATCH_BILL_GENERATION)) {
    
  // redirect to error 403 page if user does not have access rights/permission
  production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
  return;
}

try {

    $db = new Builder($db);

        
            $billBatches =  $db->table('batch_bills')
            ->join(table: 'users', first: 'users.id', operator: '=', second: 'batch_bills.generated_by')
            ->orderBy('batch_bills.id', 'DESC')
            ->select(columns: [
                  'batch_bills.id',
                  'bill_type',
                  'batch_bills.est_name',
                  'batch_year',
                  "CONCAT(first_name, ' ', last_name) as user",
                  'batch_bills.created_at',
                  "(select COUNT(*) from billings WHERE billings.batch_id = batch_bills.id) as bills_count"
            ])
            ->get();
    
   
} catch (Exception $e) {

   if ($e->getCode() == '23000') {
      // Handle unique constraint violation
      notify('danger',  "Duplicate entry. Please enter unique values.");
    //   header('location:' . $_SERVER['HTTP_REFERER']);
 
  } else {
      // Handle other PDO exceptions
      $msg = "Error: " . $e->getMessage();
      dd($msg);
      notify('danger',  $msg);
      
      header('location:' . $_SERVER['HTTP_REFERER']);
  }
}




