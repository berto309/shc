<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/function/functions.php';



     /**
     * We will get all outstanding bills relating to the consolidatebatch_id. Payment will be made depending 
     * on the amount entered. If the amount entered is greater than the highest outstanding bill, then we sort 
     * the bills in DESCENDING order otherwise we sort the bills in ASCENDING order and proceed to make payment
     * using the payment on account logic. 
     */






// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => [],
    'message' => '',
    'error' => '',
    'amount' => 0
   ];

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = json_decode(file_get_contents('php://input'), true);
 
    $consolidatedId = $data['consolidated'];
    $paymentAmount = $data['amount'];
    $paymentSource = $data['payment_source'];

try {

    if (!is_null($consolidatedId)) {

        $billQuery  = new Builder($db);
        $error = '';
        $msg = '';
        $amount = $paymentAmount;
        $billBreakdown = [];
        $paymentForBills = [];
           
        $sql = "SELECT id, inv_no, bill_amount, bill_year, paid_amount, penalty, discount,bill_generated_date,(bill_amount + penalty - discount - paid_amount) AS outstanding_amount FROM billings WHERE consolidated_batchid = ?  AND (bill_amount + penalty - discount - paid_amount) > 0";
        $bills = $billQuery->statement(sql: $sql, bindings: [$consolidatedId]);


        // amt entered <= out_amount -- sort by bill out_amount ASC
        $sortedBills = sortItems(items: $bills, key: 'outstanding_amount', direction: 'ASC');
            
        
        $totalOutstandingAmount = array_reduce($bills, function($carry, $bill){
            return $carry + $bill['outstanding_amount'];
        }, 0);



    } else {
        $totalOutstandingAmount = 0;
    }

     if(count($bills) == 0) {

        $error = 'No outstanding bills for estate accounts';

    }
    
    else if($paymentAmount > $totalOutstandingAmount ) {
        // validate amount 
               
        $error = "Amount entered must be less than or equal to outstanding amount.";
    }

    /**
     * eg
     * bill 1 = 1000
     * bill 2 = 2000
     * amount = 1500
     */
    while(!empty($sortedBills) && $amount > 0) {
        
        $currentBill = array_shift($sortedBills); // Get the first bill and remove it from the array

    
        if($amount >= $currentBill['outstanding_amount']) {
             // since 1500 > 1000 for bill 1
             // 1500 - 1000
             // outstanding = 0. fully paid bill 1
             // remaining amount 500
            $billAmt = $currentBill['outstanding_amount'];
            $amount -= $currentBill['outstanding_amount'];

             $msg =  'Paid bill for year ' . (new Date($currentBill['bill_generated_date']))->format('Y') . ' with amount ' . $currentBill['outstanding_amount'] . '.' . 
            " Remaining payment: $amount." ;
           
            
            $paymentForBills[] = [
                'id' => $currentBill['inv_no'],
                'amount' => $currentBill['outstanding_amount'], // 1000 amount to be paid
                'bill_amount' => $billAmt, // outstanding bill amount before payment
                'paid_amount' => $currentBill['paid_amount'], // paid amount before payment is made
                'outstanding_amount' => $currentBill['outstanding_amount'], // outstanding before payment
                'current_outstand' => 0, //0  // outstanding after payment
                'payment_source' => $paymentSource,
                'year' => $currentBill['bill_year'],
                'description' => $msg
            ];


           

        } else {
            // since remaining amount = 500 and bill 2 is 2000. partial payment can be made for bill 2
             // 2000 - 500
             // outstanding = 1500. fully paid bill 1
             // remaining amount 0
            
             $billAmt = $currentBill['bill_amount'];
             $currentBill['bill_amount'] -= $amount;


            $msg = 'Partially paid bill from year ' . $currentBill['bill_year'] . '.' 
            . 'Remaining amount for this bill: ' . $currentBill['outstanding_amount'] - $amount . '.' . ' No amount left.' ;
             
             $paymentForBills[] = [
                'id' => $currentBill['inv_no'],
                'amount' => $amount, // amount to be paid
                'bill_amount' => $billAmt, // bill amount before payment
                'paid_amount' => $currentBill['paid_amount'], // paid amount before payment is made
                'outstanding_amount' => $currentBill['outstanding_amount'], // outstanding before payment
                'current_outstand' => $currentBill['outstanding_amount'] - $amount, // outstanding after payment
                'payment_source' => $paymentSource,
                'year' => $currentBill['bill_year'],
                'description' => $msg
            ];

            array_unshift($sortedBills); // Put the partially paid bill back at the start of the array
            $amount = 0;
        }
    }

  

    if(empty($sortedBills && $amount > 0)) {
        $msg =  'Balance after payment: GHS ' . $amount;

       
    }
   

    
     if(!empty($error)) {
        $response['success'] = false;
        $response['error'] = $error;
        $response['data'] = [];
        $response['amount'] = $amount;

     } else {
        $response['success'] = true;
        $response['message'] = $msg;
        $response['data'] = $paymentForBills;
        $response['amount'] = $amount;
     }
       
    
        
        
    } catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}


   
   $data = $response;
    
   echo json_encode($data);

}

