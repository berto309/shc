<?php 

require_once('../../../links/session.php');
require_once('../../../links/role-access-constants.php');
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');


if(cannot(ESTATE_LOCATIONS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


$id = isset($_GET['id']) ? $_GET['id'] : false;

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

  
  

        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
            $estLocQuery = new Builder($db);
            
           
            // create property classes
            $foundEstate = $estLocQuery->table('estate_codes')->where('id', $id)->select(['name'])->firstOrFail();
            $locName = $foundEstate['name'];

            $estLocQuery->table('estate_codes')->where('id', $id)->delete();

            
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Delete Estate Location',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => SYSTEM_CONFIG,
                'status' => 'Success',
                'description' => "$login_session deleted estate location: $locName",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
           
                // show  alert

                echo "<script>alert('Estate Location deleted!'); window.location='../../../../pages/settings/estate-locations.php'</script>";
                
            
                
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
  

