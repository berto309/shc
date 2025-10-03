<?php 
require_once './../../../class/Builder.php';


$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {
    $queryBuilder = new Builder($db);      
    $estatesInfo = $queryBuilder->table('estate_codes')->select('*')->orderBy('name')->get();

    $response['success'] = true;
    $response['data'] = $estatesInfo;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    header('Content-Type: application/json');
    json_encode($response['error']);
}

// return as json
   header('Content-Type: application/json');

   $data = $response;

   echo json_encode($data);

