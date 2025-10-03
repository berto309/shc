<?php
require_once('./../../links/session.php');
require_once('./../../links/role-access-constants.php');
require_once('./../../function/functions.php');
require_once('./../../class/FormValidator.php');
require_once('./../../class/Builder.php');



if(cannot(CREATE_MESSAGE_TEMPLATES))  {
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $templateData = [
        'template_name' => inputValue($_POST['template_name']),
        'template_text' => inputValue($_POST['template_text']),
    ];

    
    $rules = [
        'template_name' => 'required|max:255|unique:msg_templates,template_name',
        'template_text' => 'required|max:300',  
    ];

    $customAttributes = [
        'template_name' => 'template name',
        'template_text' => 'content'
    ];

    // Create validator instance
    $validator = new FormValidator(data: $templateData, rules: $rules);

      // // Validate data
      if ($validator->validate()) {
        
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
       
        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
                $templateQuery = new Builder($db); 

                // create message template
                $templateQuery->table('msg_templates')->insert($validatedData);

                  
                $AuditQuery = new Builder($db);
                $AuditQuery->table('audit_trail')->insert(data: [
                    'user_id' => $login_userid,
                    'action' => 'Create Message Template',
                    'audit_type' => USER_AUDIT,
                    'role_name' => $login_roleName,
                    'module' => USER_ACCOUNT_MANAGEMENT,
                    'status' => 'Success',
                    'description' => "$login_session created message template: {$validatedData['template_name']}",
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    'channel' => 'Web'
                ]);
         
                
                echo "<script>alert('Message Template Created!'); window.location='../../../pages/settings/message-templates.php'</script>";
        
                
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
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

        }


  
}

function checkIfTemplateContainsAtLeastOnePlaceholder(string $templateText, $validator) {

    if (!preg_match('/\{[a-zA-Z0-9_]+\}/', $templateText)) {
        throw new Exception("Template text must contain at least one placeholder in the format {placeholder}.");

        $msg = "Template text must contain at least one placeholder in the format {placeholder}.";
        $validator->addCustomError(field: 'template_text', message: $msg);

       return false;

    }

       return true;
}
