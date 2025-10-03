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
    $estOwnerId = $data['id'];

    try {

        if ($estOwnerId) {
                
            $billQuery  = new Builder($db);
           
            $bills =  $billQuery->table('estate_owners')->select(columns: [
                "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt"
            ])
            ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
            ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
            ->where('billings.estate_owner_id', $estOwnerId)
            ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
            ->whereNull('billings.type')
            ->get();
    

            
           
           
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