<?php
require_once '../../includes/class/Builder.php';


if(cannot(ALL_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


    $acc_no = isset($_GET['id']) ? $_GET['id'] : false;;
    
    $billtype = "Ground Rent";

    $yearFrom = $_GET['from'] ?? null;
    $yearTo = $_GET['to'] ?? null;

    $estPropQuery = new Builder($db);

    try {
        $estProp = $estPropQuery->table('estates')->where('account_no', $acc_no)->select(['id', 'estate_owner_id'])->firstOrFail();
        
        $estateId = $estProp['id'];
        $clientId = $estProp['estate_owner_id'];

    } catch (\Exception) {
        echo "<script>alert('Client or estate not selected!'); window.location='/pages/estates/view-estate.php?id=$acc_no'</script>";
        return;
    }

    

    if(isset($yearTo)) {
        if($yearFrom > $yearTo) {
          
            echo "<script>alert('Bill Year From cannot be greater than Bill Year To'); window.location='/pages/estates/view-estate.php?id=$acc_no'</script>";
            return;
        }
    }

    try {

        $billQuery = new Builder($db);
        $totalArrearsOnBillQuery = new Builder($db);

        $invoiceQuery =  $billQuery->table('estate_owners')->select(columns: [
            "estates.id",
            "estate_owners.id as owner", 
            "CONCAT(estate_owners.owner_title, ' ', estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client",
            'client_contact',
            'estate_owners.country_code',
            'estate_owners.phone',
            "email",
            "estates.account_status", 
            "estate_owners.owner_wallet",
            "estates.account_no",
            "estates.estate_address",
            "estates.lease_expiry_date",
            "billings.bill_amount",
            "billings.penalty",
            "billings.discount",
            "billings.class",
            "billings.paid_amount",
            "billings.credit_balance",
            "billings.credit_bal_paymethod",
            "billings.bill_generated_date",
            "billings.inv_no",
            "billings.bill_year",
            "billings.bill_type",
            "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt"
        ])
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->where('billings.estate_id', $estateId)
        ->whereNull('billings.type');

        if(isset($yearTo)){
          $invoiceQuery->where('bill_year', '>=', $yearFrom)
                      ->where('bill_year', '<=', $yearTo);

        } else {
            $invoiceQuery->where('bill_year', '>=', $yearFrom);
        }
        
        $invoices = $invoiceQuery->orderBy('billings.bill_year', 'DESC')->get();
       
        $estProp = $invoices[0] ?? [];

        $isBillMultiple = count($invoices) > 1 ?  true : false;
        
        
        $outStandingBalanceQuery  = new Builder($db);
        
        if(count($invoices) > 0) {

            // if "from" and "to" have values in query parameter we use the "to" to check for total arrears
            // otherwise we use the first invoice bill year (since invoices are ordered DESC) to check for total arrears
            $firstInvoice = $estProp;
            $selectedYear = isset($yearTo) ? $yearTo : $firstInvoice['bill_year'];
            $totalArrearsBindings = [$estateId, $selectedYear];
            $totalArrearsSql = "SELECT IFNULL(SUM(bill_amount - paid_amount + penalty - discount),0) AS arrears FROM billings WHERE (bill_amount - paid_amount + penalty - discount) > 0 AND estate_id = ? AND bill_year < ? AND billings.type IS NULL";
            $totalBillRangeArrears = $totalArrearsOnBillQuery->statement(sql: $totalArrearsSql, bindings: $totalArrearsBindings, first: true);
           

            // Outstanding Account Balance
            $estateOwnerOutstandingAmount =  $outStandingBalanceQuery->table('estate_owners')
                ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
                ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
                ->where('billings.estate_owner_id', $estProp['owner'])
                ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
                ->whereNull('billings.type')
                ->sum(column: "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount)");

            $accountBal = $estateOwnerOutstandingAmount - $estProp['owner_wallet'];

       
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

            $cashCredits = array_filter($invoices, function($item){
                return $item['credit_bal_paymethod'] === CASH;
            });

            $totalCashCredits = array_reduce($cashCredits, function($carry, $item){
                return $carry + $item['credit_balance'];
            }, 0);
            
            $totalArrears = $totalBillRangeArrears['arrears'];

            $totalAmountToBePaid = $totalArrears + $totalOutstandingAmount;
        
        
    }

      
    
    }  catch (\PDOException  $e) {
     if ($e->getCode() == '23000') {
         // Handle unique constraint violation
         $msg =  "Duplicate entry. Please enter unique values.";
         notify('danger', $msg);
     } else {

         // Handle other PDO exceptions
         $msg =  "Error: " . $e->getMessage();
        dd($msg);
         notify('danger', $msg);

     }
    }