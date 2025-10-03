<?php 
require_once './../../../../includes/class/Builder.php';

$searchTerm = $_GET['q'];
// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {
    
    $queryBuilder = new Builder($db);      
    $banks = $queryBuilder->table('banks')
    ->search(columns: ['name'], term: $searchTerm)
    ->select(columns: 'name')->take(10)->get();

    $response['success'] = true;
    $response['data'] = $banks;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

