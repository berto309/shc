<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/links/role-access-constants.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/FormValidator.php';
require_once '../../../../includes/function/functions.php';

 
if (cannot(EDIT_USER_ROLE)) {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}


$id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $data = [
        'name' => inputValue($_POST['name']),
        'slug' => inputValue(generateSlug($_POST['name'])),
        'permissions' => $_POST['permissions'] ?? []
    ];
    
    $rules = [
        'name' => 'required|min:2|max:255',
        'permissions' => 'required',
        'modules' => ''
    ];

    $customAttributes = [
        'name' => 'role name'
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
        $roleName = $validatedData['name'];
     
        // Perform db operation
        $queryBuilder->table('roles')->where('id', $id)->update([
            'name' => $validatedData['name'],
            'slug' => $validatedData['slug']
        ]);

          
            $roleAccessQuery = new Builder($db);
            $relatedIds = $_POST['permissions'] ?? [];

            if($validatedData['name'] !== SYS_ADMIN) {

                $roleAccessQuery->table('roles')->sync(
                    pivotTable:'role_access_rights', 
                    relatedKeyValue: $id, 
                    relatedIds: $relatedIds, 
                    foreignKey: 'role_id', 
                    relatedKey:'access_right_id'
                );


                        
                $AuditQuery = new Builder($db);
                $AuditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => 'Update User Role',
                    'audit_type' => USER_AUDIT,
                    'role_name' => $login_roleName,
                    'module' => USER_ACCOUNT_MANAGEMENT,
                    'status' => 'Success',
                    'description' => "$login_session updated {$roleName} user role.",
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);
            }
        
        
            
                echo "<script>alert('Role updated!'); window.location='../../../../pages/settings/roles.php'</script>";
            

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

