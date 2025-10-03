<?php
require_once('../../../class/FormValidator.php');
require_once('../../../links/session.php');
require_once('../../../class/Builder.php');
require_once('../../../function/functions.php');

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $settingsData = [];

        foreach($_POST['settings'] ?? [] as $index => $value) {
            $settingsData[] = [
                'setting_key' => $index,
                'setting_value' => $value
            ];
        };

     


  
       
        // Proceed with further processing (e.g., saving to database)
 
            try {
        
            // Perform db operation
            $settingsQuery = new Builder($db);

            $basePath = realpath(__DIR__ . '/../../../../');
            $uploadDir = $basePath . '/media/signatures';


            foreach($_FILES['file_uploads']['name'] ?? [] as $key => $filename){

                
                if($filename) {

                    if(!is_null(getSetting('bill_doc_sign'))) {
                        
                        $filePath = $uploadDir . '/' . getSetting('bill_doc_sign');
                        
                        if (file_exists($filePath)) {
                        
                            unlink($filePath);
                        }
                    }

                    $tmpName = $_FILES['file_uploads']['tmp_name'][$key];        
                  
                        $fileData =  [
                            'name' => $_FILES['file_uploads']['name'][$key],
                            'type' => $_FILES['file_uploads']['type'][$key],
                            'tmp_name' => $tmpName
                        ];

                    
                        if (!file_exists($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }
                        
                        $fileName = basename($fileData['name']);
                        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                    
                        $filePath = $uploadDir . '/' . $fileData['name'];
                        $mimeType = $fileData['type'];
                        
                        if (move_uploaded_file($fileData['tmp_name'], $filePath)) {
                          
                             $settingsData[] = [
                                'setting_key' => $key,
                                'setting_value' => $fileData['name']
                            ];
                        
                        } else {
                           echo "<script>alert('Error uploading file'); window.location='../../../../pages/settings/general-settings.php'</script>";
                        }
                }
             
            }
           
           
            // update settings
            $settingsQuery->table('general_settings')->upsert(rows: $settingsData, uniqueKeys: ['setting_key']);

                           
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Update General Settings',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => 'System Config',
                'status' => 'Success',
                'description' => "$login_session updated General Settings",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);


            echo "<script>alert('Settings updated'); window.location='../../../../pages/settings/general-settings.php'</script>";
                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    notify('danger', "Duplicate entry. Please enter unique values.");
                } else {
                    // Handle other PDO exceptions
                    $msg =  "Error: " . $e->getMessage();

                    dd($msg);
                    notify('danger', $msg);
                }         

            }

                
            } else {
                dd('dskdsak');
                // set old data to retrieve later if validation fails 
                setOldInput($_POST);
               
                header ('location: '.$_SERVER['HTTP_REFERER']);

            }
  