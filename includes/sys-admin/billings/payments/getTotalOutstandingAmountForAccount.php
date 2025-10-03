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
    'error' => ''
   ];

   

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = json_decode(file_get_contents('php://input'), true);
    $estIds = $data['ids'];

    try {

        if (count($estIds) > 0) {
                
            $billQuery  = new Builder($db);
            $placeholders = implode(', ', array_fill(0, count($estIds), '?'));
           
            $sql = "SELECT (bill_amount + penalty - discount - paid_amount) AS out_amt FROM billings WHERE estate_id IN ($placeholders) AND (bill_amount + penalty - discount - paid_amount) > 0 AND billings.type IS NULL";
            $bills = $billQuery->statement(sql: $sql, bindings: $estIds);
            

            $paymentForBills = [];
            
           
           
            $totalOutstandingAmount = array_reduce($bills, function($carry, $bill){
                return $carry + $bill['out_amt'];
            }, 0);
            
        } else {
            $totalOutstandingAmount = 0;
        }

        $response['success'] = true;
        $response['data'] = $totalOutstandingAmount;
        
        
    } catch (Exception $e) {

    
        $response['success'] = false;
        $response['error'] = $e->getMessage();
    
        json_encode($response['error']);
     }


   
        $data = $response;
            
        echo json_encode($data);

   }