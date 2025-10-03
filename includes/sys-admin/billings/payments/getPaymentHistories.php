<?php
require_once '../../includes/class/Builder.php';


if(cannot(ALL_PAYMENT_HISTORIES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {
    // get payments hisotries
    $queryBuilder = new Builder($db);


    $sql = "SELECT payment_histories.id, payment_histories.status, transaction_id, cashier, bank_name, bank_branch, payment_mode, transaction_channel, payer_name, payer_contact, estate_owners.phone, CONCAT(estate_owners.owner_title, ' ', estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client, payment_type, payment_source, paid_by, amount, payment_date 
        FROM payment_histories 
        INNER JOIN estate_owners 
        ON estate_owners.id = payment_histories.estate_owner_id";

    
    $sql .= " ORDER BY payment_histories.id DESC";
   
    $payHistories =  $queryBuilder->raw(sql: $sql);
   
    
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

