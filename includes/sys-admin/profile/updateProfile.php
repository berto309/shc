<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once('../../class/Builder.php');
require_once('../../class/FormValidator.php');

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = [
        'first_name' => inputValue($_POST['first_name']),
        'last_name' => inputValue($_POST['last_name']),
        'other_names' => inputValue($_POST['other_names']),
        'phone' => inputValue($_POST['phone']),
        'email' => inputValue($_POST['email']),
        'country_code' => inputValue($_POST['country_code']),
    ];

    $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'other_names' => filled('other_names') ?  'string|max:255' : '',
        'email' => 'required|string|email|max:255',
        'country_code' => 'required',
        'phone' => 'required'
    ];
    
    $customAttributes = [
        'country_code' => 'country code',
        'other_names' => 'other names',
        'first_name' => 'first name', 
        'last_name' => 'last name'
    ];
    
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);
    
    if($validator->validate()) {
        $validatedData = $validator->getValidatedData();
        
        try {
        $queryBuilder = new Builder($db);
        $queryBuilder->table('users')->where('id', $login_userid)->update($validatedData);

         $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => "Update Account Profile",
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => USER_ACCOUNT_MANAGEMENT,
                'status' => 'Success',
                'description' => "$login_session updated profile from their account portal.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);
       
      
        echo "<script>alert('Profile updated!'); window.location='../../../pages/settings/profile.php'</script>";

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
          dd($validator->getErrors());
          // redirect back
          header ('location: '.$_SERVER['HTTP_REFERER']);
    }
    
 
	
}