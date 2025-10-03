<?php
require_once('./../../links/session.php');
require_once('./../../links/role-access-constants.php');
require_once('./../../function/functions.php');
require_once('./../../class/FormValidator.php');
require_once('./../../class/Builder.php');


if(cannot(REGIONS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }



$id = isset($_GET['id']) ? $_GET['id'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        // Proceed with further processing (e.g., saving to database)
        $delRegionQuery = new Builder($db);
        $foundRegion = $delRegionQuery->table('regions')->where('id', $id)->select(['name'])->firstOrFail();
        $regionName = $foundRegion['name'];

        deleteRegion($id, $db);


          
        $AuditQuery = new Builder($db);
        $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Delete Region',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => SYSTEM_CONFIG,
            'status' => 'Success',
            'description' => "$login_session deleted region class: $regionName",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
        ]);
        
        // Redirect and  render success message
        echo "<script>alert('Region deleted!'); window.location='../../../../pages/settings/regions.php'</script>";



        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



    function deleteRegion($id, $db) 
    {

        $queryBuilder = new Builder($db);
        
        try {

            $queryBuilder->table('regions')->where('id', $id)->delete();
 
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
 