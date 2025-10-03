<?php
require_once '../../includes/class/Builder.php';


if(cannot(EDIT_PLOT_BLOCK_NUMBERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    
    
    try {
      
        try {
            $queryBuilder = new Builder($db);      
            $plotBlKNumber = $queryBuilder->table('plot_block_numbers')
            ->join(table: 'estate_codes', first: 'estate_codes.id', operator: '=', second: 'plot_block_numbers.estate_code_id')
            ->select(columns: [
                'plot_block_numbers.id',
                'plot_block_numbers.block_num',
                'plot_block_numbers.plot_num',
                'estate_codes.name as estate_name',
                'plot_block_numbers.estate_code_id'
                ])
            ->where('plot_block_numbers.id', $id)
            ->firstOrFail();

        } catch (\Exception $e) {
            header ('location: ' . '../../../pages/errors/404.php');
        }


      
        
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        // header ('location: ' . '../../../pages/errors/404.php');
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
          $msg =   $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";

           

        } else {
            // Handle other PDO exceptions
           $msg =  $_SESSION['danger'] =  "Error: " . $e->getMessage();
       
        }
        
    }


 
