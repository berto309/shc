<?php
require_once('../../includes/class/Builder.php');



if(cannot(FINANCE_REPORT)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/error/403.php');
}

try {


    $groundRentPerYearQuery = new Builder($db);
    $groundRentPerEstateQuery = new Builder($db);
    $glCodeReportQuery = new Builder($db);

    $groundRentsPerYear = $groundRentPerYearQuery->table(table: 'billings')
                                ->select(columns: [
                                    'bill_year', 
                                    'IFNULL(SUM(bill_amount),0) AS total_bill_amount', 
                                    'IFNULL(SUM(paid_amount),0) AS total_paid_amount', 
                                    'IFNULL(SUM(bill_amount - paid_amount + penalty - discount),0) AS total_outstanding_amount']
                                    )
                                    ->where(column: 'bill_type', value: GROUND_RENT)
                                    ->groupBy(columns: 'bill_year')
                                    ->orderBy(column: 'bill_year', direction: 'DESC')
                                    ->get();
    
    $groundRentsPerEstate = $groundRentPerEstateQuery->table(table: 'billings')
                                    ->select(columns: [
                                    'bill_year', 
                                    'ecodes.name AS estate_name',
                                    'IFNULL(SUM(bill_amount),0) AS total_bill_amount', 
                                    'IFNULL(SUM(paid_amount),0) AS total_paid_amount', 
                                    'IFNULL(SUM(bill_amount - paid_amount + penalty - discount),0) AS total_outstanding_amount']
                                    )
                                    ->join(table: 'estates ests', first: 'billings.estate_id', operator: '=', second: 'ests.id')
                                    ->join(table: 'estate_codes ecodes', first: 'ests.estate_code_id', operator: '=', second: 'ecodes.id')
                                    ->where(column: 'bill_type', value: GROUND_RENT)
                                    ->groupBy(columns: ['bill_year', 'ecodes.name'])
                                    ->orderBy(column: 'bill_year', direction: 'DESC')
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


