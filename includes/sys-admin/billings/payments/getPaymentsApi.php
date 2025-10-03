<?php
require_once '../../../../includes/class/Builder.php';

$perPage = isset($_GET['perPage']) ? (int) $_GET['perPage'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$billType = isset($_GET['bill_type']) ? $_GET['bill_type'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';


// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {
    // get payments
    $queryBuilder = new Builder($db);

    $bindings = [];

    $sql = "SELECT payments.id, bill_type, payments.billing_id, transaction_id, cashier, inv_no, transaction_channel, account_no, payer_name, payer_contact, payments.status as payment_status, CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client, payment_mode, payment_type, payment_source, paid_by, amount, status, bill_amount, payment_date FROM payments INNER JOIN billings ON payments.billing_id = billings.id INNER JOIN estate_owners ON estate_owners.id = billings.estate_owner_id INNER JOIN estates ON estates.id = billings.estate_id";

    
    if(!empty($search)) {
            
        $sql .= " WHERE (estate_owners.first_name LIKE ? OR estate_owners.other_names LIKE ? OR estate_owners.last_name LIKE ? OR payer LIKE ? OR payments.billing_id LIKE ? OR cashier LIKE ?)";
        // six ? in query means three parameters
        foreach(range(1,6) as $i){
            $bindings[] = '%' . $search . '%';
        }
    }

    if($billType !== '') {
        $sql .= '   WHERE billings.bill_type = ?';
        $bindings[] = $billType;
    }
    
    if($status !== '') {
        $sql .= ' AND payments.status = ?';
        $bindings[] = $status;
    }

    
    $sql .= " ORDER BY payments.id DESC";
   
    $billPayments =  $queryBuilder->raw(sql: $sql, bindings: $bindings, perPage: $perPage, currentPage: $page);
    
    
    $response['success'] = true;
    $response['data'] = $billPayments;
   
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

