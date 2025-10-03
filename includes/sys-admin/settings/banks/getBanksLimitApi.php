<?php 
require_once './../../../../includes/class/Builder.php';

// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {
    $queryBuilder = new Builder($db);      
    $banks = $queryBuilder->table('banks')->select('name')->take(10)->get();

    $response['success'] = true;
    $response['data'] = $banks;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

