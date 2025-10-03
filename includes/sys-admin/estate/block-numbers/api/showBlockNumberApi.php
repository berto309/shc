<?php 

require_once '../showBlockNumber.php';

// return as json
   header('Content-Type: application/json');

   $data = $estateCode;

   if(count($data) > 0) {

       $response['success'] = true;
       $response['data'] = $data;
   }else {
    
    $response['success'] = false;
    $response['error'] = 'No data found';
    
   }

   echo json_encode($response);

