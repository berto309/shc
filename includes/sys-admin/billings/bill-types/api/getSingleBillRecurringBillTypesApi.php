<?php 
require_once '../../../../class/Builder.php';
require_once '../../../../function/functions.php';


// return as json
   header('Content-Type: application/json');


$response = [
   'success' => false,
   'data' => [],
   'errors' => []
  ];

try {
   $queryBuilder = new Builder($db);     

   $recurringBillTypes = $queryBuilder->table('billing_types')
   ->select('*')
   ->where('frequency', 'Recurring')
   ->where('name', GROUND_RENT)
   ->get();


   $response['success'] = true;
   $response['data'] = $recurringBillTypes;
   
} catch (Exception $e) {

   
   $response['success'] = false;
   $response['error'] = $e->getMessage();
   
   json_encode($response['error']);
}

echo json_encode($response);