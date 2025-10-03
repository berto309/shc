<?php
require_once '../../../class/Builder.php';
require_once '../../../function/functions.php';
session_start();


$clientId = isset($_GET['client_id']) ? $_GET['client_id'] : false;;
$estateId = isset($_GET['estate_id']) ? $_GET['estate_id'] : false;;
$billType = isset($_GET['bill_type']) ? $_GET['bill_type'] : false;;

$_SESSION['client_id'] = $clientId;
$_SESSION['bill_type'] = $billType;
$_SESSION['estate_id'] = $estateId;

try {
    
    $queryBuilder = new Builder($db);
    
    // get bill summary

    $estateOwnerInfo = $queryBuilder->table('estates')
    ->where('estates.id', $estateId)
    ->select(columns: [
    'account_no',
    "(select name from billing_types where id = $billType) as bill_type",
    "(select fee from billing_types where id = $billType) as bill_fee",
    "(select name from estate_codes where id = estate_code_id) as estate_name",
    'CONCAT(first_name, " " , other_names, " ",  last_name) as client',
    'phone',
    'estate_owner_id as owner'
    ])
    ->join(table: 'estate_owners', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
    ->first();

    $data = [
        'client' => $estateOwnerInfo['client'],
        'account_no' =>  $estateOwnerInfo['account_no'],
        'bill_type' => $estateOwnerInfo['bill_type'],
        'bill_fee' => $estateOwnerInfo['bill_fee']
    ];
  
} catch (\PDOException  $e) {
    // return as json
   header('Content-Type: application/json');

 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     $msg = "Duplicate entry. Please enter unique values.";
     
     echo json_decode('Error' . $msg);

 } else {
     // Handle other PDO exceptions
     $msg = "Error: " . $e->getMessage();
    
     echo json_decode('Error' . $msg);
 }
}

