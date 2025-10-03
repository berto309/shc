<?php 
require_once '../../../../class/Builder.php';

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
    $queryBuilder = new Builder($db);      
    $departments = $queryBuilder
                    ->table('departments')
                    ->join('positions', 'positions.department_id', '=', 'departments.id')
                    ->select('positions.id, departments.name AS department, positions.name as position')
                    ->when(!empty($search), function ($q) use ($search) {
                        return    $q->where('name', 'LIKE', "%$search%");
                    })
                    ->orderBy('id', 'DESC')->paginate(perPage: $perPage, currentPage: $page);

    $response['success'] = true;
    $response['data'] = $departments;
    
} catch (Exception $e) {

    
    $response['success'] = false;
    $response['error'] = $e->getMessage();
   
    json_encode($response['error']);
}



   $data = $response;

   echo json_encode($data);

