<?php 
require_once '../../../class/Builder.php';
// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {

    $queryBuilder = new Builder($db);      
    $position = $queryBuilder->table('positions')
                            ->where('name', 'Head Of HR')
                            ->select('*')
                            ->firstOrFail();
    
    $forwardeeBuilders = new Builder($db);
    $forwarders = $forwardeeBuilders
                        ->table('users')
                        ->where('position_id', $position['id'])
                        ->select(['id', "CONCAT(first_name, ' ' , other_names, ' ',  last_name) as name"])
                        ->get();

    $response['success'] = true;
    $response['data'] = $forwarders;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

