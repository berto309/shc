<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once '../../../includes/class/Builder.php';

if(cannot(DELETE_PROPERTY_OWNER)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


   $id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        // Proceed with further processing (e.g., saving to database)
       


        deleteUser($id, $db);

        $estatesQuery = new Builder($db);

        $estatesQuery->table('estates')->where('id', $id)->delete();

        
                                                         
      $AuditQuery = new Builder($db);
      $AuditQuery->table('audit_trail')->insert(data: [
          'user_id' => $login_userid,
          'action' => 'Delete Estate Owner',
          'audit_type' => USER_AUDIT,
          'role_name' => $login_roleName,
          'module' => ESTATE_MANAGEMENT,
          'status' => 'Success',
          'description' => "$login_session deleted estate owner and their estates.",
          'ip_address' => $_SERVER['REMOTE_ADDR'],
          'channel' => 'Web'
      ]);



        
        // Redirect and  render success message
         echo "<script>alert('Property Owner Deleted!'); window.location='../../../pages/estates/property-owners.php'</script>";



        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



    function deleteUser($id, $db) 
    {
       
        $queryBuilder = new Builder($db);
        
        try {

            $queryBuilder->table('estate_owners')->where('id', $id)->delete();
            
 
        } catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                notify('danger', "Duplicate entry. Please enter unique values.");
            } else {
                // Handle other PDO exceptions
                $msg = "Error: " . $e->getMessage();
                notify('danger', $msg);
                
            }
        }
}
