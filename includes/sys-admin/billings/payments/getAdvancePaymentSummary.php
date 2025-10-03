<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';



    /**
     * We will get all outstanding bills relating to the selected estate account number. Payment will be made in
     * a first in first out fashion. This means that if an estate has two outstanding bills that have not been 
     * paid for, the amount submitted will be checked against the first bill whether the amount can fully be paid that 
     * bill amount. 
     * 
     * If the first bill amount can fully be paid with the amount then the bill amount of the first bill will be deducted from 
     * the submitted amount and proceed to the second/next bill if they submitted amount left is enought to be 
     * used to make full/partial payment of the second/next bill pay.
     * 
     * If the first bill amount cannot fully be paid with the amount then the amount will be deducted from the first bill
     * and the process will end after the first bill payment whether full/partial.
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
 
    $estOwnerId = $data['id'];
    $paymentAmount = $data['amount'];
    $paymentSource = $data['payment_source'];

try {

    if ($estOwnerId) {

        $billQuery  = new Builder($db);
        $error = '';
        $msg = '';
        $amount = $paymentAmount;
        $billBreakdown = [];
        $paymentForBills = [];
        
        $bills = $billQuery->table('estate_owners')->select(columns: [
            "billings.id", 
            "inv_no", 
            "bill_amount", 
            "bill_year", 
            "paid_amount", 
            "penalty", 
            "discount", 
            "bill_generated_date",
            "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as outstanding_amount"
        ])
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->where('billings.estate_owner_id', $estOwnerId)
        ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
        ->whereNull('billings.type')
        ->orderBy('billings.bill_year')
        ->get();
        
        $totalOutstandingAmount = array_reduce($bills, function($carry, $bill){
            return $carry + $bill['outstanding_amount'];
        }, 0);

    } else {
        $totalOutstandingAmount = 0;
    }

    
    //  if(count($bills) == 0) {

    //     $error = 'No outstanding bills for estate accounts';

    // }
    
    // else if($paymentAmount > $totalOutstandingAmount ) {
    //     // validate amount 
               
    //     $error = "Total outstanding bills for estate accounts is GHS " . $totalOutstandingAmount . ". Amount entered can not be greater than total outstanding amount.";
    // }

    /**
     * eg
     * bill 1 = 1000
     * bill 2 = 2000
     * amount = 1500
     */
    while(!empty($bills) && $amount > 0) {
        
        $currentBill = array_shift($bills); // Get the first bill and remove it from the array

    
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
                'amount' => number_format($currentBill['outstanding_amount'],2), // 1000 amount to be paid
                'bill_amount' => number_format($billAmt,2), // outstanding bill amount before payment
                'paid_amount' => number_format($currentBill['paid_amount'],2), // paid amount before payment is made
                'outstanding_amount' => number_format($currentBill['outstanding_amount'],2), // outstanding before payment
                'current_outstand' => 0, //0  // outstanding after payment
                'payment_type' => FULL_PAYMENT,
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
                'amount' => number_format($amount,2), // amount to be paid
                'bill_amount' => number_format($billAmt,2), // bill amount before payment
                'paid_amount' => number_format($currentBill['paid_amount'], 2), // paid amount before payment is made
                'outstanding_amount' => number_format($currentBill['outstanding_amount'],2), // outstanding before payment
                'current_outstand' => number_format($currentBill['outstanding_amount'] - $amount,2), // outstanding after payment
                'payment_type' => PART_PAYMENT,
                'payment_source' => $paymentSource,
                'year' => $currentBill['bill_year'],
                'description' => $msg
            ];

            array_unshift($bills); // Put the partially paid bill back at the start of the array
            $amount = 0;
        }
    }

  

    if(empty($bills && $amount > 0)) {
        $msg =  'Balance after payment: GHS ' . number_format($amount,2);

       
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