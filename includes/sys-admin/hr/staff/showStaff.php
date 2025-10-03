<?php
require_once '../../includes/class/Builder.php';


    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
    try {
        $queryBuilder = new Builder($db); 

        $staff = $queryBuilder->table('users')
        ->select([
            'users.*',
            '(select name from positions where id = users.position_id) as position',
            '(select name from employee_types where id = users.employee_type_id) as employee_type',
            '(select name from employment_types where id = users.employment_type_id) as employment_type',
            '(select name from departments where id = users.department_id) as department',
        ])->where('id', $id)->firstOrFail();

       
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }

    try {

        $leaveQuery = new Builder($db);

        $leaves = $leaveQuery->table('leave_requests')
                            ->join(table: 'users', first: 'users.id', operator: '=', second: 'leave_requests.user_id')
                            ->select("leave_requests.id", "leave_requests.created_at", "leave_requests.status", "leave_type", "commence_date", "resume_date")
                            ->orderBy(direction: 'DESC')
                            ->get();

    } catch (\PDOException  $e) {
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
            echo "Duplicate entry. Please enter unique values.";
        } else {
            // Handle other PDO exceptions
            echo "Error: " . $e->getMessage();
        }
       }


 
