<?php
require_once('../../../includes/links/session.php');
require_once('../../../includes/links/role-access-constants.php');
require_once('../../../includes/function/functions.php');
require_once('../../../includes/class/FormValidator.php');
require_once('../../../includes/class/Builder.php');
require_once('../../../includes/class/SMS.php');
require_once('../../../includes/class/Mail.php');
use PHPMailer\PHPMailer\Exception;

require_once './../../../vendor/autoload.php';

 
if (cannot(CREATE_USER_ACCOUNT)) {
  // redirect to error 403 page if user does not have access rights/permission
  production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
  return;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $password = generatePassword();
 
    $data = [
        'first_name' => inputValue($_POST['first_name']),
        'last_name' => inputValue($_POST['last_name']),
        'other_names' => inputValue($_POST['other_names']),
        'email' => inputValue($_POST['email']),
        'username' => inputValue($_POST['username']),
        'phone' => inputValue($_POST['phone']),
        'status' => ACTIVE,
        'country_code' => inputValue($_POST['country_code']),
        'userrole' => inputValue($_POST['userrole']),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'first_login' => 1,
        'role_id' => inputValue($_POST['role_id']),
        'department_id' => inputValue($_POST['department_id'])
    ];
    
    $rules = [
        'first_name' => 'required|min:3|max:255',
        'last_name' => 'required|min:3|max:255',
        'other_names' => filled('other_names') ? 'required|min:3|max:255' : '',
        'email' =>  'required|unique:users,email|email|max:255',
        'phone' => 'required|unique:users,phone',
        'userrole' => 'required',
        'status' => 'required',
        'username' => 'required|unique:users,username',
        'password' => 'required',
        'country_code' => 'required',
        'first_login' => 'required',
        'role_id' => 'required',
        'department_id' => $data['userrole'] === STAFF ? 'required' : ''
    ];

    $customAttributes = [
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'other_names' => 'Other names',
        'country_code' => 'country code',
        'role_id' => 'role',
        'userrole' => 'user type',
        'department_id' => 'department'
    ];

        $newUser = $data['first_name'] . ' ' . $data['other_names']  . ' ' . $data['last_name'] ;
    
    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

     if ($validator->validate()
    
    ) {
        
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
     
        // Proceed with further processing (e.g., saving to database)
      
            try {

                   
            // Proceed with further processing (e.g., saving to database)
              $userAccountQuery = new Builder($db);
              $userRoleQuery = new Builder($db);
              $userPermissionQuery = new Builder($db);

              
              $phone = $validatedData['phone'];
              $email = $validatedData['email'];
              $status = $validatedData['status'];
              $username = $validatedData['username'];
              $userrole = $validatedData['userrole'];
              $department = $validatedData['department_id'] ?? null;
              $textPassword = $password;

              $emailMsg  = 'Dear ' . $newUser . ', your account has been successfully created with your credential to login into the system. Please change your password when you login. Username ' . $username .  'and Password  ' . $password;

              $smsMessage  = "Dear $newUser, ";
              $smsMessage .= 'your account has been successfully created with your credential to login into the system. Please change your password when you login. ';
              $smsMessage .= " Username " . $username . " and Password  $password";

              $roleId = $validatedData['role_id'];
              $relatedIds = [$roleId];

              // if staff was selected
              // if (filled('staff_id')) {
              //   // staff exists so we will update their fields  of selected staff
              //   $staff = inputValue($_POST['staff_id']);

              //   $userAccountQuery->table('users')->where('id', $staff)->update([
              //       'status' => $status,
              //       'username' => $username,
              //       'password' => $password,
              //       'userrole' => $userrole,
              //       'department_id' => $department
              //   ]);

              //   $userId = $staff;

              // } else {
            
              // we create new user account record
                $userId = $userAccountQuery->table('users')->insert(data: [
                  'first_name' => $validatedData['first_name'],
                  'last_name' => $validatedData['last_name'],
                  'other_names' => $validatedData['other_names'],
                  'email' => $validatedData['email'],
                  'username' => $validatedData['username'],
                  'phone' => $validatedData['phone'],
                  'status' => $validatedData['status'],
                  'country_code' => $validatedData['country_code'],
                  'userrole' => $validatedData['userrole'],
                  'password' => $validatedData['password'],
                  'first_login' => $validatedData['first_login'],
                  'department_id' => $validatedData['department_id'],
              ]);
                


                // }


          
                // attach user to role

                $userRoleQuery->table('users')->sync(
                  pivotTable:'role_users', 
                  relatedKeyValue: $userId, 
                  relatedIds: $relatedIds, 
                  foreignKey: 'user_id', 
                  relatedKey:'role_id'
                );


                
              // Send an email
              try {
                $subject = SHC;

                $mail = new Mail();
                $sent = $mail->send(to: $email, subject: $subject, body: $emailMsg);


              } catch (Exception $e) {
                unset($_SESSION['id']);
                echo "<script>alert('Failed to send email.'); window.location='../../../pages/settings/view-users.php'</script>";
                return;
              }

              try {
                                
                      // send sms          
                    $sms = new SMS();
                    $sms->sendSMS(phone: $phone, message: $smsMessage);
                    
                   


              } catch (\Exception $e) {
                    unset($_SESSION['id']);
                    echo "<script>alert('Failed to send SMS'); window.location='../../../pages/settings/view-users.php'</script>";
                    return;
              }



                // this is for audit records....
                $AuditQuery = new Builder($db);
                $AuditQuery->table('audit_trail')->insert(data: [
                  'user_id' => $login_userid,
                  'action' => 'Create User Account',
                  'audit_type' => USER_AUDIT,
                  'role_name' => $login_roleName,
                  'module' => USER_ACCOUNT_MANAGEMENT,
                  'status' => 'Success',
                  'description' => "$login_session created a user account for $newUser.",
                  'ip_address' => $_SERVER['REMOTE_ADDR'],
                  'channel' => 'Web'
                ]);


            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
                } else {
               
                    // Handle other PDO exceptions
                    $_SESSION['danger'] =  "Error: " . $e->getMessage();
                }

             

            }
            

              // show session alert
                
              if(production()) {
                echo "<script>alert('User Account created!'); window.location='../../../pages/settings/view-users.php'</script>";
            } else {
                echo "<script>alert('User Account created!'); window.location='../../../../pages/settings/view-users.php'</script>";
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



  
  