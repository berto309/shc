<?php
require_once '../../includes/class/Builder.php';

if(cannot(SCANNED_FILES_REPORT)) {
    
  // redirect to error 403 page if user does not have access rights/permission
  production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
  return;
}

try {
    $db = new Builder($db);
            $scannedfiles =  $db->table('scanned_files')
            ->get();
    
} catch (Exception $e) {

   if ($e->getCode() == '23000') {
      // Handle unique constraint violation
      notify('danger',  "Duplicate entry. Please enter unique values.");
      header('location:' . $_SERVER['HTTP_REFERER']);
 
  } else {
      // Handle other PDO exceptions
      $msg = "Error: " . $e->getMessage();
      notify('danger',  $msg);
      header('location:' . $_SERVER['HTTP_REFERER']);
  }
}