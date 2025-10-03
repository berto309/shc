<?php 

$searchTerm = $_GET['q'];

try {
    
    
    $db = new Builder($db);
 
    // search estate owners
    $searchEstateCodesResults = $db->table(table: 'estate_codes')
                    ->search(columns: ['name'], term: $searchTerm)
                    ->select(columns: ['id', 'name'])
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


// return as json
   header('Content-Type: application/json');

   $data = $searchEstateCodesResults;

   $estateCodesApi = [];

   foreach ($data as $key => $owner) {
    $estateCodesApi[] = $owner;
   }

   echo json_encode($data);

