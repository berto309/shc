<?php
require_once '../../includes/class/Builder.php';

if(cannot(ALL_PAYMENT_DETAILS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;;

try {
    // get payments
    $queryBuilder = new Builder($db);
  

    $sql = "SELECT payments.id, bill_type, payments.billing_id, transaction_id, bank_name, bank_branch, cashier, inv_no, transaction_channel, account_no, payer_name, payer_contact, payments.status as payment_status, estate_owners.phone, client, payment_mode, payment_type, payment_source, paid_by, amount, status, bill_amount, payment_date 
        FROM payments 
        INNER JOIN billings 
        ON payments.billing_id = billings.id 
        INNER JOIN estate_owners 
        ON estate_owners.id = billings.estate_owner_id 
        INNER JOIN estates 
        ON estates.id = billings.estate_id";

    $sql .= " WHERE inv_no = ?";

    $sql .= " ORDER BY payments.id DESC";
  
   
    $billPayments =  $queryBuilder->raw(sql: $sql, bindings: [$id]);


    
} catch (Exception $e) {

    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        notify('danger',  "Duplicate entry. Please enter unique values.");
        header('location:' . $_SERVER['HTTP_REFERER']);
   
    } else {
        // Handle other PDO exceptions
        $msg = "Error: " . $e->getMessage();
        notify('danger',  $msg);
   
        header('location:' . $_SERVER['HTTP_REFERER']);
    }
}

