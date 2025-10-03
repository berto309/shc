<?php

require_once '../../../includes/class/Builder.php';


  
$id = isset($_GET['id']) ? $_GET['id'] : false;;
$perPage = isset($_GET['perPage']) ? (int) $_GET['perPage'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';



// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

try {

    $db = new Builder($db);

   

      $bindings = [];
    //   SELECT CONCAT(estate_owners.first_name, " " , estate_owners.other_names, " ", estate_owners.last_name) as client, estate_owners.phone as client_contact, file_no, account_no, YEAR(billings.bill_generated_date) as bill_year, users.username as created_by, billings.* FROM billings INNER JOIN estate_owners ON billings.estate_owner_id = estate_owners.id INNER JOIN estates ON estates.id = billings.estate_id INNER JOIN users ON billings.user_id = users.id WHERE batch_id = ? ORDER BY billings.id DESC
      $sql = "SELECT CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client, 
        estate_owners.phone as client_contact, estates.file_no, estates.account_no, 
        users.username as created_by, billings.* FROM estate_owners INNER JOIN billings ON billings.estate_owner_id = estate_owners.id 
        INNER JOIN estates ON billings.estate_id = estates.id INNER JOIN users ON billings.user_id = users.id";


        if(!empty($search)) {
            
            $sql .= " WHERE (estate_owners.first_name LIKE ? OR estate_owners.other_names LIKE ? OR estate_owners.last_name LIKE ?)";
            // Three ? in query means three parameters
            foreach(range(1,3) as $i){
                $bindings[] = '%' . $search . '%';
            }
        }

        if($search != '') {
            $sql .= ' AND  billings.batch_id = ? ';
            $bindings[] = $id;
        } else {
            $sql .= " WHERE  billings.batch_id = ?";
            $bindings[] = $id;
        }

        $sql .= " ORDER BY billings.id DESC";

        $invoices =  $db->raw(sql: $sql, bindings: $bindings, perPage: $perPage, currentPage: $page);

    
   
   
    $response['success'] = true;
    $response['data'] = $invoices;
   
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);



