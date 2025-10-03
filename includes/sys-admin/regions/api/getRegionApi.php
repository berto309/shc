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
    $region = $queryBuilder->table('regions')->where('id', $id)->select('*')->firstOrFail();

    $response['success'] = true;
    $response['data'] = $region;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

