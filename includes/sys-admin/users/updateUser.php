<?php
require_once('../../../includes/links/session.php');
require_once('../../../includes/links/role-access-constants.php');
require_once('../../../includes/function/functions.php');
require_once('../../../includes/class/FormValidator.php');
require_once('../../../includes/class/Builder.php');


if (cannot(EDIT_USER_ACCOUNT)) {
    // redirect to error 403 page if user does not have access rights/permission
   production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
   return;
 }

$id = isset($_GET['id']) ? $_GET['id'] : false;;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
   

    
    $data = [
        'first_name' => inputValue($_POST['first_name']),
        'last_name' => inputValue($_POST['last_name']),
        'other_names' => inputValue($_POST['other_names']),
        'email' => inputValue($_POST['email']),
        'username' => inputValue($_POST['username']),
        'phone' => inputValue($_POST['phone']),
        'country_code' => inputValue($_POST['country_code']),
        'userrole' => inputValue($_POST['userrole']),
        'role_id' => inputValue($_POST['role_id']),
        'department_id' => inputValue($_POST['department_id'])
    ];
    
    $rules = [
        'first_name' => 'required|min:3|max:255',
        'last_name' => 'required|min:3|max:255',
        'other_names' => filled('other_names') ? 'required|min:3|max:255' : '',
        'email' => "required|email|max:255",
        'phone' => "required|max:20|unique:users,$id",
        'username' => "required|max:255|unique:users,$id",
        'country_code' => 'required',
        'role_id' => 'required',
        'department_id' => $data['userrole'] === STAFF ? 'required' : '',
        'userrole' => 'required'
    ];

    $customAttributes = [
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'other_names' => 'Other names',
        'country_code' => 'country code',
        'role_id' => 'role',
        'department_id' => 'department',
        'userrole' => 'user type'
    ];

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        
        // Proceed with further processing (e.g., saving to database)
          $userAccountQuery = new Builder($db);
          $userRoleQuery = new Builder($db);
          $userPermissionQuery = new Builder($db);

         
          try {
             
              $userFullName = $validatedData['first_name'] . ' ' . $validatedData['other_names'] . ' ' . $validatedData['last_name'];

             // we update user account record
             $userAccountQuery->table('users')->where('id', $id)->update(data: [
                'first_name' => $validatedData['first_name'],
                'last_name' => $validatedData['last_name'],
                'other_names' => $validatedData['other_names'],
                'email' => $validatedData['email'],
                'username' => $validatedData['username'],
                'phone' => $validatedData['phone'],
                'userrole' => $validatedData['userrole'],
                'country_code' => $validatedData['country_code'],
                'department_id' => $validatedData['department_id'],
            ]);
  
  
  
            // attach roles and permissions
  
            $roleId = inputValue($_POST['role_id']);
  
            $relatedIds = [$roleId];
  
            $userRoleQuery->table('users')->sync(
                pivotTable:'role_users', 
                relatedKeyValue: $id, 
                relatedIds: $relatedIds, 
                foreignKey: 'user_id', 
                relatedKey:'role_id'
            );
  
            $permissionIds = $_POST['permissions'] ?? [];
  
          
              
              $userPermissionQuery->table('users')->sync(
                  pivotTable:'user_access_rights', 
                  relatedKeyValue: $id, 
                  relatedIds: $permissionIds, 
                  foreignKey: 'user_id', 
                  relatedKey:'access_right_id'
              );
  
            
           // this is for audit records....
           $AuditQuery = new Builder($db);
           $AuditQuery->table('audit_trail')->insert(data: [
            'user_id' => $login_userid,
            'action' => 'Update User Account',
            'audit_type' => USER_AUDIT,
            'role_name' => $login_roleName,
            'module' => USER_ACCOUNT_MANAGEMENT,
            'status' => 'Success',
            'description' => "$login_session updated {$userFullName} account.",
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'channel' => 'Web'
           ]);

            
            } catch (\PDOException  $e) {
             if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                echo "Duplicate entry. Please enter unique values.";
             } else {
                // Handle other PDO exceptions
                dd($e->getMessage());
                echo "Error: " . $e->getMessage();
                }
            }
          
          

        // show session alert
        if(production()) {
            echo "<script>alert('User Account updated!'); window.location='../../../pages/settings/view-users.php'</script>";
        } else {
            echo "<script>alert('User Account updated!'); window.location='../../../../pages/settings/view-users.php'</script>";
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









