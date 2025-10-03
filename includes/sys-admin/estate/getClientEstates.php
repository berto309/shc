<?php 
require_once '../../../class/Builder.php';


$id = isset($_GET['id']) ? $_GET['id'] : false;;


try {
    $queryBuilder = new Builder($db);      
    $estates = $queryBuilder->table('estates')
                    ->select(['id', 'account_no', 'estate_name', 'file_no'])
                    ->where('id', $id)
                    ->get();
    
} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}


