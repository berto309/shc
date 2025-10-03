<?php 

require_once('../../../../links/session.php');
require_once('../../../../function/functions.php');
require_once('../../../../class/FormValidator.php');
require_once('../../../../class/Builder.php');

// set header to return json
   header('Content-Type: application/json');

   $response = [
    'success' => false,
    'data' => [],
    'errors' => []
   ];

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = json_decode(file_get_contents('php://input'), true);

    $propertyClassData = [
        'name' => inputValue($data['name']),
        'code' => inputValue($data['code']),
    ];

  
    
    
    $rules = [
        'name' => 'required|min:3|max:255|unique:estate_codes,name',
        'code' => 'required',   
    ];

    $customAttributes = [
        'name' => 'estate name'
    ];

    // Create validator instance
    $validator = new FormValidator(data: $propertyClassData, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
    
        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
            $db = new Builder($db);
            
           
            // create property classes
            $db->table('estate_codes')->insert($data);
           
                // show session alert
                $msg = 'Estate code created!';

                notify('alert', $msg);
                $response['success'] = $msg;
                
            
                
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

               
                // Validation failed, show errors in HTML form page
                $response['errors'] = $validator->getErrors();
                
             

        }


       echo json_encode($response);
}
  

