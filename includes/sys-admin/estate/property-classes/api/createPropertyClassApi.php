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
        'rate' => inputValue($data['rate']),
    ];

  
    

    $rules = [
        'name' => 'required|min:3|max:255|unique:property_classes,name',
        'rate' => 'required',   
    ];

    $customAttributes = [
        'name' => 'property class name'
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
            
            // add currently logged in user data to property class record
            $data = array_merge($propertyClassData, ['user_id' => $login_userid]);

            // create property classes
            $db->table('property_classes')->insert($data);
           
                
                
                // show session alert
                $msg = 'Property class created!';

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
  

