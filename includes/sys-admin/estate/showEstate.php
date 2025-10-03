<?php
require_once '../../includes/class/Builder.php';

if(cannot(VIEW_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


    $id = isset($_GET['id']) ? $_GET['id'] : false;;

    
    try {
        $queryBuilder = new Builder($db);      
        $estate = $queryBuilder->table('estates')->select('id')->where('account_no', $id)->firstOrFail();
      
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }


    try {
    
        $queryBuilder = new Builder($db);
       
     
        $estateOwnerInfo = $queryBuilder->table('estates')
        ->where('estates.id', $estate['id'])
        ->select(columns: [
        'estates.id as est_id',
        'estate_code_id',
        'street_number',
        'account_no',
        'file_no',
        'account_status',
        'region_id',
        '(select name from file_types where id = file_type_id) as file_type',
        '(select name from regions where id = region_id) as region',
        '(select name from property_types where id = property_type_id) as property_type',
        '(select name from estate_codes where id = estate_code_id) as estate_name',
        '(select name from property_classes where id = property_class_id) as property_class',
        '(select rate from property_classes where id = property_class_id) as property_class_rate',
        '(select name from contract_types where id = contract_type_id) as contract',
        'file_type_id',
        'property_type_id',
        'property_class_id',
        'contract_type_id',
        'house_no',
        'estate_gh_post',
        'block_no',
        'plot_no',
        'parcel_no',
        'estate_address',
        'plot_size',
        'purchase_date',
        'lease_period',
        'lease_expiry_date',
        'YEAR(DATE_ADD(purchase_date, INTERVAL lease_period YEAR)) - YEAR(NOW()) AS number_of_years',
        'lease_renewal_date',
        'estate_sold',
        'estate_ready',
        'apart_no',
        'compound_no',
        'room_no',
        'unit_no',
        'unit_type',
        'commencement_date',
        'purchase_price',
        'final_payment_date',
        'street_name',
        'keys_collect_date',
        'buss_cert_no',
        'property_use',
        'id_type',
        'id_number',
        'first_name',
        'last_name',
        'phone',
        'other_names',
        'email',
        'ghana_post',
        'country',
        'address',
        'estate_owner_id as owner',
        'owner_wallet',
        'owner_title'
        ])
        ->join(table: 'estate_owners', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->first();
        
       
            // dd($estateOwnerInfo);

        $estatePhotoQuery = new Builder($db);
        
        $photos = $estatePhotoQuery->table('media')->where('model_type', 'properties')
                                                 ->where('model_id', $estateOwnerInfo['est_id'])
                                                 ->where('collection_name', PROPERTY_IMAGES)
                                                 ->orderBy(direction: 'DESC')
                                                 ->get();
                                                 
        $selectedPhoto = $photos[0] ?? null;

        $estateDocs = new Builder($db);
        $paymentQuery = new Builder($db);
        
        $docs = $estateDocs->table('media')->where('model_type', 'properties')
                                                 ->where('model_id', $estateOwnerInfo['est_id'])
                                                 ->where('collection_name', PROPERTY_DOCS)
                                                 ->orderBy(direction: 'DESC')
                                                 ->get();

        $billQuery = new Builder($db);

        $invoices =  $billQuery->table('estate_owners')->select(columns: [
            "estates.id",
            "estates.account_no",
            "estates.file_no",
            "estate_owners.id as owner", 
            "CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client",
            "estate_owners.phone as client_contact", 
            "estates.account_status", 
            "estate_owners.email", 
            "users.username as created_by", 
            "billings.*",
            "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount) as out_amt"
        ])
        ->join(table: 'billings', first: 'billings.estate_owner_id', operator: '=', second: 'estate_owners.id')
        ->join(table: 'estates', first: 'billings.estate_id', operator: '=', second: 'estates.id')
        ->join(table: 'users', first: 'billings.user_id', operator: '=', second: 'users.id')
        ->where('billings.estate_id', $estateOwnerInfo['est_id'])
        ->orderBy('billings.bill_year', 'DESC')
        ->get();

         $paymentsQuery = new Builder($db);

        $paymentRs = $paymentsQuery->table('payments')
                                ->join(table: 'billings', first: 'billings.id', operator: '=', second: 'payments.billing_id')
                                ->where('billings.estate_id', $estateOwnerInfo['est_id'])
                                ->select(columns:["payments.id", "payment_mode", "transaction_id", "payment_date"])->orderBy('payments.id', 'DESC')->get();

        
        $owner_id = $estateOwnerInfo['owner'];
        

        $propertyOwnerQuery = new Builder($db);
        $owner = $propertyOwnerQuery->table('estate_owners')->where('id', $owner_id)->firstOrFail();

        // $sumBillAmt = "SELECT SUM(bill_amount) AS billamt FROM billings WHERE estate_owner_id='$owner_id'";
        // $sumPaidAmt = "SELECT SUM(amount) AS apaid FROM payments WHERE estate_owner_id='$owner_id'";
        // $sqlpayslips = "SELECT * FROM payments WHERE estate_owner_id='$owner_id'";

        // $resultsBillAmt =  mysqli_query($conn, $sumBillAmt);
        // $resultsPaidAmt =  mysqli_query($conn, $sumPaidAmt);

        // $detailsBillAmt = mysqli_fetch_assoc($resultsBillAmt);
        // $detailsPaidAmt = mysqli_fetch_assoc($resultsPaidAmt);
        // $accountBal = $detailsBillAmt['billamt'] - $detailsPaidAmt['apaid'] - $owner['owner_wallet'];
    
        
        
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
        ->where('billings.estate_owner_id', $owner_id)
        ->where('(bill_amount - paid_amount + penalty - discount)', '>', 0)
        ->whereNull('billings.type')
        ->sum(column: "(billings.bill_amount + billings.penalty - billings.discount - billings.paid_amount)");
       
        $accountBal = $estateOwnerOutstandingAmount - $owner['owner_wallet'];
    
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
 
