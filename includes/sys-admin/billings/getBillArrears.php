<?php
require_once '../../../includes/class/Builder.php';

$id = isset($_GET['id']) ? $_GET['id'] : false;;
$perPage = isset($_GET['perPage']) ? (int) $_GET['perPage'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;


// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {

    $queryBuilder = new Builder($db);

       // get bill arrears history
       $billArrears = $queryBuilder->table('billings')->select(columns: [
        'payment_date',
        'YEAR(billings.bill_generated_date) as bill_year',
        'amount',
        'arrears',
        'status',
        'payment_source',
        'billings.outstanding_amount as out_amt'
    ])
    ->join(table: 'payments', first: 'payments.billing_id', operator: '=', second: 'billings.id')
    ->where('billings.id', $id)
    ->paginate(perPage: $perPage, currentPage: $page);
        
    
    
    $response['success'] = true;
    $response['data'] = $billArrears;
   
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

