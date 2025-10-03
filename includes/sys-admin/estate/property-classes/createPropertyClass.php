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


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $propertyClassData = [
        'name' => inputValue($_POST['name']),
        'rate' => inputValue($_POST['rate']),
    ];

  
    
    
    $rules = [
        'name' => 'required|min:3|max:255|unique:property_classes,name',
        'rate' => 'required',   
    ];

    // Create validator instance
    $validator = new FormValidator(data: $propertyClassData, rules: $rules);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        $propClassName = $validatedData['name'];
    
        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
            $propClassQuery = new Builder($db);
            
            // add currently logged in user data to property class record
            $data = array_merge($propertyClassData, ['user_id' => $login_userid]);

            // create property classes
            $propClassQuery->table('property_classes')->insert($data);
            
             
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Create Property Class',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => SYSTEM_CONFIG,
                'status' => 'Success',
                'description' => "$login_session created property class: $propClassName.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
                
            echo "<script>alert('Property Class created!'); window.location='../../../../pages/settings/property-classes.php'</script>";
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
                } else {
                    // Handle other PDO exceptions
                    $_SESSION['danger'] =  "Error: " . $e->getMessage();
                }

             

            }
            

                
            } else {

                // modal action 
                setSessionData('action', CREATING);

                // set old data to retrieve later if validation fails 
                setOldCreateModalInput($_POST);
                
                // Validation failed, show errors in HTML form page
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

        }


  
}