<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_PAYMENT_HISTORIES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;

try {
    // get payments history breakdown
    $queryTransaction = new Builder($db);

    $sqlTransaction = "SELECT payments.id, bill_type, payments.billing_id, transaction_id, cashier, bank_name, bank_branch, plot_no, file_no, cheque_no, inv_no, transaction_channel, account_no, payer_name, payer_contact, estate_codes.name as estate_name, payments.status as payment_status, estate_owners.phone, CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client, payment_mode, payment_type, payment_source, paid_by, amount, status, bill_amount, payment_date 
        FROM payments 
        INNER JOIN billings 
        ON payments.billing_id = billings.id 
        INNER JOIN estate_owners 
        ON estate_owners.id = billings.estate_owner_id 
        INNER JOIN estates 
        ON estates.id = billings.estate_id
        INNER JOIN estate_codes
        ON estate_codes.id = estates.estate_code_id
        WHERE payments.transaction_id = ?";
   
    $paymentDetails =  $queryTransaction->raw(sql: $sqlTransaction, bindings: [$id]);

    $query = new Builder($db);
    $payHistoryTotal =  $query->table('payment_histories')->where('transaction_id', $id)->firstOrFail();

    $totalBreakdownAmount = array_reduce($paymentDetails, function($carry, $pay){
        return $carry + $pay['amount'];
    }, 0);
   
    $balanceToAddToWallet = $payHistoryTotal['amount'] - $totalBreakdownAmount;
    
} catch (Exception $e) {

    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger',  "Duplicate entry. Please enter unique values.");
        header('location:' . $_SERVER['HTTP_REFERER']);
   
    } else {
        // Handle other PDO exceptions
        $msg = "Error: " . $e->getMessage();
        notify('danger',  $msg);
        dd($msg);   
        header('location:' . $_SERVER['HTTP_REFERER']);
    }
}

