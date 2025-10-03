<?php
require_once('../../../links/session.php');
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
     

        $data = [
            'first_name' => inputValue($_POST['first_name']),
            'last_name' => inputValue($_POST['last_name']),
            'other_names' => inputValue($_POST['other_names']),
            'department_id' => inputValue($_POST['department_id']),
            'phone' => inputValue($_POST['phone']),
            'email' => inputValue($_POST['email']),
            'birth_date' => inputValue($_POST['birth_date']),
            'notify_via' => inputValue($_POST['notify_via']),
            'country_code' => inputValue($_POST['country_code']),
            'position_id' => inputValue($_POST['position_id']),
            'edu_level' => inputValue($_POST['edu_level']),
            'employment_type_id' => inputValue($_POST['employment_type_id']),
            'employee_type_id' => inputValue($_POST['employee_type_id']),
            'appoint_date' => inputValue($_POST['appoint_date']),
            'role' => STAFF,
            'username' => inputValue($_POST['username']),
            'staff_no' => inputValue($_POST['staff_no']),
            'leave_days' => 0,
        ];

        $rules = [
            'first_name' => 'required|min:3|max:255',
            'last_name' => 'required|min:3|max:255',
            'other_names' => !is_null(inputValue($_POST['other_names'])) ? 'required|min:3|max:255' : '',
            'department_id' => 'required',
            'position_id' => '',
            'employment_type_id' => 'required',
            'email' => 'required|email',
            'phone' => 'required|unique:users,phone',
            'role' => 'required',
            'notify_via' => 'required',
            'birth_date' => 'required',
            'employee_type_id' => 'required',
            'employment_type_id' => 'required',
            'password' => 'required|min:3',
            'edu_level' => 'required',
            'country_code' => 'required',
            'username' => 'required|min:3|unique:users,username',
            'staff_no' => '',
            'leave_days' => '',
            'appoint_date' => 'required'
        ];
    
        $customAttributes = [
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'other_names' => 'Other names',
            'phone' => 'Mobile number',
            'birth_date' => 'birth date',
            'position_id' => 'position',
            'appoint_date' => 'appointment date',
            'edu_level' => 'Educational level',
            'employment_type_id' => 'Employment type',
            'staff_no' => 'Staff number',
            'employee_type_id' => 'Employee type',
            'notify_via' => 'notify via'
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
            $staffQuery = new Builder($db);
            $employeeTypeQuery = new Builder($db);

            $employeeType = $employeeTypeQuery->table('employee_types')->where('id', $validatedData['employee_type_id'])->firstOrFail();

            $validatedData['leave_days'] = $employeeType['days'];

            $password = generatePassword();

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $validatedData['password'] = $hashedPassword;
            dd($validatedData);
            // add staff
            $staffId = $staffQuery->table('users')->insert($validatedData);

       
            // document upload
            if (isset($_FILES['document_file_path']) && $_FILES['document_file_path']['error'] === UPLOAD_ERR_OK) {
                          
                try {
                    
                    $file = getFileData('document_file_path');
                    
                    $fileInfo = upload(file: $file, modelType: 'staffs', modelId: $staffId, collectionName: STAFF_DOCS, targetDir: " __DIR__ .'../../../../../../media/");
                    $mediaQuery = new Builder($db);
                    $mediaQuery->table('media')->insert(data: $fileInfo);
                   
                } catch (\Exception $e) {

                    $msg =  "Error: " . $e->getMessage();
                    notify('danger', $msg);
                    header ('location: '.$_SERVER['HTTP_REFERER']);
                }
            }

           
            echo "<script>alert('Staff added!'); window.location='../../../../pages/hr/all-staffs.php'</script>";
        
                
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