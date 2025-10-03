<?php 

require_once('../../../../links/session.php');
require_once('../../../../function/functions.php');
require_once('../../../../class/FormValidator.php');
require_once('../../../../class/Builder.php');

// set header to return json
   header('Content-Type: application/json');

   $response = [
    'success' => false,
    'errors' => []
   ];

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = json_decode(file_get_contents('php://input'), true);

    $id = $data['id'] ?? null;

    $propertyClassData = [
        'name' => inputValue($data['name']),
        'code' => inputValue($data['code']),
    ];

  
    
    
    $rules = [
        'name' => "required|min:3|max:255|unique:estate_codes,$id",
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
            
           
            // create estate code
            $db->table('estate_codes')->where('id', $id)->update($data);
           
                // show session alert
                $msg = 'Estate code updated!';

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
  

