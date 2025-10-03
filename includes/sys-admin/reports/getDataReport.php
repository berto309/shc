<?php
require_once('../../includes/class/Builder.php');



if(cannot(DATA_REPORT)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/error/403.php');
}



try {
   $dataPerEstateQuery = new Builder($db);
   $expiryPerEstateQuery = new Builder($db);

   $dataPerEstates = $dataPerEstateQuery->table(table: 'estate_codes ecodes')
                ->join(table: 'estates ests', first: 'ests.estate_code_id', operator: '=', second: 'ecodes.id', type: 'LEFT')
                ->select([
                    'ecodes.name AS estate_name', 
                    "SUM(CASE WHEN ests.unit_type ='" . FLAT . "' THEN 1 ELSE 0 END) AS total_flats",
                    "SUM(CASE WHEN ests.unit_type ='" . BUNGALOW . "' THEN 1 ELSE 0 END) AS total_bungalows",
                    "SUM(CASE WHEN ests.unit_type ='" . DETACHED_BUNGALOW .  "' THEN 1 ELSE 0 END) AS total_detached",
                    "SUM(CASE WHEN ests.unit_type ='" . SEMI_DETACHED_BUNGALOW . "' THEN 1 ELSE 0 END) AS total_semi_detached",
                    "SUM(CASE WHEN ests.unit_type ='" . APARTMENT . "' THEN 1 ELSE 0 END) AS total_apartment",
                    "SUM(CASE WHEN ests.unit_type ='" . TERRACED . "' THEN 1 ELSE 0 END) AS total_terraced",
                    "SUM(CASE WHEN ests.unit_type ='" . COMPOUND . "' THEN 1 ELSE 0 END) AS total_compound"
                ])
                ->groupBy(columns: 'ecodes.name')
                ->get();
               
    $expiryPerEstates = $expiryPerEstateQuery->table(table: 'estate_codes ecodes')
                            ->join(table: 'estates ests', first: 'ests.estate_code_id', operator: '=', second: 'ecodes.id')
                            ->select([
                                // 'YEAR(ests.created_at) AS year_created',
                                'ecodes.name AS estate_name', 
                                "SUM(CASE WHEN ests.account_status ='" . EXPIRED .  "' THEN 1 ELSE 0 END) AS total_expired",
                            ])
                            ->groupBy(columns: ['ecodes.name'])
                            ->get();
                        


} catch (Exception $e) {

    if ($e->getCode() == '23000') {
        // Handle unique constraint violation
        $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
    } else {
        dd($e->getMessage());
        // Handle other PDO exceptions
        $_SESSION['danger'] =  "Error: " . $e->getMessage();
    }
}


