<?php
require_once('./../../../links/session.php');
require_once('./../../../links/role-access-constants.php');
require_once('./../../../function/functions.php');
require_once('./../../../class/FormValidator.php');
require_once('./../../../class/Builder.php');


if(cannot(PROPERTY_CLASSES)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }



$id = isset($_GET['id']) ? $_GET['id'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        // Proceed with further processing (e.g., saving to database)
        $propClassQuery = new Builder($db);
        $foundPropClass = $propClassQuery->table('property_classes')->where('id', $id)->select(['name'])->firstOrFail();
        $className = $foundPropClass['name'];

        deletePropertyClass($id, $db);


          
        $AuditQuery = new Builder($db);
        $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Delete Property Class',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => SYSTEM_CONFIG,
            'status' => 'Success',
            'description' => "$login_session deleted property class: $className",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
        ]);
        
        // Redirect and  render success message
        echo "<script>alert('Property Class deleted!'); window.location='../../../../pages/settings/property-classes.php'</script>";



        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



    function deletePropertyClass($id, $db) 
    {

        $queryBuilder = new Builder($db);
        
        try {

            $queryBuilder->table('property_classes')->where('id', $id)->delete();
 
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
 