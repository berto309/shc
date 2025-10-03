<?php
require_once '../../includes/class/Builder.php';

if(cannot(VIEW_PROPERTY_OWNER)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    

    try {
        
        $queryBuilder = new Builder($db);      
        $owner = $queryBuilder->table('estate_owners')->select('*')->where('id', $id)->firstOrFail();

        $ownerTitles  = OWNER_TITLES;


    } catch (\Exception $e) {
        
        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
    }
    
    try {

        $payHistoryBuilder = new Builder($db);

        $sql = "SELECT payment_histories.id, payment_histories.status, transaction_id, cashier, payment_mode, transaction_channel, payer_name, payer_contact, estate_owners.phone, CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client, payment_type, payment_source, paid_by, amount, payment_date 
            FROM payment_histories 
            INNER JOIN estate_owners 
            ON estate_owners.id = payment_histories.estate_owner_id AND payment_histories.estate_owner_id = ?";
    
        $sql .= " ORDER BY payment_histories.id DESC";
        
        $payHistories =  $payHistoryBuilder->raw(sql: $sql, bindings: [$id]);

      
        $estBuilder = new Builder($db);

        $estates =  $estBuilder->table('estate_owners')->select(columns: ['estates.id','account_no', 'account_status', 'estate_owners.first_name', 'estate_owners.last_name', 'estate_owners.other_names', 'estate_owners.phone', 'estate_owners.email','users.username as created_by', 'estate_codes.name as estate_name', 'estate_address'])
                                ->join(table: 'estates', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
                                ->join(table: 'estate_codes', first: 'estates.estate_code_id', operator: '=', second: 'estate_codes.id')
                                ->join(table: 'users', first: 'estates.user_id', operator: '=', second: 'users.id')
                                ->where('estate_owners.id', $id)
                                ->orderBy('estates.id', 'DESC')
                                ->get();
       

        $invoiceQuery = new Builder($db);

        $invoices = $invoiceQuery->table('estate_owners')->select(columns: [ 
            "billings.bill_amount",
            "billings.paid_amount",
            "billings.penalty",
            "billings.discount",
            "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt"
        ])
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->join(table: 'users', first: 'billings.user_id', operator: '=', second: 'users.id')
        ->where('billings.estate_owner_id', $id)
        ->whereNull('billings.type')
        ->get();


             
        $billAmounts = array_column($invoices, 'bill_amount');
        $penaltyAmounts = array_column($invoices, 'penalty');
        $paidAmounts = array_column($invoices, 'paid_amount');
        $discountAmounts = array_column($invoices, 'discount');
        $outStandingAmounts = array_column($invoices, 'out_amt');
        
       
        $totalBillAmount = array_reduce($billAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalPenaltyAmount = array_reduce($penaltyAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalPaidAmount = array_reduce($paidAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalOutstandingAmount = array_reduce($outStandingAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);

        $totalDiscountAmount = array_reduce($discountAmounts, function($carry, $amount){
            return $carry + $amount;
        }, 0);


        $billQuery  = new Builder($db);

        $estateOwnerOutstandingAmount =  $billQuery->table('estate_owners')
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->where('billings.estate_owner_id', $id)
        ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
        ->whereNull('billings.type')
        ->sum(column: "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount)");
        
        $accountBal = $estateOwnerOutstandingAmount - $owner['owner_wallet'];
        
    } catch (Exception $e) {

        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
          $msg =   $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";

           

        } else {
            // Handle other PDO exceptions
           $msg =  $_SESSION['danger'] =  "Error: " . $e->getMessage();
       
        }
        
    }


 
