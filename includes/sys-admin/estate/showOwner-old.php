<?php
require_once '../../includes/class/Builder.php';


    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
    try {
        $queryBuilder = new Builder($db);      
        $owner = $queryBuilder->table('estate_owners')->select('*')->where('id', $id)->firstOrFail();
 
        $estBuilder = new Builder($db);

        $estates =  $estBuilder->table('estate_owners')->select(columns: ['estates.id','account_no', 'account_status', 'estate_owners.first_name', 'estate_owners.last_name', 'estate_owners.other_names', 'estate_owners.phone', 'estate_owners.email','users.username as created_by', 'estate_codes.name as estate_name', 'estate_address'])
                                ->join(table: 'estates', first: 'estates.estate_owner_id', operator: '=', second: 'estate_owners.id')
                                ->join(table: 'estate_codes', first: 'estates.estate_code_id', operator: '=', second: 'estate_codes.id')
                                ->join(table: 'users', first: 'estates.user_id', operator: '=', second: 'users.id')
                                ->where('estate_owners.id', $id)
                                ->orderBy('estates.id', 'DESC')
                                ->get();
       

        $payHistoryBuilder = new Builder($db);

        $sql = "SELECT payment_histories.id, payment_histories.status, transaction_id, cashier, payment_mode, transaction_channel, payer_name, payer_contact, estate_owners.phone, CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client, payment_type, payment_source, paid_by, amount, payment_date 
            FROM payment_histories 
            INNER JOIN estate_owners 
            ON estate_owners.id = payment_histories.estate_owner_id WHERE payment_histories.status='success' AND payment_histories.estate_owner_id = ?";
    
        $sql .= " ORDER BY payment_histories.id DESC";
        
        $payHistories =  $payHistoryBuilder->raw(sql: $sql, bindings: [$id]);

        $sqlSumPayments="SELECT SUM(amount) AS amt_ph  FROM payment_histories WHERE estate_owner_id = '$id' and status='success'";
        $sqlCountEstate="SELECT * FROM estates WHERE estate_owner_id='$id'";
        $sqlCountBill= "SELECT SUM(bill_amount) AS bill_amt, count(id) AS bill_count FROM billings WHERE estate_owner_id='$id'";

        $result_sumpayment=mysqli_query($conn, $sqlSumPayments);
        $result_CountEstate=mysqli_query($conn, $sqlCountEstate);
        $result_CountBill=mysqli_query($conn, $sqlCountBill);

        $display_sumpayment=mysqli_fetch_assoc($result_sumpayment);
        $numCountEstate=mysqli_num_rows($result_CountEstate);
        $display_CountBill=mysqli_fetch_assoc($result_CountBill);

        $out_std = ($display_CountBill['bill_amt'] - $display_sumpayment['amt_ph']);
        
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        // header ('location: ' . '../../../pages/errors/404.php');
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
          $msg =   $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";

           

        } else {
            // Handle other PDO exceptions
           $msg =  $_SESSION['danger'] =  "Error: " . $e->getMessage();
       
        }
        
    }


 
