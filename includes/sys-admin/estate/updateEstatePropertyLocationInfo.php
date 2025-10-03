<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once('../../class/FormValidator.php');
require_once('./../../../includes/class/Builder.php');


if(cannot(EDIT_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }
  
$accNo = isset($_GET['estate']) ? $_GET['estate'] : false;
$owner = isset($_GET['owner']) ? $_GET['owner'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $estateData = [       	
        'region_id' =>  inputValue($_POST['region_id']),
        'estate_code_id' =>  inputValue($_POST['estate_code_id']),
        'street_name' =>  inputValue($_POST['street_name']),
        'street_number' =>  inputValue($_POST['street_number']),
        'estate_gh_post' =>  inputValue($_POST['estate_gh_post']),
        'estate_address' =>  inputValue($_POST['estate_address']),
        'block_no' =>  inputValue($_POST['block_no']),
        'plot_no' =>  inputValue($_POST['plot_no']),
        'house_no' =>  inputValue($_POST['house_no']),
    ];
    
   

    $data = $estateData;
    
    
      $rules = [
        'region_id' =>  'required',
        'estate_code_id' =>  'required',
        'street_name' =>  'required',
        'street_number' =>  'required',
        'estate_gh_post' =>  'required',
        'estate_address' =>  'required',
        'block_no' =>  'required',
        'plot_no' =>  'required',
        'house_no' =>  'required'
    ];

    $customAttributes = [
        'region_id' =>  'region',
        'estate_code_id' =>  'estate name',
        'street_name' =>  'street name',
        'street_number' =>  'street number',
        'estate_gh_post' =>  'Estate Ghana post',
        'estate_address' =>  'Property Address',
        'block_no' =>  'Block number',
        'plot_no' =>  'Plot number',
        'house_no' =>  'House number'
    ];
   

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
    
        // Proceed with further processing (e.g., saving to database)
       
            try {
            
               
              $estateQuery = new Builder($db);           
              $estate =  $estateQuery->table('estates')->where('account_no', $accNo)->first();

        
           

                // Perform db operation
           

            // update estate owner
        
            // update estate
            $estateQuery = new Builder($db);
            $estateQuery->table('estates')->where('account_no', $accNo)->update($estateData);

            
                // show session alert
            
                $AuditQuery = new Builder($db);
                $AuditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => 'Update Estate Location Info',
                    'audit_type' => USER_AUDIT,
                    'role_name' => $login_roleName,
                    'module' => ESTATE_MANAGEMENT,
                    'status' => 'Success',
                    'description' => "$login_session updated estate owner property location info with account number $accNo.",
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);

                 echo "<script>alert('Estate Location Info Updated!'); window.location='../../../pages/estates/estates.php'</script>";
        
                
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

                // set old data to retrieve later if validation fails 
                setOldInput($_POST);
                
                // Validation failed, show errors in HTML form page
                notify('danger', 'Please check form for errors');
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

            }


  
}