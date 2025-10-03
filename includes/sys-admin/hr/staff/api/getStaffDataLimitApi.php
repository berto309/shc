<?php

require_once '../../../../links/session.php';
require_once '../../../../class/Builder.php';
require_once '../../../../function/functions.php';


$perPage = isset($_GET['perPage']) ? (int) $_GET['perPage'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$department = isset($_GET['dept']) ? $_GET['dept'] : '';


// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {

    $db = new Builder($db);

   

      $bindings = [STAFF];

      $sql = "SELECT users.id, CONCAT(users.first_name, ' ' , users.other_names, ' ', users.last_name) as text FROM users WHERE role = ? ORDER BY users.id DESC LIMIT 10";

          
        
        $staffs =  $db->raw(sql: $sql, bindings: $bindings);

        $response['success'] = true;
        $response['data'] = $staffs;

        
} catch (Exception $e) {

  
   
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    
    json_encode($response['error']);

}

 
$data = $response;
    
echo json_encode($data);

