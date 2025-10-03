<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once '../../../includes/class/Builder.php';


if(cannot(VIEW_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;
$acc = isset($_GET['acc']) ? $_GET['acc'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

  
        // Proceed with further processing (e.g., saving to database)
        
                        // document image upload 
        
        if (isset($_FILES['document_file_path']) && $_FILES['document_file_path']['error'] === UPLOAD_ERR_OK) {
        
            
            try {
                
                $file = getFileData('document_file_path');
                $fileInfo = upload(file: $file, modelType: 'properties', modelId: $id, collectionName: PROPERTY_DOCS);
                $mediaQuery = new Builder($db);
                $mediaQuery->table('media')->insert(data: $fileInfo);
                
            } catch (\Exception $e) {

                $msg =  "Error: " . $e->getMessage();
                
                notify('danger', $msg);
                header ('location: '.$_SERVER['HTTP_REFERER']);
            }
        }

        $AuditQuery = new Builder($db);
        $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Upload Estate Document',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => ESTATE_MANAGEMENT,
            'status' => 'Success',
            'description' => "$login_session uploaded estate document for estate property with account number $acc.",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
        ]);
        
        // Redirect and  render success message
        echo "<script>alert('Document uploaded!'); window.location='../../../../pages/estates/view-estate.php?id=$acc'</script>";




        
    } 


