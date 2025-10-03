<?php
require_once('../../includes/class/Builder.php');


if(cannot(ESTATE_LOCATIONS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

try {

    $queryBuilder = new Builder($db);

     
    // get estates locations
    $estateLocations = $queryBuilder->table('regions')
    ->join(table: 'estate_codes', first: 'regions.id', operator: '=', second: 'estate_codes.region_id')
    ->select(columns: [
        'estate_codes.id',
        'estate_codes.name',
        'estate_codes.code',
        'regions.name as region',
        'regions.code as region_code',
        'estate_codes.region_id'
    ])
    ->orderBy('estate_codes.id', 'DESC')
    ->get();

    $groupedRights = array_reduce($estateLocations, function($result, $item){
        $result[$item['region_code']][] = $item;
        return $result;
    }, []);

    $regionEstateLookup = array_map(fn($lookups) => array_column($lookups, 'code'), $groupedRights);


    dd($regionEstateLookup);


    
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


