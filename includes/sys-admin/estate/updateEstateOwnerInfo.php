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

$id = isset($_GET['id']) ? $_GET['id'] : false;
$estateId = isset($_GET['estate']) ? $_GET['estate'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    


try {
    $queryBuilder = new Builder($db);      
    $owner = $queryBuilder->table('estate_owners')->select('id')->where('id', $id)->firstOrFail();

} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}

    $ownerData = [
        'owner_title' => inputValue($_POST['owner_title']) !== 'Others' ? inputValue($_POST['owner_title']) :  inputValue($_POST['other_title']),
        'first_name' => inputValue($_POST['first_name']),
        'last_name' => inputValue($_POST['last_name']),
        'other_names' => inputValue($_POST['other_names']),
        'email' => inputValue($_POST['email']),
        'phone' => inputValue($_POST['phone']),
        'country_code' => inputValue($_POST['country_code']),
        'id_type' =>    $_POST['id_type'],
        'id_number' =>  $_POST['id_number'],
        'ghana_post' => inputValue($_POST['ghana_post']),
        'address' =>  inputValue($_POST['address']),
        'country' =>  inputValue($_POST['country']),
        'notify_via' =>  inputValue($_POST['notify_via'])
    ];

 

    $rules = [
        'owner_title' => 'required|max:50',
        'first_name' => 'required|min:3|max:255',
        'last_name' => 'required|min:3|max:255',
        'other_names' => '',
        'email' => 'required|email',
        'phone' => "required",
        'country_code' => 'required|max:3',
        'ghana_post' => 'required',
        'id_type' => 'required',
        'address' => 'required',
        'country' => 'required',
        'notify_via' => 'required',
        'id_type' => '',
        'id_number' => ''
    ];

    $customAttributes = [
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'other_names' => 'Other names',
        'phone' => 'Contact number',
        'ghana_post' => 'Ghana post',
        'notify_via' => 'Notify via',
        'id_type' => 'ID type',
        'id_number' => 'ID number',
        'owner_title' => 'title'
    ];

     $customMessages = [
        'country_code' => [
            'required' => 'Please select phone country flag'
        ]
    ];
    
    // Create validator instance
    $validator = new FormValidator(data: $ownerData, rules: $rules, customAttributes: $customAttributes, messages: $customMessages);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
    
        // Proceed with further processing (e.g., saving to database)
 
            try {
        
            // Perform db operation
            $ownerQuery = new Builder($db);
            
            // update estate owner
            $ownerQuery->table('estate_owners')->where('id', $id)->update($ownerData);

            // show session alert
            $_SESSION['alert'] = 'Property Owner upated!';

                                          
                                           
                                              
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Update Estate Owner Info',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => ESTATE_MANAGEMENT,
                'status' => 'Success',
                'description' => "$login_session updated estate owner info.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
           
            echo "<script>alert('Property Owner updated!'); window.location='../../../pages/estates/estates.php'</script>";

        
                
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