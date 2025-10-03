<?php


require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once('../../class/FormValidator.php');
require_once('./../class/Builder.php');

if(cannot(CREATE_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $ownerData = [
        'owner_title' => inputValue($_POST['owner_title']),
        'first_name' => inputValue($_POST['first_name']),
        'last_name' => inputValue($_POST['last_name']),
        'other_names' => inputValue($_POST['other_names']),
        'email' => inputValue($_POST['email']),
        'phone' => inputValue($_POST['phone']),
        'country_code' => inputValue($_POST['country_code']),
        'ghana_post' => inputValue($_POST['ghana_post']),
        'address' => inputValue($_POST['address']),
        'country' => inputValue($_POST['country']),
        'id_type' => inputValue($_POST['id_type']),
        'id_number' => inputValue($_POST['id_number']),
        'notify_via' => inputValue($_POST['notify_via']),
        'owner_code' => uniqid()
    ];

  
    $data = $ownerData;
    
    
    $rules = [
        'owner_title' => 'required|min:3|max:50',
        'first_name' => 'required|min:3|max:255',
        'last_name' => 'required|min:3|max:255',
        'other_names' => isset($data['other_names']) ? 'required|min:3|max:255' : '',
        'email' => 'required|email',
        'phone' => 'required|unique:estate_owners,phone',
        'country_code' => 'required',
        'id_type' => 'required',
        'id_number' => 'required',
        'ghana_post' => 'required',
        'address' => 'required',
        'country' => 'required',
        'notify_via' => 'required'
        
        
    ];

    $customAttributes = [
        'owner_title' => 'title',
        'first_name' => 'First name',
        'id_type' => 'ID type',
        'id_number' => 'ID number',
        'last_name' => 'Last name',
        'other_names' => 'Other names',
        'phone' => 'Contact number',
        'ghana_post' => 'Ghana post',
        'notify_via' => 'Notify via'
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
            $db = new Builder($db);
        
            // create estate owner 
            $estateOwner =  $db->table('estate_owners')->insert($data);

           

                if (isset($_COOKIE['intendedPage'])) {
                         
                    // Set the cookie expiration date to a past time to remove it
                    setcookie('intendedPage', '', time() - 3600, '/');

                    // Unset the session variable
                    unset($_SESSION['intendedPage']);

                    echo "<script>alert('Estate Owner Created!'); window.location='../../../pages/estates/property-owners.php'</script>";
                } else {
                    
                    // show session alert
                    notify('alert', 'Estate Created!');
                    echo "<script>alert('Estate Owner Created!'); window.location='../../../pages/estates/property-owners.php'</script>";
                }
            
        
                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    notify('danger', "Duplicate entry. Please enter unique values.");
                    header('location: ' . $_SERVER['HTTP_REFERER']);
                } else {
                    // Handle other PDO exceptions
                    $msg = "Error: " . $e->getMessage();
                    notify('danger', $msg);
                    header('location: ' . $_SERVER['HTTP_REFERER']);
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