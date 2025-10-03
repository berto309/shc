<?php
require_once('../../../links/session.php');
require_once('../../../links/role-access-constants.php');
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');

if(cannot(CREATE_DEPARTMENT)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
     

        $data = [
            'name' => inputValue($_POST['name']),
            'positions' => isset($_POST['positions'])  ? $_POST['positions'] :  []
        ];

        $rules = [
            'name' => 'required|min:3|max:255|unique:departments,name',
            'positions' => 'required'
        ];
    
        $customAttributes = [
            
        ];

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
       
        // Proceed with further processing (e.g., saving to database)
 
            try {
        
            // Perform db operation
            $deptQuery = new Builder($db);
            $posQuery = new Builder($db);

            // add department
            $deptName = $validatedData['name'];
            $deptId = $deptQuery->table('users')->insert($validatedData);

            // foreach ($data['positions'] as $pos) {
            //     $pos['dept_id'] = $deptId;
            // }
           
            // $posQuery->table('positions')->bulkInsert($data['positions']);

            
                
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Create Department',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => HR_MANAGEMENT,
                'status' => 'Success',
                'description' => "$login_session created department: $deptName.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);

            echo "<script>alert('Department added!'); window.location='../../../../pages/hr/departments.php'</script>";
        
                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    notify('danger', "Duplicate entry. Please enter unique values.");
                } else {
                    // Handle other PDO exceptions
                    $msg =  "Error: " . $e->getMessage();
                    notify('danger', $msg);
                }

             

            }
           
            catch(Exception $e) {
                dd($e->getTrace());
            }
                
            } else {

                // set old data to retrieve later if validation fails 
                setOldInput($_POST);
                
                // Validation failed, show errors in HTML form page               
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

            }


  
}