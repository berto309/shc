<?php
require_once '../../includes/class/Builder.php';


$code = isset($_GET['code']) ? $_GET['code'] : false;;
    
    
try {
    $queryBuilder = new Builder($db);      
    $service = $queryBuilder->table('billing_types')->select(['id', 'name', 'code'])->where('code', $code)->firstOrFail();
    
} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}


