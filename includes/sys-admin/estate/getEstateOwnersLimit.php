<?php
require_once './../../../../includes/class/Builder.php';
require_once './../../../function/functions.php';


try {
    
    
    $db = new Builder($db);
 
    // get estate owners
    $estateOwners = $db->table('estate_owners')->orderBy()->take(10)->select(['id', 'CONCAT(first_name, " " , other_names, " ",  last_name) as text'])->get();
   
 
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

