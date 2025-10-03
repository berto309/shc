<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';

// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => [],
    'message' => '',
    'error' => '',
    'has_estates' => false
   ];

   

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = json_decode(file_get_contents('php://input'), true);
    $estOwnerId = $data['id'];

    try {

        if ($estOwnerId) {
                
            $propertyOwnerQuery = new Builder($db);
            $propOwner = $propertyOwnerQuery->table('estate_owners')->where('id', $estOwnerId)->select(['id', 'owner_wallet'])->firstOrFail();
        
          
            $userWalletBalance = $propOwner['owner_wallet'];
        
        } else {
            $userWalletBalance = 0;
        }

        $estateQuery = new Builder($db);        
        $hasEstates = $estateQuery->table('estates')->where('estate_owner_id', $propOwner['id'])->exists();

        $response['success'] = true;
        $response['data'] = $userWalletBalance;
        $response['has_estates'] = $hasEstates;
        
        
    } catch (Exception $e) {

    
        $response['success'] = false;
        $response['error'] = $e->getMessage();
    
        json_encode($response['error']);
     }


   
        $data = $response;
            
        echo json_encode($data);

   }