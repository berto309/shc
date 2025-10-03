<?php
require_once '../../includes/class/Builder.php';

if(cannot(PLOT_BLOCK_NUMBERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {
    
    $queryBuilder = new Builder($db);
  
    // get plot/block numbers
    $plotBlKNumbers = $queryBuilder->table('plot_block_numbers')
    ->join(table: 'estate_codes', first: 'estate_codes.id', operator: '=', second: 'plot_block_numbers.estate_code_id')
    ->select(columns: [
        'plot_block_numbers.id',
        'plot_block_numbers.block_num',
        'plot_block_numbers.plot_num',
        'estate_codes.name as estate_name',
        'plot_block_numbers.estate_code_id'
        ])
    ->orderBy('id', 'DESC')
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

