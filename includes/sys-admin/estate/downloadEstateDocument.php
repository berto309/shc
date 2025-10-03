<?php
require_once '../../../includes/class/Builder.php';


if(cannot(EDIT_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

    $id = isset($_GET['id']) ? $_GET['id'] : false;;

    
    try {
        $queryBuilder = new Builder($db);      
        // $estate = $queryBuilder->table('estates')->select('account_no')->where('account_no', $id)->firstOrFail();
        
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }


    try {
        
        $filePath = __DIR__ .'../../../../media/estates/' . $estate['account_no'];
        if (file_exists($filePath)) {
            // Set headers to force download
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));

            // Clear the output buffer and read the file
            ob_clean();
            flush();
            readfile($filePath);
            exit();
        } else {
            $_SESSION['danger'] = 'File not found.';

            header ('location: ' . '../../../pages/errors/404.php');
        }
        
    }  catch (\PDOException  $e) {
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
            $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
        } else {
            // Handle other PDO exceptions
            $_SESSION['danger'] =  "Error: " . $e->getMessage();
        }
    }
 
