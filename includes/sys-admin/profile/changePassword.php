<?php
require_once('./../../links/session.php');
require_once('./../../links/role-access-constants.php');
require_once('./../../function/functions.php');
require_once('../../../includes/class/Builder.php');
require_once('../../class/FormValidator.php');
if ($_SERVER['REQUEST_METHOD'] === "POST") {
   
    
    $data = [
        'password' => inputValue($_POST['password']),
        'current_password' => inputValue($_POST['current_password'])
    ];
    
    $rules = [
        'current_password' => "required|min:3|current_password:$login_userid",
        'password' => 'required|min:3',
    ];

    $customAttributes = [
        'current_password' => 'password'
    ];


    
    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

    // // Validate data
    if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        
        // Proceed with further processing (e.g., saving to database)
        updatedPasswordOfUser($login_userid, $db);
        
          $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => "Update Account Password",
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => USER_ACCOUNT_MANAGEMENT,
                'status' => 'Success',
                'description' => "$login_session updated password from their account portal.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
       

        // Redirect and  render success message
        $_SESSION['alert'] = 'Password Updated! Please login again.';

        // clear session
        session_destroy();

        if (production()) {
            header('location: ../../../../shc');
        } else {
            header('location: /');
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


    function updatedPasswordOfUser($login_userid, $db) 
    {

        $queryBuilder = new Builder($db);
    
        try {
        $queryBuilder->table('users')->where('id', $login_userid)->update([                                                           
            'password' => password_hash(inputValue($_POST['password']), PASSWORD_DEFAULT)                       
        ]);
        
        } catch (\PDOException  $e) {
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
            echo "Duplicate entry. Please enter unique values.";
        } else {
            // Handle other PDO exceptions
            echo "Error: " . $e->getMessage();
        }
        }
}
