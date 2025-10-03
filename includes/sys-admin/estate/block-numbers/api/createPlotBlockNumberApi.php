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

    


    $data = [
        'plot_num' => $data['plot_num'],
        'block_num' => $data['block_num'],
        'estate_code_id' => $data['estate_code_id'],
    ];

  
    
    
    $rules = [
        'plot_num' => "required|max:255",
        'block_num' => "required|max:255",
        'estate_code_id' => 'required'
    ];

    $customAttributes = [
        'plot_num' => 'plot number',
        'block_num' => 'block number',
        'estate_code_id' => 'estate'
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
            

            // create property classes
            $db->table('plot_block_numbers')->insert($data);
           
                // show session alert
                $msg = 'Plot/Block number created!';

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
                $response['success'] = false;
                $response['errors'] = $validator->getErrors();
                
             

        }


       echo json_encode($response);
}
  

