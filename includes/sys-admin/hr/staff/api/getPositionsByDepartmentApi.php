<?php 
require_once('../../../../links/session.php');
require_once('../../../../function/functions.php');
require_once('../../../../class/FormValidator.php');
require_once('../../../../class/Builder.php');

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
    $positions = $queryBuilder->table('positions')->where('department_id', $id)->select('*')->orderBy('name')->get();

    $response['success'] = true;
    $response['data'] = $positions;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    
    json_encode($response['error']);
}

   $data = $response;

   echo json_encode($data);

