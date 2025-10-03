<?php
require_once('../../../links/session.php');
require_once '../../../links/role-access-constants.php';
require_once('../../../function/functions.php');
require_once('../../../class/FormValidator.php');
require_once('../../../class/Builder.php');

if(cannot(EDIT_BILL_RATE)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/error/403.php');
    return;

}

$id = isset($_GET['id']) ? $_GET['id'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    


try {
    $queryBuilder = new Builder($db);      
    $billingType = $queryBuilder->table('billing_types')->select('id')->where('id', $id)->firstOrFail();

} catch (Exception $e) {

    // redirect to error 404 page if record is not found.
    header ('location: ' . '../../../pages/errors/404.php');
    
}

        $data = [
            'name' => inputValue($_POST['name']),
            'code' => inputValue($_POST['code']),
            'glcode' => inputValue($_POST['glcode']),
            'fee' => inputValue($_POST['fee']),
            'frequency' => inputValue($_POST['frequency']),
            'unit_of_measure' => inputValue($_POST['unit_of_measure']),
            'default_amount' => inputValue($_POST['default_amount']),
        ];

        $rules = [
            'name' => "required|min:3|max:255,unique:billing_types,$id",
            'code' => 'required|min:3|max:255',
            'glcode' => 'required|min:3|max:50',
            'fee' => 'required',
            'frequency' => 'required',
            'unit_of_measure' => 'required',
            'default_amount' => '',
        ];

        $customAttributes = [
            'name' => 'BillingName',
            'glcode' => 'GL code',
            'unit_of_measure' => 'Unit of measure',
            'default_amount' => 'Default amount'
        ];

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
       
        // Proceed with further processing (e.g., saving to database)
 
            try {
        
            // Perform db operation
            $btypeQuery = new Builder($db);
           
            // update billing type
            $btypeQuery->table('billing_types')->where('id', $id)->update($data);

                           
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Update Bill Rate',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => SYSTEM_CONFIG,
                'status' => 'Success',
                'description' => "$login_session updated bill rate",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);


            echo "<script>alert('Bill rate updated!'); window.location='../../../../pages/settings/bill-rates.php'</script>";
                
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