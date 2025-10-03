<?php
require_once './../../../../includes/class/Builder.php';
require_once './../../../function/functions.php';

$searchTerm = $_GET['q'];

try {
    
    
    $db = new Builder($db);
 
    // search estate owners
    $estateOwners = $db->table(table: 'estate_owners')
                    ->search(columns: ['first_name', 'other_names', 'last_name'], term: $searchTerm)
                    ->select(columns: ['id', 'CONCAT(first_name, " " , other_names, " ",  last_name) as text'])
                    ->take(20)
                    ->get();

 
} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     header('location: ' . $_SERVER['HTTP_REFERER']);
 } else {
    dd($e->getMessage());
     // Handle other PDO exceptions
     $msg =  $e->getMessage();

     notify('danger',  "Error: " . $msg);
     header('location: ' . $_SERVER['HTTP_REFERER']);
 }
}

