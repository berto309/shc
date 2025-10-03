<?php
require_once('../../function/functions.php');
require_once('../../links/session.php');
require_once '../../../includes/class/Builder.php';
if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        // Proceed with further processing (e.g., saving to database)
        if (isset($_SESSION['id'])) {
            $id = $_SESSION['id'];
        }
  
   
        approveLeave($id, $db);
        
        // Redirect and  render success message
        echo "<script>alert('Leave approved!'); window.location='../../../../pages/admin/leave-requests.php'</script>";


        
    } else {
        
        // redirect back
        notify('danger', 'Could not delete leave');
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



    function approveLeave($id, $db) 
    {
       
        $queryBuilder = new Builder($db);
        
        try {

            $queryBuilder->table('leave_requests')->where('id', $id)->update(['status' => 'Approved']);
            unset($_SESSION['id']);
 
        } catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
            } else {
                // Handle other PDO exceptions
                $_SESSION['danger'] =  "Error: " . $e->getMessage();
            }
        }
}
