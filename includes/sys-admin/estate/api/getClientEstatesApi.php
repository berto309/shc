<?php 
require_once '../../../class/Builder.php';
require_once '../../../function/functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : false;;
try {
    $db = new Builder($db);      
    $estates = $db->table('estates')
                    ->join('estate_codes', 'estate_codes.id', '=', 'estates.estate_code_id')
                    ->select(['estates.id', 'account_status', 'account_no', 'estate_codes.name as estate_name', 'file_no'])
                    ->where('estate_owner_id', $id)
                    ->where('account_status', ACTIVE)
                    ->get();
    
} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
   echo json_encode($e->getMessage());
    
}


// return as json
   header('Content-Type: application/json');

   $data = $estates;

   $estatesData = [];

   foreach ($data as $key => $est) {
    $estatesData[] = $est;
   }

   echo json_encode($data);

