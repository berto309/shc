<?php
require_once '../../../../class/Builder.php';

$id = isset($_GET['id']) ? $_GET['id'] : false;;

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];


try {
    
    $queryBuilder = new Builder($db);
  
    // get block numbers
    $blockNumbers = $queryBuilder->table('plot_block_numbers')
    ->where('id', $id)
    ->select(columns: ['*'])
    ->orderBy('id', 'DESC')
    ->get();

    $response['success'] = true;
    $response['data'] = $blockNumbers;

} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     header('location:' . $_SERVER['HTTP_REFERER']);

 } else {
     // Handle other PDO exceptions
     $msg = "Error: " . $e->getMessage();
     
    $response['success'] = false;
    $response['error'] = $e->getMessage();
 }
}

// return as json
header('Content-Type: application/json');

$data = $response;

echo json_encode($data);