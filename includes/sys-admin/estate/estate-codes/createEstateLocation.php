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

    
    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        

        $estateLocationData = [
            'name' => inputValue($_POST['name']),
            'code' => inputValue($_POST['code']),
            'region_id' => inputValue($_POST['region_id'])
        ];

    
        
        
        $rules = [
            'name' => 'required|max:255|unique:estate_codes,name',
            'code' => 'required|max:5|unique:estate_codes,code',  
            'region_id' => 'required' 
        ];

        $customAttributes = [
            'name' => 'estate location name',
            'region_id' => 'region'
        ];

        // Create validator instance
        $validator = new FormValidator(data: $estateLocationData, rules: $rules, customAttributes: $customAttributes);

        // // Validate data
        if ($validator->validate()) {
            // Validation passed, access validated data
            $validatedData = $validator->getValidatedData();
            $locName = $validatedData['name'];
            
            // Proceed with further processing (e.g., saving to database)
        
                try {

                    // Perform db operation
                $estLocQuery = new Builder($db);
                
            
                // create property classes
                $estLocQuery->table('estate_codes')->insert($validatedData);

                $AuditQuery = new Builder($db);
                $AuditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => 'Create Estate Location',
                    'audit_type' => USER_AUDIT,
                    'role_name' => $login_roleName,
                    'module' => SYSTEM_CONFIG,
                    'status' => 'Success',
                    'description' => "$login_session created estate location: $locName",
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);
            
                    // show  alert

                    echo "<script>alert('Estate Location created!'); window.location='../../../../pages/settings/estate-locations.php'</script>";
                    
                
                    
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

                    $_SESSION['errors'] = $validator->getErrors();
                    setOldInput($_POST);
                    // Validation failed, show errors in HTML form page
                    header ('location: '.$_SERVER['HTTP_REFERER']);
                    
                

            }


        
    }
    

