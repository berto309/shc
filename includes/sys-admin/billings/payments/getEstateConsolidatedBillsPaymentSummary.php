<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';



    /**
     * We will show a summary of bills that will be created when payment is made on consolidated bills. The amount 
     * entered will be used for the payment breakdown of bills using the payment on accounts logic below.
     * 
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
    'error' => ''
   ];

   if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $data = json_decode(file_get_contents('php://input'), true);
 
    $billIds = $data['billIds'];
    $paymentAmount = $data['amount'];
    $estateId = $data['estate_id'];
    $paymentSource = $data['payment_source'];
    $billSummaryUpdates = $data['summary'];
    $selectedBillYear = $data['bill_year'] ?? date('Y');
    $genBills = $data['genBills'];
    $bills = $_SESSION['consolidated_bills'] ?? [];

   

try {

    if (count($bills) > 0) {

        $billQuery  = new Builder($db);
       
        $error = '';
        $msg = '';
        $amount = $paymentAmount;
       
        $paymentForBills = [];

        



        $totalOutstandingAmount = array_reduce($bills, function($carry, $bill){
            return $carry + $bill['outstanding_amount'];
        }, 0);

    } else {
        $totalOutstandingAmount = 0;
    }

     if(count($bills) == 0) {

        $error = 'No outstanding bills for estate accounts';

    } else if($paymentAmount > $totalOutstandingAmount ) {
        // validate amount 
               
        $error = "Total outstanding bills for estate account is GHS " . $totalOutstandingAmount . ". Amount entered can not be greater than total outstanding amount.";
    }
    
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

             $selectedYear = $currentBill['year_type'] === SINGLE_YEAR ? "{$currentBill['year']}" : "{$currentBill['year_from']} - {$currentBill['year_to']}";

             $msg =  "Full payment on  {$currentBill['bill_type']} ($selectedYear) " . ' with amount GHS' . number_format($currentBill['outstanding_amount'],2) . '.'  ;
           
            
            $paymentForBills[] = [
                'bill_type' => $currentBill['bill_type'],
                'amount' => $currentBill['outstanding_amount'], // 1000 amount to be paid
                'bill_amount' => $billAmt, // outstanding bill amount before payment
                'paid_amount' => $currentBill['paid_amount'], // paid amount before payment is made
                'outstanding_amount' => $currentBill['outstanding_amount'], // outstanding before payment
                'current_outstand' => 0, //0  // outstanding after payment
                'payment_source' => $paymentSource,
                'year' => $currentBill['year'],
                'year_type' => $currentBill['year_type'],
                'year_from' => $currentBill['year_from'],
                'year_to' => $currentBill['year_to'],
                'payment_type' => FULL_PAYMENT,
                'description' => $msg
            ];


           

        } else {
            // since remaining amount = 500 and bill 2 is 2000. partial payment can be made for bill 2
             // 2000 - 500
             // outstanding = 1500. fully paid bill 1
             // remaining amount 0
            
             $billAmt = $currentBill['outstanding_amount'];
             $currentBill['outstanding_amount'] -= $amount;


            $selectedYear = $currentBill['year_type'] === SINGLE_YEAR ? "{$currentBill['year']}" : "{$currentBil['year_from']} - {$currentBill['year_to']}";

            $msg = "Partial payment of GHS " . number_format($amount,2) . " on {$currentBill['bill_type']} ($selectedYear)." . 'Remaining amount for this bill: GHS ' . number_format($currentBill['outstanding_amount'],2). '.' ;
             
             $paymentForBills[] = [
                'bill_type' => $currentBill['bill_type'],
                'amount' => $amount, // amount to be paid
                'bill_amount' => $billAmt, // bill amount before payment
                'paid_amount' => $currentBill['paid_amount'], // paid amount before payment is made
                'outstanding_amount' => $billAmt, // outstanding before payment
                'current_outstand' => $currentBill['outstanding_amount'], // outstanding after payment
                'payment_source' => $paymentSource,
                'year' => $currentBill['year'],
                'year_type' => $currentBill['year_type'],
                'year_from' => $currentBill['year_from'],
                'year_to' => $currentBill['year_to'],
                'payment_type' => PART_PAYMENT,
                'description' => $msg
            ];

            array_unshift($bills); // Put the partially paid bill back at the start of the array
            $amount = 0;
        }
    }

  

    if(empty($bills && $amount > 0)) {
        $msg =  'Balance after payment: GHS ' . $amount;

       
    }
   
     if(!empty($error)) {
        $response['success'] = false;
        $response['error'] = $error;
        $response['data'] = [];
        $response['amount'] = $amount;

     } else {
  
        $_SESSION['consolidated_payment_summary'] = $paymentForBills;
        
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


function computeBillAmount(array $bill,  int $estateId, $db, $selectedBillYear) {
        
    if($bill['name'] === GROUND_RENT || $bill['name'] === GROUND_RENT_ARREARS) {
       
        $estateQuery = new Builder($db);
        $estate = $estateQuery->table('estates')
                            ->join('billing_types', 'billing_types.id', '=' , $bill['id'])
                            ->join('property_classes', 'property_classes.id', '=' , 'estates.property_class_id')
                            ->where('estates.id', $estateId)
                            ->select([
                                'estates.id',
                                'account_no',
                                'billing_types.name as bill_type',
                                'billing_types.id  as bill_type_id',
                                'billing_types.code as code',
                                'property_classes.name as property_class',
                                "property_classes.rate as property_class_rate",
                                'plot_size',
                                'YEAR(DATE_ADD(purchase_date, INTERVAL lease_period YEAR)) - YEAR(NOW()) AS number_of_years'
                            ])
                            ->firstOrFail();

        $plotSize = $estate['plot_size'];
        $propClassRate = $estate['property_class_rate'];
        $numOfYears = $estate['number_of_years'];
        $year = $selectedBillYear;
                         
      return [
        'bill_type' => $bill['name'],
        'bill_year' => $year,
        'outstanding_amount' => calculateBillAmount($numOfYears, $propClassRate, $plotSize),
        'paid_amount' => 0,
      ];

    } else {

         $year = $selectedBillYear;

        return [
            'bill_type' => $bill['name'],
            'bill_year' => $year,
            'outstanding_amount' => $bill['fee'],
            'paid_amount' => 0
        ];
    }
}


function singleYear($yearType) {
    return $yearType === SINGLE_YEAR;
}

function updateBill($data, $bill, $id) {

}