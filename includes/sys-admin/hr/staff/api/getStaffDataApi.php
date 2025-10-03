<?php

require_once '../../../../links/session.php';
require_once '../../../../class/Builder.php';
require_once '../../../../function/functions.php';


$perPage = isset($_GET['perPage']) ? (int) $_GET['perPage'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$department = isset($_GET['dept']) ? $_GET['dept'] : '';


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

      $sql = "SELECT users.id, CONCAT(users.first_name, ' ' , users.other_names, ' ',  users.last_name) as user_name, 
        departments.name AS department, employment_types.name AS employment_type, appoint_date, positions.name AS position
        FROM users INNER JOIN departments ON users.department_id = departments.id INNER JOIN positions ON positions.id = users.position_id INNER JOIN employment_types ON employment_types.id = users.employment_type_id";


        $sql .= " ORDER BY users.id DESC";
        
             
        if($department !== '') {
            $sql .= '   WHERE departments.id = ?';
            $bindings[] = $department;
        }
      
        if($search !== '' || $department !== '') {
            $sql .= ' AND  users.role = ? ';
            $bindings[] = STAFF;
        } else {
            $sql .= " WHERE  users.role = ?";
            $bindings[] = STAFF;
        }

        $sql .= " ORDER BY users.id DESC";
        
        $staffs =  $db->raw(sql: $sql, bindings: $bindings, perPage: $perPage, currentPage: $page);


    
} catch (Exception $e) {

  
     
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    
    json_encode($response['error']);

}

 
$response['success'] = false;
$response['error'] = $e->getMessage();

json_encode($response['error']);

