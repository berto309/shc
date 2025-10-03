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


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $data = [
        'name' => inputValue($_POST['name']),
        'code' => inputValue($_POST['code']),
    ];

  
    
    
    $rules = [
        'name' => 'required|max:255|unique:regions,name',
        'code' => 'required|max:255|unique:regions,code',   
    ];

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        $regName = $validatedData['name'];
    
        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
            $regQuery = new Builder($db);
            
            

            // create region
            $regQuery->table('regions')->insert($data);
            
             
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Create Region',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => SYSTEM_CONFIG,
                'status' => 'Success',
                'description' => "$login_session created region: $regName.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
                
            echo "<script>alert('Region created!'); window.location='../../../../pages/settings/regions.php'</script>";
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