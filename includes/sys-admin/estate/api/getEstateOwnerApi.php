<?php 
require_once './../../../class/Builder.php';


$id = isset($_GET['id']) ? $_GET['id'] : false;;


try {
    $queryBuilder = new Builder($db);      
    $owner = $queryBuilder->table('estate_owners')->select('*')->where('id', $id)->firstOrFail();
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    // redirect to error 404 page if record is not found.
    echo json_decode($e->getMessage());
    
}

// return as json
   header('Content-Type: application/json');

   $data = $owner;

   echo json_encode($data);

