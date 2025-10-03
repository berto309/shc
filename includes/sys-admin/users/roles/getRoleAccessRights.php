<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : false;;

// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => [],
    'message' => '',
    'error' => ''
   ];

  
  

try {

 
    $accessQuery = new Builder($db);
    $access_rights = $accessQuery->table('role_access_rights')
                                ->join('access_rights', 'role_access_rights.access_right_id', '=', 'access_rights.id')
                                ->where('role_id', $id)
                                ->select('access_rights.name')
                                ->get();

    $permissions = array_column($access_rights, 'name');
         
    $response['success'] = true;
    $response['data'] = $permissions;

    } catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}


   
   $data = $response;
    
   echo json_encode($data);

