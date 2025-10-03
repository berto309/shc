<?php 
require_once '../../../class/Builder.php';
require_once '../../../function/functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : false;;
try {
    $db = new Builder($db);      
    $estates = $db->table('estates')
                    ->join('billings', 'billings.estate_id', '=', 'estates.id')
                    ->select('DISTINCT estates.id, account_no')
                    ->where('billings.estate_owner_id', $id)
                    ->get();
                    
    
} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
   echo json_encode($e->getMessage());
    
}


// return as json
   header('Content-Type: application/json');

   $data = $estates;

   echo json_encode($data);

