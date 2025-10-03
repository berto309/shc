<?php
require_once '../../includes/class/Builder.php';


try {
    
    $queryBuilder = new Builder($db);
    $accessQuery  = new Builder($db);
 
    // get departments
    $departments = $queryBuilder->table('departments')->select(['id', 'name'])->get();
   
    // get employment types
    $employmentTypes = $queryBuilder->table('employment_types')->select(['id', 'name'])->get();
   
    // get employee types
    $employeeTypes = $queryBuilder->table('employee_types')->select(['id', 'name'])->get();
   
    // get user roles
    $userRoles = $queryBuilder->table('roles')->select(['id', 'name'])->get();

    // get edu levels 
    $eduLevels = [
        'Senior High School',
        'Diploma',
        'Bachelor Degree',
        'Masters Degree',
        'Doctorate Degree'
    ];


   $accessRights = $accessQuery->table('access_rights')->orderBy('grouped_under')->get();
   
   $uniqueGroups = array_unique(array_column($accessRights, 'grouped_under'));

   $groupedRights = array_reduce($accessRights, function($result, $item){
        $result[$item['grouped_under']][] = $item;
        return $result;
   }, []);

//    dd($groupedRights);


} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     echo "Duplicate entry. Please enter unique values.";
 } else {
     // Handle other PDO exceptions
     echo "Error: " . $e->getMessage();
 }
}

