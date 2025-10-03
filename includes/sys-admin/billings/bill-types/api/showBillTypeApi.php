<?php 
require_once '../../../../class/Builder.php';

$id = isset($_GET['id']) ? $_GET['id'] : false;;
    
// return as json
   header('Content-Type: application/json');

  


$response = [
   'success' => false,
   'data' => [],
   'errors' => []
  ];

try {
   $queryBuilder = new Builder($db);     

   $queryBuilder = new Builder($db);      
   $billType = $queryBuilder->table('billing_types')->select('*')->where('id', $id)->firstOrFail();

   $response['success'] = true;
   $response['data'] = $billType;
   
} catch (Exception $e) {

   
   $response['success'] = false;
   $response['error'] = $e->getMessage();
   
   json_encode($response['error']);
}

echo json_encode($response);