<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/FormValidator.php';
require_once '../../../../includes/function/functions.php';

if(cannot(EDIT_ACCESS_RIGHT))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}
    

$id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = [
        'name' => inputValue($_POST['name']),
        'slug' => inputValue(generateSlug($_POST['name'])),
        'grouped_under' => inputValue($_POST['grouped_under']),
    ];

  
  
    $rules = [
        'name' => 'required|min:2|max:255',
        'grouped_under' => 'required|min:3|max:255'
    ];

    $customAttributes = [
        'name' => 'access right name',
        'grouped_under' => 'access group name'
    ];

   

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        
        // Proceed with further processing (e.g., saving to database)
        
        try {

        $queryBuilder = new Builder($db);
     
        // Perform db operation
        $queryBuilder->table('access_rights')->where('id', $id)->update($validatedData);

          
        $AuditQuery = new Builder($db);
        $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Update Access Right',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => USER_ACCOUNT_MANAGEMENT,
            'status' => 'Success',
            'description' => "$login_session updated access right",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
        ]);
        
       
            echo "<script>alert('Access Right updated!'); window.location='../../../../pages/settings/access-rights.php'</script>";
        

    } catch (\PDOException  $e) {
     if ($e->getCode() == '23000') {
         // Handle unique constraint violation
         echo "Duplicate entry. Please enter unique values.";
     } else {
         // Handle other PDO exceptions
         echo "Error: " . $e->getMessage();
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

