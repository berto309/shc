<?php
require_once('../../../includes/links/session.php');
require_once('../../../includes/links/role-access-constants.php');
require_once('../../../includes/function/functions.php');
require_once('../../../includes/class/FormValidator.php');
require_once('../../../includes/class/Builder.php');

if (str_contains($_SERVER['HTTP_REFERER'], 'view-users')) {
if (cannot(RESET_PASSWORD)) {
    // redirect to error 403 page if user does not have access rights/permission
   production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
   return;
 }
 
}

$id = isset($_GET['id']) ? $_GET['id'] : false;;

    
if ($_SERVER['REQUEST_METHOD'] === "POST") {
   
    
    $data = [
        'password' => inputValue($_POST['password']),
    ];
    
    $rules = [
        'password' => 'required|min:3',
    ];



    
    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules);

    // // Validate data
    if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        
        // Proceed with further processing (e.g., saving to database)
        $queryBuilder = new Builder($db);
        $userQuery = new Builder($db);
    
        try {

       
        $password = inputValue($_POST['password']);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if (str_contains($_SERVER['HTTP_REFERER'], 'view-users')) {

            $queryBuilder->table('users')->where('id', $id)->update(['password' => $hashedPassword]);

            // this is for audit records....
            $selectedUser = $userQuery->table('users')->where('id', $id)->select(['CONCAT(first_name, " " , other_names, " ",  last_name) as full_name'])->firstOrFail();
            $userName = $selectedUser['full_name'];
            
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Reset password',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => USER_ACCOUNT_MANAGEMENT,
                'status' => 'Success',
                'description' => "$login_session changed {$userName} password.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);


        } else {
            $queryBuilder->table('users')->where('id', $id)->update(['password' => $hashedPassword, 'first_login' => 0 ]);
        }

       
        
        } catch (\PDOException  $e) {
        if ($e->getCode() == '23000') {
            // Handle unique constraint violation
            echo "Duplicate entry. Please enter unique values.";
        } else {
            // Handle other PDO exceptions
            echo "Error: " . $e->getMessage();
        }
        }

        
        

        if($id == $login_userid) {
            session_destroy();
        }

        // Redirect and  render success message
          
        if(production()) {
            echo "<script>alert('Password updated!'); window.location='../../../pages/settings/view-users.php'</script>";
        } else {
            echo "<script>alert('Password updated!'); window.location='../../../../pages/settings/view-users.php'</script>";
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


