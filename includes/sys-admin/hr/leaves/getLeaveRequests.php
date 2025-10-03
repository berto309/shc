<?php
require_once '../../includes/class/Builder.php';


try {

    $bindings = [];

    $db = new Builder($db);


    $sql = "SELECT leave_requests.id, CONCAT(users.first_name, ' ' , users.other_names,' ',  users.last_name) as user_name, departments.name AS department, days_requested, commence_date, status, resume_date FROM leave_requests INNER JOIN departments ON departments.id = leave_requests.department_id INNER JOIN users ON users.id = leave_requests.user_id INNER JOIN employee_types ON users.employee_type_id = employee_types.id";

    $sql .= " ORDER BY users.id DESC";

    $leaves =  $db->statement(sql: $sql);
   
    // dd($leaves);
    
} catch (Exception $e) {

    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
    } else {
        // Handle other PDO exceptions
        $_SESSION['danger'] =  "Error: " . $e->getMessage();
    }
}





