<?php
require_once '../../includes/class/Builder.php';

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];


try {
    
    $queryBuilder = new Builder($db);
  
    // get estates codes
    $estateCodes = $queryBuilder->table('estate_codes')
    ->select(columns: ['*'])
    ->orderBy('name')
    ->get();

    $response['success'] = true;
    $response['data'] = $estateCodes;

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