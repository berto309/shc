<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';



    /**
     * We will show a summary of consolidated bills that will be generated. Each consolidated bill can be configured
     * on the front end by year_type, normal or fixed bill to generate individual bills from every consolidated bill
     * with their corresponding bill amounts. Individual bills will be generated from the consolidation bills which
     * payment will be made on. We calculate and return the total accumation amount for each consolidated bill
     * based on year type, billing type. We also generate individual bills to amount to every
     * consolidated bill. The sum of both individual bills and sum of all consolidated bills should
     * be the same. Invoice numbers will be generated during payment. 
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
    $billSummaryUpdates = $data['summary'];
    $selectedBillYear = $data['bill_year'] ?? date('Y');
    $consolidatedBills = [];
    $billsToGenerate = [];

   
    
try {

    if (count($billIds) > 0) {

        $billQuery  = new Builder($db);
        $groundRentQuery = new Builder($db);
        $validateBillsQuery = new Builder($db);
       
        $error = '';
        $msg = '';
        $amount = $paymentAmount;
       
        $paymentForBills = [];

        $placeholders = implode(', ', array_fill(0, count($billIds), '?'));
           
        $sql = "SELECT id, name, code, fee FROM billing_types WHERE id IN ($placeholders)";
        $selectedBills = $billQuery->statement(sql: $sql, bindings: $billIds);

        
        $billNames = array_column($selectedBills, 'name');
        $groundRentExists = in_array(GROUND_RENT, $billNames);
        $groundRentArrearsExists = in_array(GROUND_RENT_ARREARS, $billNames);
        
        

       // validate to check if ground rent/ ground rent arrears have for this estate have  already been 
       // generated for given bill year

        foreach($billSummaryUpdates as $summary) {

              $yearFrom = $summary['year_from'];
              $yearTo = $summary['year_to'];
              $year = $summary['bill_year'];
              $yearType = $summary['year_type'];
              $bType = $summary['bill_type'];

             if ((int) $year > date('Y') || (int) $yearFrom > date('Y')) {
        
                throw new Exception( message: "{$bType} can not be generated for this year");
                
            }

            if(!singleYear($yearType)) {
                 if ((int) $yearFrom >= (int) $yearTo) {
            
                   throw new Exception(message: "{$bType} Bill Year From can not be greater than or equal to Bill Year To");                
                }
             }

            if(isGroundRentBill($bType)) {

                  if(singleYear($yearType)) {

                        $billsExists = $billQuery->table('billings')
                                ->where('estate_id', $estateId)
                                ->where('bill_type_id', $summary['id'])
                                ->where('bill_year', $year)
                                ->exists();
                        if($billsExists) {
                            throw new Exception(message: "$bType has already been generated for given year or bill type!");
                        }

                    } else {

                        
                        $rangeYears = ($yearTo - $yearFrom) + 1;
                        $yearsBetween = [];

                        for ($i=0; $i < $rangeYears ; $i++) { 
                            $yearsBetween[] = $yearFrom + $i;
                        }

                        $billsExists = $billQuery->table('billings')
                                            ->whereIn('bill_year', $yearsBetween)
                                            ->where('estate_id', $estateId)
                                            ->where('bill_type_id', $summary['id'])
                                            ->exists();
                        if($billsExists) {
                            throw new Exception(message: "$bType Bill has already been generated for some of the years between given year ranges or bill type!");
                        }
                    }

                }
            }
        
        // add year_type key
        $billsData = [];
        foreach ($selectedBills as $index => $item) {

            $uniqueId = uniqid();
        
            $item['year_type'] = $billSummaryUpdates[$index]['year_type'];
            $item['bill_type'] = $item['name'];
            $item['code'] = $item['code'];
            $item['estate_id'] = $estateId;
            $item['consolidated_batchid'] = $uniqueId;
            $item['outstanding_amount'] = null;// bill amount
            $item['paid_amount'] = 0;
            $item['estate_owner_id'] = $billSummaryUpdates[$index]['estate_owner_id'];
            $item['client'] = $billSummaryUpdates[$index]['client'];
            $item['client_contact'] = $billSummaryUpdates[$index]['client_contact'];
            $item['year'] = $billSummaryUpdates[$index]['bill_year'];
            $item['year_from'] = $billSummaryUpdates[$index]['year_from'];
            $item['year_to'] = $billSummaryUpdates[$index]['year_to'];
            $item['year_type'] = $billSummaryUpdates[$index]['year_type'];
            $item['billing_type'] = $billSummaryUpdates[$index]['billing_type'];
            $item['bill_amt'] = $billSummaryUpdates[$index]['bill_amt'];
            $billsData[] = $item;
        }


     
        foreach($billsData as $index => $bill) {

            $estate = match(true) {
                $groundRentExists => getEstateBillData($db, $bill['id'], $estateId),
                $groundRentArrearsExists => getEstateBillData($db, $bill['id'], $estateId),
                default => []
            };

         
            $consolidatedBill = getTotalConsolidatedBillAmount(bill: $bill, db: $db, estate: $estate);

            $consolidatedBills[] = [
                'id' => $bill['id'],
                'bill_type' => $bill['name'],
                'code' => $bill['code'],
                'estate_id' => $estateId,
                'consolidated_batchid' => $bill['consolidated_batchid'],
                'outstanding_amount' => $consolidatedBill['bill_amount'], // bill amount
                'paid_amount' => 0,
                'estate_owner_id' => $billSummaryUpdates[$index]['estate_owner_id'],
                'client' => $billSummaryUpdates[$index]['client'],
                'client_contact' => $billSummaryUpdates[$index]['client_contact'],
                'year' => $billSummaryUpdates[$index]['bill_year'],
                'year_from' => $billSummaryUpdates[$index]['year_from'],
                'year_to' => $billSummaryUpdates[$index]['year_to'],
                'year_type' => $billSummaryUpdates[$index]['year_type'],
                'billing_type' => $billSummaryUpdates[$index]['billing_type'],
                'bill_amt' => $billSummaryUpdates[$index]['bill_amt'] ,
                'all_bills' => $consolidatedBill['all_bills'] // individual bills in this consolidated bill
            ];
        }

        // we get all individual bills from all consolidated bills
        $individualBills = $allBills = array_merge(...array_column($consolidatedBills, 'all_bills'));   

        $totalConsolidatedBillsAmount = array_reduce($consolidatedBills, function($carry, $bill){
            return $carry + $bill['outstanding_amount'];
        }, 0);

    } else {
        $totalConsolidatedBillsAmount = 0;
    }

     if(count($consolidatedBills) == 0) {

        $error = 'No bill types selected';

    } 


   
    
     if(!empty($error)) {
        $response['success'] = false;
        $response['error'] = $error;
        $response['data'] = [];
        $response['amount'] = $totalConsolidatedBillsAmount;

     } else {

      
        $_SESSION['consolidated_bills'] = $consolidatedBills;
        $_SESSION['all_bills'] = $individualBills;

        $response['success'] = true;
        $response['message'] = $msg;
        $response['data']['consolidated_bills'] = $consolidatedBills;
        $response['data']['generated_bills'] = $individualBills;
        $response['amount'] = $totalConsolidatedBillsAmount;
     }
       
    
        
        
    } catch (Exception $e) {

    
    $response['success'] = false;
    $response['data']['consolidated_bills'] = [];
    $response['data']['generated_bills'] = [];
    $response['amount'] = 0;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}


   
   $data = $response;
    
   echo json_encode($data);

}

/**
 * Get consoli
 */
function getTotalConsolidatedBillAmount(array $bill, $db , $estate): array {

    // we check if bill is ground rent or ground rent arrears and calculate the corresponding bill amount
    if(isGroundRentBill($bill['name'])) {
       
            $plotSize = $estate['plot_size'];
            $propClassRate = $estate['property_class_rate'];
            $numOfYears = $estate['number_of_years'];
            
            $billTotal = calculateBillAmount($numOfYears, $propClassRate, $plotSize);

    } else {

        $billTotal = $bill['fee'];
    } 



        $allBills = [];
     

     if(singleYear($bill['year_type'])) {


              if(isGroundRentBill($bill['name'])) {

            
                    $plotSize = $estate['plot_size'];
                    $propClassRate = $estate['property_class_rate'];
                    $numOfYears = $estate['number_of_years'];
                    $propClass = $estate['property_class'];
                
                    $billTotal = calculateBillAmount($numOfYears, $propClassRate, $plotSize);
            
                     $allBills[] =  [
                        'estate_owner_id' => $bill['estate_owner_id'],
                        'client' => $bill['client'],
                        'client_contact' => $bill['client_contact'],
                        'estate_id' => $bill['estate_id'],
                        'consolidated_batchid' => $bill['consolidated_batchid'],
                        'bill_type' => $bill['bill_type'],
                        'bill_type_id' => $bill['id'],
                        'inv_no' => null,  // generated during payment,
                        'bill_amount' => $billTotal,
                        'paid_amount' => $bill['paid_amount'],
                        'code' => $bill['code'],
                        'class' => $propClass,
                        'rate_multiplier' => $plotSize > DEFAULT_PLOT_SIZE ?  RATE_MULTIPLIER : 1,
                        'rate' => $propClassRate,
                        'plot_size' => $plotSize,
                        'outstanding_amount' => $billTotal,
                        'bill_year' =>  $bill['year'],
                        'no_of_years' => $numOfYears,
                        'bill_arrears' => 0,
                        'user_id' => null, // filled during payment,
                        'type' => null
                    ];

                   
            
            } else {
                // if bill is not ground rent/ ground rent arrears
                $billTotal = $bill['fee'];
            
                  $allBills[] =  [
                        'estate_owner_id' => $bill['estate_owner_id'],
                        'client' => $bill['client'],
                        'client_contact' => $bill['client_contact'],
                        'estate_id' => $bill['estate_id'],
                        'consolidated_batchid' => $bill['consolidated_batchid'],
                        'bill_type' => $bill['bill_type'],
                        'bill_type_id' => $bill['id'],
                        'inv_no' => null,  // generated during payment,
                        'bill_amount' => $billTotal,
                        'paid_amount' => $bill['paid_amount'],
                        'code' => $bill['code'],
                        'class' => null,
                        'rate_multiplier' => null,
                        'rate' => 0.00,
                        'plot_size' => null,
                        'outstanding_amount' => $billTotal,
                        'bill_year' =>  $bill['year'],
                        'no_of_years' => null,
                        'bill_arrears' => 0,
                        'user_id' => null, // filled during payment,
                        'type' => ONETIME
                    ];

                   

            }

           
            $numOfBills = 1;
            $billsContainer = [
                'bill_amount' => $numOfBills * $billTotal,
                'all_bills' => $allBills
            ];

            return $billsContainer;

        } else {
            // $inv = generateBillCode($estateOwnerInfo['code'], $yearFrom, $newSerial, arrears: true);
            // Number of bills to generate in a loop when Year Range is selected as Bill Year Type
            
            $yearFrom = $bill['year_from'];
            $yearTo = $bill['year_to'];

            $numOfBills = ($yearTo - $yearFrom) + 1;

             if(isGroundRentBill($bill['name'])) { 

                $plotSize = $estate['plot_size'];
                $propClassRate = $estate['property_class_rate'];
                $numOfYears = $estate['number_of_years'];
                $propClass = $estate['property_class'];
            
                
                $billAmt = $bill['bill_amt'];

                for ($i=0; $i < $numOfBills ; $i++) {           
               
                    $billYear = $yearFrom + $i;
                    
                    $billTotal = $bill['billing_type'] === NORMAL_BILL ? calculateBillAmount($numOfYears, $propClassRate, $plotSize) : $billAmt;
        
                     $allBills[] =  [
                        'estate_owner_id' => $bill['estate_owner_id'],
                        'client' => $bill['client'],
                        'client_contact' => $bill['client_contact'],
                        'estate_id' => $bill['estate_id'],
                        'consolidated_batchid' => $bill['consolidated_batchid'],
                        'bill_type' => $bill['bill_type'],
                        'bill_type_id' => $bill['id'],
                        'inv_no' => null,  // generated during payment,
                        'bill_amount' => $billTotal,
                        'paid_amount' => $bill['paid_amount'],
                        'code' => $bill['code'],
                        'class' => $propClass,
                        'rate_multiplier' => $plotSize > DEFAULT_PLOT_SIZE ?  RATE_MULTIPLIER : 1,
                        'rate' => $propClassRate,
                        'plot_size' => $plotSize,
                        'outstanding_amount' => $billTotal,
                        'bill_year' =>  $billYear,
                        'no_of_years' => $numOfYears,
                        'bill_arrears' => 0,
                        'user_id' => null, // filled during payment,
                        'type' => null
                    ];

                  

                }


                $billsContainer = [
                    'bill_amount' => $numOfBills * $billTotal,
                    'all_bills' => $allBills
                ];

                return $billsContainer;
             
             } else {
                 // if bill is not ground rent/ ground rent arrears

                   $billAmt = $bill['bill_amt'];

                  for ($i=0; $i < $numOfBills ; $i++) {           
               
                    $billYear = $yearFrom + $i; // we loop from initial yearFrom

                    $billTotal = $bill['billing_type'] === NORMAL_BILL ? $bill['fee'] : $billAmt;
        
                     $allBills[] =  [
                        'estate_owner_id' => $bill['estate_owner_id'],
                        'client' => $bill['client'],
                        'client_contact' => $bill['client_contact'],
                        'estate_id' => $bill['estate_id'],
                        'consolidated_batchid' => $bill['consolidated_batchid'],
                        'bill_type' => $bill['bill_type'],
                        'bill_type_id' => $bill['id'],
                        'inv_no' => null,  // generated during payment,
                        'bill_amount' => $billTotal,
                        'paid_amount' => $bill['paid_amount'],
                        'code' => $bill['code'],
                        'class' => null,
                        'rate_multiplier' => null,
                        'rate' => 0.00,
                        'plot_size' => null,
                        'outstanding_amount' => $billTotal,
                        'bill_year' =>  $billYear,
                        'no_of_years' => null,
                        'bill_arrears' => 0,
                        'user_id' => null, // filled during payment,
                        'type' => ONETIME
                    ];

                   
                }

             }
        
                $billsContainer = [
                    'bill_amount' => $numOfBills * $billTotal,
                    'all_bills' => $allBills
                ];

                return $billsContainer;
        }

}

function isGroundRentBill(string $name) {
    return ($name === GROUND_RENT) || ($name === GROUND_RENT_ARREARS);
}
function singleYear($yearType) {
    return $yearType === SINGLE_YEAR;
}

function getEstateBillData($db, $billId, $estateID) {

    $estateQuery = new Builder($db);
    $estate = $estateQuery->table('estates')
                ->join('billing_types', 'billing_types.id', '=' , $billId)
                ->join('property_classes', 'property_classes.id', '=' , 'estates.property_class_id')
                ->where('estates.id', $estateID)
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

        return $estate;
}


