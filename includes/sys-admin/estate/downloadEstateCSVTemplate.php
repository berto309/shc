<?php 
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');

if(cannot(CREATE_ESTATE_PROPERTY)) {
    
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


    $fileName = ESTATES_CSV_TEMPLATE;
    

    
    $file = __DIR__ . "../../../../media/templates/csv/{$fileName}";
  
    // set header to return json
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename='{$fileName}'");
  


    
    try {
        
        if (!file_exists($file)) {
            throw new Exception('Estate import csv template does not exist.');
        }

       
        readfile($file);
        exit;
       

    } catch (\Exception $e) {
        
        http_response_code(404);
        $response['success'] = false;
        $response['error'] = $e->getMessage();
        
    }

    $data = $response;
    
    echo json_encode($data);


                

    

