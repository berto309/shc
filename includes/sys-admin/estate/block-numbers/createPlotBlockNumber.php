<?php 

require_once('../../../links/session.php');
require_once('../../../links/role-access-constants.php');
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');

if(cannot(CREATE_PLOT_BLOCK_NUMBERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

   if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
  

    $data = [
        'plot_num' => inputValue($_POST['plot_num']),
        'block_num' => inputValue($_POST['block_num']),
        'estate_code_id' => inputValue($_POST['estate_code_id'])
    ];

  
    
    
    $rules = [
        'plot_num' => "required|min:255",
        'block_num' => "required|max:255",
        'estate_code_id' => 'required'
    ];

    $customAttributes = [
        'plot_num' => 'plot number',
        'block_num' => 'block number',
        'estate_code_id' => 'estate name/location'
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
            $plotQuery = new Builder($db);
            

            // create plot block numbers
            $plotQuery->table('plot_block_numbers')->insert($data);
           
             
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Create Plot/Block Number',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => SYSTEM_CONFIG,
                'status' => 'Success',
                'description' => "$login_session created estate plot/block number.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);

                 // show  alert
                 echo "<script>alert('Estate Plot/Blk No created!'); window.location='../../../../pages/settings/plot-block-numbers.php'</script>";
                
            
                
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
  

