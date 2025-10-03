<?php 
require_once './../../../class/Builder.php';

$id = $_GET['id'];

// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {
    $queryBuilder = new Builder($db);      
    $estCodes = $queryBuilder->table('estate_codes')
                    ->select('*')
                    ->where('region_id', $id)
                    ->orderBy('name')
                    ->get();

    $response['success'] = true;
    $response['data'] = $estCodes;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

