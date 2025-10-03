<?php 
require_once './../../../class/Builder.php';
// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {
    $queryBuilder = new Builder($db);      
    $regions = $queryBuilder->table('regions')->select('*')->orderBy('name')->get();

    $response['success'] = true;
    $response['data'] = $regions;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

