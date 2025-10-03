<?php
require_once '../../../../includes/class/Builder.php';



$perPage = isset($_GET['perPage']) ? (int) $_GET['perPage'] : 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$dept = isset($_GET['dept']) ? $_GET['dept'] : '';




// return as json
header('Content-Type: application/json');

$response = [
    'success' => false,
    'data' => [],
    'errors' => [],
   ];

try {

    $bindings = [];

    $db = new Builder($db);


    $sql = "SELECT leave_requests.id, CONCAT(users.first_name, ' ' , users.other_names,' ',  users.last_name) as user_name, departments.name AS department, days_requested, commence_date, status, resume_date FROM leave_requests INNER JOIN departments ON departments.id = leave_requests.department_id INNER JOIN users ON users.id = leave_requests.user_id INNER JOIN employee_types ON users.employee_type_id = employee_types.id";
    
    

    if(!empty($search)) {
            
        $sql .= " WHERE (users.first_name LIKE ? OR users.other_names LIKE ? OR users.last_name LIKE ?)";
        // Three ? in query means three parameters
        foreach(range(1,3) as $i){
            $bindings[] = '%' . $search . '%';
        }
    }
       
    if($dept !== '') {
        $sql .= '   WHERE leave_requests.department_id = ?';
        $bindings[] = $dept;
    }
  

    $sql .= " ORDER BY users.id DESC";

    $leaves =  $db->raw(sql: $sql, bindings: $bindings, perPage: $perPage, currentPage: $page);
   

    $response['data'] = $leaves;
    $response['success'] = true;

    
} catch (Exception $e) {

    $response['success'] = false;
    $response['error'] = $e->getMessage();
 
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);


