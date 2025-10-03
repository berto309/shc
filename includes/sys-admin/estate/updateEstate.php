<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once('./../../../includes/links/connection.php');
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
        'estate_code_id' =>  inputValue($_POST['estate_code_id']),
        'region_id' =>  inputValue($_POST['region_id']),
        'street_number' =>  inputValue($_POST['street_number']),
        'file_no' =>  inputValue($_POST['file_no']),
        'account_status' =>  inputValue($_POST['account_status']),
        'file_type_id' =>  inputValue($_POST['file_type_id']),
        'house_no' =>  inputValue($_POST['house_no']),
        'estate_gh_post' =>  inputValue($_POST['estate_gh_post']),
        'block_no' =>  inputValue($_POST['block_no']),
        'plot_no' =>  inputValue($_POST['plot_no']),
        // 'parcel_no' =>  inputValue($_POST['parcel_no']),
        'estate_address' =>  inputValue($_POST['estate_address']),
         'street_name' =>  inputValue($_POST['street_name']),
        'unit_type' =>  inputValue($_POST['unit_type']),
        'apart_no' =>  inputValue($_POST['apart_no']),
        'compound_no' =>  inputValue($_POST['compound_no']),
        'room_no' =>  inputValue($_POST['room_no']),
        'unit_no' =>  inputValue($_POST['unit_no']) ?? null, 
        'commencement_date' =>  inputValue($_POST['commencement_date']),
        'final_payment_date' =>  inputValue($_POST['final_payment_date']),
        'keys_collect_date' =>  inputValue($_POST['keys_collect_date']),
        'purchase_price' =>  inputValue($_POST['purchase_price']),
        'buss_cert_no' =>  inputValue($_POST['buss_cert_no']),
        'property_type_id' =>  inputValue($_POST['property_type_id']),
        'contract_type_id' =>  inputValue($_POST['contract_type_id']),
        // 'property_category_id' =>  inputValue($_POST['property_category_id']),
        'purchase_date' =>  inputValue($_POST['purchase_date']),
        // 'lease_renewal_date' =>  inputValue($_POST['lease_renewal_date']),
        // 'property_img_path' => inputValue($_POST['property_img_path']),
        // 'document_file_path' => inputValue($_POST['document_file_path']),
        'lease_period' =>  inputValue($_POST['lease_period']),
        'plot_size' =>  inputValue($_POST['plot_size']),
        'property_class_id' =>  inputValue($_POST['property_class_id']),
        // 'number_of_years' =>  inputValue($_POST['number_of_years']),
        // 'rate' =>  inputValue($_POST['rate'])
    ];
    
      $ownerData = [
        'first_name' => inputValue($_POST['first_name']),
        'last_name' => inputValue($_POST['last_name']),
        'other_names' => inputValue($_POST['other_names']),
        'email' => inputValue($_POST['email']),
        'phone' => inputValue($_POST['phone']),
        'country_code' => inputValue($_POST['country_code']),
        'id_type' => inputValue($_POST['id_type']),
        'id_number' => inputValue($_POST['id_number']),
        'ghana_post' => inputValue($_POST['ghana_post']),
        'address' =>  inputValue($_POST['address']),
        'country' =>  inputValue($_POST['country']),
        'notify_via' =>  inputValue($_POST['notify_via'])
    ];

    $data = $estateData;
    
    
      $rules = [
        'block_no' => 'required',
        'plot_no' => 'required',
        'region_id' => 'required',
        'account_status' => 'required',
        'unit_type' => 'required',
        'estate_gh_post' => '',
        'ghana_post' => ''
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

            // property image upload 
            if (isset($_FILES['property_img_path']) && $_FILES['property_img_path']['error'] === UPLOAD_ERR_OK) {
                
                $uploadDir = __DIR__ .'../../../../media/estates/';
                
                // check if estate has existing image? we update
                if ($estate) {
                    if ($estate['property_img_path']) {
                        $oldPropertyImgPath = $uploadDir. $estate['property_img_path'];

                        // if file exist remove old image
                        if (file_exists($oldPropertyImgPath)) {
                            unlink($oldPropertyImgPath);
                        }
                    }
                }

                if (!file_exists($uploadDir)) {
                    mkdir(directory:$uploadDir, recursive:true);
                }

                $fileTmpPath = $_FILES['property_img_path']['tmp_name'];
                $fileName = basename($_FILES['property_img_path']['name']);
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newPropertyFileName = uniqid('estate_', true) . '.' . $fileExtension;
                $destPath = $uploadDir . $newPropertyFileName;
                  
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // File uploaded successfully, save record to the database
                    // $data['property_img_path'] = $newPropertyFileName;
                    $estateData['property_img_path'] = $newPropertyFileName;
                } else {
                    $_SESSION['errors']['property_img_path'][] = "Failed to move uploaded file.";

                    // redirect back
                    header ('location: '.$_SERVER['HTTP_REFERER']);
                }
            }
           
           
            // document image upload 

            if (isset($_FILES['document_file_path']) && $_FILES['document_file_path']['error'] === UPLOAD_ERR_OK) {
                
                $uploadDir = __DIR__ .'../../../../media/estates/';

                // check if estate has existing files then we update them
                if ($estate) {
                    if ($estate['document_file_path']) {
                        $oldDocumentFilePath = $uploadDir. $estate['document_file_path'];

                        // if file exist remove old document
                        if (file_exists($oldDocumentFilePath)) {
                            unlink($oldDocumentFilePath);
                        }
                    }
                }

                if (!file_exists($uploadDir)) {
                    mkdir(directory:$uploadDir, recursive:true);
                }

                $fileTmpPath = $_FILES['document_file_path']['tmp_name'];
                $fileName = basename($_FILES['document_file_path']['name']);
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newDocumentFileName = uniqid('estdocs_', true) . '.' . $fileExtension;
                $destPath = $uploadDir . $newDocumentFileName;
                  
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // File uploaded successfully, save record to the database
                    $estateData['document_file_path'] = $newDocumentFileName;
                } else {
                    $_SESSION['errors']['document_file_path'][] = "Failed to move uploaded file.";

                    // redirect back
                    header ('location: '.$_SERVER['HTTP_REFERER']);
                }
            }
           
           

                // Perform db operation
            $query = new Builder($db);  
         
            // Generating estate account no
            // $code = $db->table('estate_codes')->where('id', inputValue($_POST['estate_code_id']))->select('code')->firstOrFail();
              
            // $estateCode = $code['code'];
            // $houseType = null;
            // $houseNo = $estateData['house_no'];
            // $sequenceNo = $estate['id'];
            // $estateAccNo = $estateCode . $houseType . $houseNo . $sequenceNo;
            // $estateData['account_no'] = $estateAccNo;
            
            // Generating estate account no eg. SHC-ASHKWA11G
            // $code = $query->table('estate_codes')->where('id', inputValue($_POST['estate_code_id']))->select('code')->firstOrFail();

            // $regQuery = new Builder($db);
            // $region = $regQuery->table('regions')->where('id', inputValue($_POST['region_id']))->select('code')->firstOrFail();
       
            // $estateCode = $code['code'];
            // $plotNo = inputValue($_POST['plot_no']);
            // $blockNo = inputValue($_POST['block_no']);
            // $houseType = null;
            // $houseNo = $estateData['house_no'];
            // // $sequenceNo = $query->table('estates')->count() + 1;
            // $estateAccNo =  'SHC-' . $region['code'] . $estateCode . $plotNo . $blockNo;
            // $estateData['account_no'] = $estateAccNo;
            
            
            // get no of years , date of renewal , lease expiry_date
            $purchaseDate = $estateData['purchase_date'];
            $leasePeriod = $estateData['lease_period'];

            $currentDate = (new Date());
            $dateOfRenewal = (new Date($purchaseDate))->addYears($leasePeriod)->format('Y-m-d');
            
            $estateData['lease_renewal_date'] = $dateOfRenewal;
            $estateData['lease_expiry_date'] = $dateOfRenewal;


            // update estate owner
            $ownerQuery = new Builder($db);
            $ownerQuery->table('estate_owners')->where('id', $owner)->update($ownerData);
            
            // update estate
            $estateQuery = new Builder($db);
            $estateQuery->table('estates')->where('account_no', $accNo)->update($estateData);

            
                // show session alert
            
                
                 echo "<script>alert('Estate Updated!'); window.location='../../../pages/estates/estates.php'</script>";
        
                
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