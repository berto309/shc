<?php 

require_once('../../../links/session.php');
require_once('../../../links/role-access-constants.php');
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');

if(cannot(DELETE_PLOT_BLOCK_NUMBERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
  


        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
            $plotQuery = new Builder($db);
            

            // delete plot block numbers
            $plotQuery->table('plot_block_numbers')->where('id', $id)->delete();

            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Delete Plot/Block Number',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => SYSTEM_CONFIG,
                'status' => 'Success',
                'description' => "$login_session delete estate plot/block number.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
             
            // show  alert
            echo "<script>alert('Estate Plot/Blk No deleted!'); window.location='../../../../pages/settings/plot-block-numbers.php'</script>";
                
            
                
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
  

