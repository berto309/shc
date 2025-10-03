<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once '../../../includes/class/Builder.php';


if(cannot(DELETE_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
 

$id = isset($_GET['id']) ? $_GET['id'] : false;;
$acc = isset($_GET['acc']) ? $_GET['acc'] : false;
  
if ($_SERVER['REQUEST_METHOD'] === "POST") {
  
     

        try {

            $docQuery = new Builder($db);
            $docs = $docQuery->table('media')->where('id', $id)->firstOrFail();
           
            deleteFile($docs);

            $delFileQuery = new Builder($db);
            $delFileQuery->table('media')->where('id', $id)->delete();

                                                         
      $AuditQuery = new Builder($db);
      $AuditQuery->table('audit_trail')->insert(data: [
          'user_id' => $login_userid,
          'action' => 'Delete Estate Document',
          'audit_type' => USER_AUDIT,
          'role_name' => $login_roleName,
          'module' => ESTATE_MANAGEMENT,
          'status' => 'Success',
          'description' => "$login_session deleted estate property document with account number $acc.",
          'ip_address' => $_SERVER['REMOTE_ADDR'],
          'channel' => 'Web'
      ]);

            
        }  catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                $msg =  "Duplicate entry. Please enter unique values.";
                notify('danger', $msg);
            } else {
       
                // Handle other PDO exceptions
                $msg =  "Error: " . $e->getMessage();
       
                notify('danger', $msg);
       
            }
           }
           catch (Exception $e) {

            // redirect to error 404 page if record is not found.
            header ('location: ' . '../../../pages/errors/404.php');
            
        }
        
            // Redirect and  render success message
            echo "<script>alert('Estate Document deleted!'); window.location='../../../../pages/estates/view-estate.php?id=$acc'</script>";



        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



