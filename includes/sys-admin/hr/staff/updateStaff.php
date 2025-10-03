<?php
require_once('../../../links/session.php');
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');

$id = isset($_GET['id']) ? $_GET['id'] : false;;
    
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
        $data = [
            'first_name' => inputValue($_POST['first_name']),
            'last_name' => inputValue($_POST['last_name']),
            'other_names' => inputValue($_POST['other_names']),
            'department_id' => inputValue($_POST['department_id']),
            'phone' => inputValue($_POST['phone']),
            'email' => inputValue($_POST['email']),
            'birth_date' => inputValue($_POST['birth_date']),
            'country_code' => inputValue($_POST['country_code']),
            'position_id' => inputValue($_POST['position_id']),
            'edu_level' => inputValue($_POST['edu_level']),
            'employment_type_id' => inputValue($_POST['employment_type_id']),
            'employee_type_id' => inputValue($_POST['employee_type_id']),
            'appoint_date' => inputValue($_POST['appoint_date']),
            'password' => inputValue($_POST['password']),
            'role' => STAFF,
            'username' => inputValue($_POST['username'])
        ];

        $rules = [
            'first_name' => 'required|min:3|max:255',
            'last_name' => 'required|min:3|max:255',
            'other_names' => !is_null(inputValue($_POST['other_names'])) ? 'required|min:3|max:255' : '',
            'department_id' => 'required',
            'position_id' => 'required',
            'employment_type_id' => 'required',
            'employee_type_id' => 'required',
            'email' => 'required|email',
            'phone' => 'required|unique:users,phone',
            'role' => 'required',
            'birth_date' => 'required',
            'employee_type_id' => 'required',
            'employment_type_id' => 'required',
            'password' => 'required|min:3',
            'edu_level' => 'required',
            'country_code' => 'required',
            'username' => 'required',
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
            'employee_type_id' => 'Employee type',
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
            $db = new Builder($db);
       
            if (isset($_FILES['document_file_path']) && $_FILES['document_file_path']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ .'../../../../media/staffs/';
                if (!file_exists($uploadDir)) {
                    mkdir(directory:$uploadDir, recursive:true);
                }

                $fileTmpPath = $_FILES['document_file_path']['tmp_name'];
                $fileName = basename($_FILES['document_file_path']['name']);
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $documentFileName = uniqid('staff_doc_', true) . '.' . $fileExtension;
                $destPath = $uploadDir . $documentFileName;
                
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // File uploaded successfully, save record to the database
                    $validatedData['document_file_path'] = $documentFileName;
                } else {
                    $_SESSION['errors']['document_file_path'][] = "Failed to move uploaded file.";

                    // redirect back
                    header ('location: '.$_SERVER['HTTP_REFERER']);
                }
            }

            // add staff
            $db->table('users')->insert($validatedData);

            // echo "<script>alert('Staff added!'); window.location='../../../../pages/admin/staff-data.php'</script>";
        
                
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
            

                
            } else {

                // set old data to retrieve later if validation fails 
                setOldInput($_POST);
                
                // Validation failed, show errors in HTML form page               
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

            }


  
}