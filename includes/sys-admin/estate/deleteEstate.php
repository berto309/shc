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

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        
        $queryBuilder = new Builder($db);
        $estatePhotoQuery = new Builder($db);
        $estateDocsQuery = new Builder($db);

        try {
          $estToDelete = $queryBuilder->table('estates')->where('id', $id)->select('account_no')->firstOrFail();
          $queryBuilder->table('estates')->where('id', $id)->delete();

          $accNo = $estToDelete['account_no'];
            
          $estPhotoBindings = ['properties', $id, PROPERTY_IMAGES];
          $estDocsBindings = ['properties', $id, PROPERTY_DOCS];

          $getSql = "SELECT * FROM media WHERE model_type = ? AND model_id = ? AND collection_name = ?";
          $delSql = "DELETE FROM media WHERE model_type = ? AND model_id = ? AND collection_name = ?";

          $photos = $estatePhotoQuery->statement(sql: $getSql, bindings:$estPhotoBindings);
          $docs = $estateDocsQuery->statement(sql: $getSql, bindings:$estDocsBindings);
          
          if (!empty($docs)) {
              // Delete Estate docs
              deleteFiles($docs);

              // Delete Estate docs
              $deleteEstdocs = new Builder($db);
              $deleteEstdocs->statement(sql: $delSql, bindings: $estDocsBindings);
             
          }

          if (!empty($photos)) {
              // Delete Estate photos
              deleteFiles($photos);

              
              // Delete Estate photos
              $deleteEstPhotos = new Builder($db);
              $deleteEstPhotos->statement(sql: $delSql, bindings: $estPhotoBindings);
          }

      
      unset($_SESSION['id']);

                                                  
      $AuditQuery = new Builder($db);
      $AuditQuery->table('audit_trail')->insert(data: [
          'user_id' => $login_userid,
          'action' => 'Delete Estate',
          'audit_type' => USER_AUDIT,
          'role_name' => $login_roleName,
          'module' => ESTATE_MANAGEMENT,
          'status' => 'Success',
          'description' => "$login_session deleted estate property with account number $accNo.",
          'ip_address' => $_SERVER['REMOTE_ADDR'],
          'channel' => 'Web'
      ]);

      // Redirect and  render success message
      echo "<script>alert('Estate Deleted!'); window.location='../../../pages/estates/estates.php'</script>";


        }  catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                $msg =  "Duplicate entry. Please enter unique values.";
                notify('danger', $msg);
            } else {
       
                // Handle other PDO exceptions
                $msg =  "Error: " . $e->getMessage();
                dd($msg);
                notify('danger', $msg);
       
            }
           }

        
    } else {
        
        // redirect back
        header ('location: '.$_SERVER['HTTP_REFERER']);

    }



