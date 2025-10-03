<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once('../../class/FormValidator.php');
require_once('../../class/Date.php');
require_once('./../../../includes/class/Builder.php');


if(cannot(EDIT_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


$accNo = isset($_GET['estate']) ? $_GET['estate'] : false;
$owner = isset($_GET['owner']) ? $_GET['owner'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $estateData = [       	
        'file_no' =>  inputValue($_POST['file_no']),
        'file_type_id' =>  inputValue($_POST['file_type_id']),
        'account_status' =>  inputValue($_POST['account_status']),
        'property_type_id' =>  inputValue($_POST['property_type_id']),
        'property_use' =>  inputValue($_POST['property_use']),
        'plot_size' =>  inputValue($_POST['plot_size']),
        'property_class_id' =>  inputValue($_POST['property_class_id']),
        'contract_type_id' =>  inputValue($_POST['contract_type_id']),
        'commencement_date' =>  inputValue($_POST['commencement_date']),
        'final_payment_date' =>  inputValue($_POST['final_payment_date']),
        'keys_collect_date' =>  inputValue($_POST['keys_collect_date']),
        'purchase_date' =>  inputValue($_POST['purchase_date']),
        'purchase_price' =>  inputValue($_POST['purchase_price']),
        'lease_period' =>  inputValue($_POST['lease_period']),
        'unit_type' =>  inputValue($_POST['unit_type']),
        'apart_no' =>  inputValue($_POST['apart_no']),
        'compound_no' =>  inputValue($_POST['compound_no']) ?? null,
        'room_no' =>  inputValue($_POST['room_no']),
        'unit_no' =>  inputValue($_POST['unit_no']) ?? null, 
        'buss_cert_no' =>  inputValue($_POST['buss_cert_no']) ?? null,
    ];
    
   

    $data = $estateData;
    
    
      $rules = [
        'file_no' => 'required',
        'file_type_id' =>  'required',
        'account_status' =>  'required',
        'property_type_id' => 'required',
        'property_use' =>  'required',
        'plot_size' =>  'required',
        'property_class_id' =>  'required',
        'contract_type_id' =>  'required',
        'commencement_date' =>  'required',
        'final_payment_date' =>  'required',
        'keys_collect_date' =>  'required',
        'purchase_date' =>  'required',
        'purchase_price' =>  'required',
        'lease_period' =>  'required',
        'unit_type' =>  'required'
    ];

    $customAttributes = [
        'estate_owner_id' => 'Estate owner',
        'block_no' => 'Block number',
        'plot_no' => 'Plot number',
        'estate_code_id' => 'Estate name',
        'property_class_id' => 'Property class',
        'file_type_id' => 'File type',
        'other_names' => 'Other names',
        'phone' => 'Contact number',
        'ghana_post' => 'Ghana post',
        'parcel_no' => 'Parcel number',
        'region_id' => 'region',
        'account_status' => 'Account status',
        'street_name' =>  'Street name',
        'unit_type' =>  'Unit type',
        'apart_no' =>  'Apartment number',
        'compound_no' =>  'Compound number',
        'room_no' =>  'Room number',
        'unit_no' =>  'Unit number',
        'commencemnt_date' => 'Commencement date',
        'estate_status' =>  'Estate status',
        'final_payment_date' =>  'Final payment date',
        'keys_collect_date' =>  'Key collection date',
        'purchase_price' =>  'Purchase price',
        'buss_cert_no' =>  'Business Certificate number',
        'property_type_id' => 'Interest type'
        

    ];
   

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
    
        // Proceed with further processing (e.g., saving to database)
       
            try {
            
               
              $estateQuery = new Builder($db);           
              $estate =  $estateQuery->table('estates')->where('account_no', $accNo)->first();

            
            // get no of years , date of renewal , lease expiry_date
            $purchaseDate = $estateData['purchase_date'];
            $leasePeriod = $estateData['lease_period'];

            $currentDate = (new Date());
            $dateOfRenewal = (new Date($purchaseDate))->addYears($leasePeriod)->format('Y-m-d');
            
            $estateData['lease_renewal_date'] = $dateOfRenewal;
            $estateData['lease_expiry_date'] = $dateOfRenewal;


            // update estate owner
        
            // update estate
            $estateQuery = new Builder($db);
            $estateQuery->table('estates')->where('account_no', $accNo)->update($estateData);

                                            
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Update Estate Property Info',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => ESTATE_MANAGEMENT,
                'status' => 'Success',
                'description' => "$login_session updated estate owner property info with account number $accNo.",
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);

                // show session alert
                 echo "<script>alert('Estate Property Info Updated!'); window.location='../../../pages/estates/estates.php'</script>";
        
                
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
                notify('danger', 'Please check form for errors');
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

            }


  
}