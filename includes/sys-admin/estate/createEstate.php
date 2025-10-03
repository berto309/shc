<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../links/config.php');
require_once('../../function/functions.php');
require_once('../../class/FormValidator.php');
require_once('../../class/Date.php');
require_once('./../../../includes/class/Builder.php');
require_once('../../../includes/class/SMS.php');
require_once('../../../includes/class/Mail.php');
use PHPMailer\PHPMailer\Exception;
require_once './../../../vendor/autoload.php';



if(cannot(CREATE_ESTATE_PROPERTY)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $ownerData = [
    'owner_title' => inputValue($_POST['owner_title']) !== 'Others' ? inputValue($_POST['owner_title']) :  inputValue($_POST['other_title']),
    'first_name' => inputValue($_POST['first_name']),
    'last_name' => inputValue($_POST['last_name']),
    'other_names' => inputValue($_POST['other_names']),
    'email' => inputValue($_POST['email']),
    'phone' => inputValue($_POST['phone']),
    'id_type' => $_POST['id_type'],
    'id_number' => $_POST['id_number'],
    'country_code' => inputValue($_POST['country_code']),
    'ghana_post' => inputValue($_POST['ghana_post']),
    'country' => inputValue($_POST['country']),
    'address' => inputValue($_POST['address']),
    'owner_wallet' => 0.00,
    'notify_via' => inputValue($_POST['notify_via'])
    ];
    
    $ownerDataExist = [
    'owner_title' => inputValue($_POST['owner_title']) !== 'Others' ? inputValue($_POST['owner_title']) :  inputValue($_POST['other_title']),
    'first_name' => inputValue($_POST['first_name']),
    'last_name' => inputValue($_POST['last_name']),
    'other_names' => inputValue($_POST['other_names']),
    'email' => inputValue($_POST['email']),
    'phone' => inputValue($_POST['phone']),
    'id_type' => $_POST['id_type'],
    'id_number' => $_POST['id_number'],
    'country_code' => inputValue($_POST['country_code']),
    'ghana_post' => inputValue($_POST['ghana_post']),
    'country' => inputValue($_POST['country']),
    'address' => inputValue($_POST['address']),
    'notify_via' => inputValue($_POST['notify_via'])
    ];

    $estateData = [         
        'estate_owner_id' => inputValue($_POST['estate_owner_id']),
        'estate_code_id' => inputValue($_POST['estate_code_id']),
        'region_id' =>  inputValue($_POST['region_id']),
        'street_number' =>  inputValue($_POST['street_number']),
        'file_no' =>  inputValue($_POST['file_no']),
        'account_status' =>  'Pending',
        'file_type_id' =>  inputValue($_POST['file_type_id']),
        'street_name' =>  inputValue($_POST['street_name']),
        'unit_type' =>  inputValue($_POST['unit_type']),
        'apart_no' =>  inputValue($_POST['apart_no']),
        'compound_no' =>  inputValue($_POST['compound_no']),
        'room_no' =>  inputValue($_POST['room_no']),
        'unit_no' =>  inputValue($_POST['unit_no']),
        'commencement_date' =>  inputValue($_POST['commencement_date']),
        'final_payment_date' =>  inputValue($_POST['final_payment_date']),
        'keys_collect_date' =>  inputValue($_POST['keys_collect_date']),
        'purchase_price' =>  inputValue($_POST['purchase_price']),
        'buss_cert_no' =>  inputValue($_POST['buss_cert_no']),
        'house_no' =>  inputValue($_POST['house_no']),
        'estate_gh_post' =>  inputValue($_POST['estate_gh_post']),
        'block_no' =>  inputValue($_POST['block_no']),
        'plot_no' =>  inputValue($_POST['plot_no']),
        // 'parcel_no' =>  inputValue($_POST['parcel_no']),
        'estate_address' =>  inputValue($_POST['estate_address']),
        'property_use' =>  inputValue($_POST['property_use']),
        'property_type_id' =>  inputValue($_POST['property_type_id']),
        'contract_type_id' =>  inputValue($_POST['contract_type_id']),
        // 'property_category_id' =>  inputValue($_POST['property_category_id']),
        'purchase_date' =>  inputValue($_POST['purchase_date']),
        // 'property_img_path' => inputValue($_POST['property_img_path']),
        // 'document_file_path' => inputValue($_POST['document_file_path']),
        'lease_period' =>  inputValue($_POST['lease_period']),
        'plot_size' =>  inputValue($_POST['plot_size']),
        'property_class_id' =>  inputValue($_POST['property_class_id']),
        'user_id' => $login_userid
        // 'rate' =>  inputValue($_POST['rate'])
    ];

    $estName = inputValue($_POST['estate_name']);
   
    $ownerExists = filled('estate_owner_id');

    if ($ownerExists) {
        $estateData['estate_owner_id'] = inputValue($_POST['estate_owner_id']);
    }

    $data = array_merge($ownerDataExist, $estateData);
    
    $rules = [
        'estate_code_id' => 'required',
        'region_id' => 'required',
        'block_no' => 'required',
        'plot_no' => 'required',
        'owner_title' => 'required|max:50',
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'other_names' => '',
        'email' => "required",
        'phone' => "required",
        'ghana_post' => '',
        'estate_gh_post' => '',
        'address' => 'required',
        'country' =>  'required',
        'country_code' => 'required|max:3',
        'account_status' => 'required',
        'unit_type' => 'required',
        'id_type' => '',
        'id_number' => '',
        
    ];

    function estateExistsRule() {

    }

    $customAttributes = [
        'estate_owner_id' => 'Estate owner',
        'block_no' => 'Block number',
        'plot_no' => 'Plot number',
        'region_id' => 'Region',
        'estate_code_id' => 'Estate name',
        'property_class_id' => 'Property class',
        'file_type_id' => 'File type',
        'other_names' => 'Other names',
        'phone' => 'Contact number',
        'ghana_post' => 'Ghana post',
        'owner_title' => 'title',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'other_names' => 'Other names',
        'account_status' => 'Account status',
        'buss_cert_no' => 'Business Cert Number',
        'final_payment_date' => 'final payment date',
        'keys_collect_date' => 'keys collect date',
        'purchase_price' => 'purchase price',
        'unit_no' => 'Unit Number/Flat number',
        'unit_type' => 'Unit Type/Property Category',
        'id_type' => 'ID Type',
        'id_number' => 'ID Number',
        'country_code' => 'country code'
    ];

    $customMessages = [
        'country_code' => [
            'required' => 'Please select phone country flag'
        ]
    ];
    
    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes, messages: $customMessages);

      // // Validate data
      if ($validator->validate()) {
        // Validation passed, access validated data
        $validatedData = $validator->getValidatedData();
        
       
        
        try {
            $emailTempQuery = new Builder($db);
            $emailTempMsg = $emailTempQuery->table('msg_templates')->where('template_name', CREATE_ESTATE_EMAIL)->select('template_text')->firstOrFail();
            
            $emailTemplate = $emailTempMsg['template_text'];
            
        } catch (\Exception $e) {

            echo "<script>alert('Create Estate Email Message template not found!'); window.location='../../../pages/estates/estates.php'</script>";
            return;
        }
             
          
        try {
            $smsTempQuery = new Builder($db);
            $smsTempMsg = $smsTempQuery->table('msg_templates')->where('template_name', CREATE_ESTATE_SMS)->select('template_text')->firstOrFail();
            
            $smsTemplate = $smsTempMsg['template_text'];
            
        } catch (\Exception $e) {

            echo "<script>alert('Create Estate SMS Message template not found!'); window.location='../../../pages/estates/estates.php'</script>";
            return;
        }
                
        // Proceed with further processing (e.g., saving to database)
            try {
                    // Perform db operation
                $query = new Builder($db);
                
                $rid=inputValue($_POST['region_id']);
                $ecid=inputValue($_POST['estate_code_id']);

                $codesql = "SELECT e.*, r.*, ec.*, r.code as rcode, ec.code as eccode, e.id as eid
                                FROM estates AS e
                                JOIN estate_codes AS ec
                                ON e.estate_code_id=ec.id
                                JOIN regions AS r
                                ON e.region_id=r.id
                                WHERE r.id='$rid' AND ec.id='$ecid'
                                ORDER BY e.id DESC LIMIT 1";

                $coderids = "SELECT * FROM regions WHERE id='$rid'";
                $codeecids = "SELECT * FROM estate_codes WHERE id='$ecid'";

                $coderesults =  mysqli_query($conn, $codesql);
                $codeidresults =  mysqli_query($conn, $coderids);
                $codeecresults =  mysqli_query($conn, $codeecids);

                $codedetails = mysqli_fetch_assoc($coderesults);
                $codeiddetails = mysqli_fetch_assoc($codeidresults);
                $codeecdetails = mysqli_fetch_assoc($codeecresults);

                $codenum = mysqli_num_rows($coderesults);

                if ($codenum > 0) {
                    // code...
                    $checkcode1 = 'SHC-'.$codedetails['rcode'].$codedetails['eccode'];
                    $checkcode2 = trim($codedetails['account_no'], $checkcode1);
                    $checkcode0 = (int) $checkcode2 + 1;
                    $sequenceNo = (int) $checkcode2 + 1;
                    $region_code = $codedetails['rcode'];
                    $estate_code = $codedetails['eccode'];

                    $estateAccNo =  'SHC-' . $region_code . $estate_code . sprintf('%04d', $checkcode0);
                    $estateData['account_no'] = $estateAccNo;
                } else {
                    // code...
                    $region_code = $codeiddetails['code'];
                    $estate_code = $codeecdetails['code'];

                    $estateAccNo =  'SHC-' . $region_code . $estate_code . '0001';
                    $estateData['account_no'] = $estateAccNo;
                }
                   
                
                // get no of years , date of renewal , lease expiry_date
                $purchaseDate = $estateData['purchase_date'];
                $leasePeriod = $estateData['lease_period'];

                $currentDate = (new Date());
                $dateOfRenewal = (new Date($purchaseDate))->addYears($leasePeriod)->format('Y-m-d');
                
                $estateData['lease_renewal_date'] = $dateOfRenewal;
                $estateData['lease_expiry_date'] = $dateOfRenewal;
                
                if ($ownerExists) {      
                    
                  // update with incoming data
                  $existOwnerQuery = new Builder($db);
                  $existOwnId = $_POST['estate_owner_id'];
                  $existOwnerQuery->table('estate_owners')->where('id', $existOwnId)->update($ownerData);

                    // then we create only estate records for owner
                  $estId =  $query->table('estates')->insert($estateData);

                } else {
                
                    $q = new Builder($db);

                    $uniqueId = uniqid();
                    $ownerData['owner_code'] = $uniqueId;

                    // then we create owner with uniqid
                    $id = $q->table('estate_owners')->insert($ownerData);
                    
                    // Audit trail for creating new estate owner
                    $q->table('audit_trail')->insert(data: [
                        'user_id' => $login_userid,
                        'action' => 'Creation',
                        'audit_type' => 'TransactionAudit',
                        'module' => 'Estate Management',
                        'status' => 'Success',
                        'description' => 'A estate owner successfully created with a code - '.$uniqueId.' by '.$login_firstName.' '.$login_otherNames.' '.$login_lastName.' .',
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'channel' => 'Web'
                    ]);
                 
                    // then we create estate records
                    
                    $estateOwner = $q->table('estate_owners')->where('owner_code', $uniqueId)->select('id')->firstOrFail();
                    
                    $estateData['estate_owner_id'] = $estateOwner['id'];
                    // $estateData['estate_owner_id'] = $id;
                    $estId =  $q->table('estates')->insert($estateData);

                }
                
                    // property image upload 
                    

                         if (isset($_FILES['property_img_path']) && $_FILES['property_img_path']['error'] === UPLOAD_ERR_OK) {
                          
                            try {
                               
                                $file = getFileData('property_img_path');
                                $fileInfo = upload(file: $file, modelType: 'properties', modelId: $estId, collectionName: PROPERTY_IMAGES);
                            
                                $mediaQuery = new Builder($db);
                                $mediaQuery->table('media')->insert(data: $fileInfo);
                                
                            } catch (\Exception $e) {

                                $msg =  "Error: " . $e->getMessage();
                                notify('danger', $msg);
                                header ('location: '.$_SERVER['HTTP_REFERER']);
                            }
                        }                    
                    
                        // document image upload 
        
                        if (isset($_FILES['document_file_path']) && $_FILES['document_file_path']['error'] === UPLOAD_ERR_OK) {
                          
                            try {
                                
                                $file = getFileData('document_file_path');
                                $fileInfo = upload(file: $file, modelType: 'properties', modelId: $estId, collectionName: PROPERTY_DOCS);
                                $mediaQuery = new Builder($db);
                                $mediaQuery->table('media')->insert(data: $fileInfo);
                               
                            } catch (\Exception $e) {

                                $msg =  "Error: " . $e->getMessage();
                                notify('danger', $msg);
                                header ('location: '.$_SERVER['HTTP_REFERER']);
                            }
                        }
                        
                 // Send SMS to Client                
                $client = $_POST['owner_title'] . ' ' .$ownerData['first_name'] . ' '. $ownerData['last_name'];
                $msg = 'Dear '. $client.',  congratulations! Estate with Account Number '.$estateAccNo.' Created. At SHC we are here to serve you better. Thank You.';
                $email = $ownerData['email'];
                $phone = $ownerData['phone'];
                
                            // Send an email
              try {
                $subject = 'SHC Portal';
                
                $mail = new Mail();
                
                $mailTempData = [
                    'customer' => $client,
                    'estate' => $estName,
                    'account' => $estateAccNo
                ];

               $mailMsg = replaceTemplatePlaceholders($mailTempData, $emailTemplate);
                $sent = $mail->send(to: $email, subject: $subject, body: $mailMsg);
                

              } catch (Exception $e) {
                
                echo "<script>alert('Failed to send email.'); window.location='../../../pages/estates/estates.php'</script>";
              }

              // Send sms
              try {
                            
                // send sms 
                $client = $_POST['owner_title'] . ' ' .  $ownerData['first_name'] . ' '. $ownerData['last_name'];
                // $msg = 'Dear '. $client.',  congratulations! Estate with Account Number '.$estateAccNo.' Created. At SHC we are here to serve you better. Thank You.';
                
                $smsTempData = [
                    'estate' => $estName,
                    'account' => $estateAccNo
                ];
                
                $msg = replaceTemplatePlaceholders($smsTempData, $smsTemplate);
                $email = $ownerData['email'];
                $phone = $ownerData['phone'];
                $key = "secret key";
                $title = SHC;

                $url = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$msg&sender_id=$title";
    
                $response = file_get_contents($url);
                // $sms = new SMS();
                // $smsTempData = [
                //     'estate' => $estName,
                //     'account' => $estateAccNo
                // ];

                // $smsMsg = replaceTemplatePlaceholders($smsTempData, $smsTemplate);
                // $sms->sendSMS(phone: $phone, message: $smsMsg, title: SHC);
                
               
            } catch (\Exception $e) {
                unset($_SESSION['id']);
                echo "<script>alert('Failed to send SMS'); window.location='../../../pages/estates/property-owners.php'</script>";
            }
                 
          
          
                  
                // show session alert

            
                // show session alert
                // notify('alert', 'Estated Created!');
                
                // header ('location: '. '../../../pages/admin/estates.php');

                 // this is input of audit records
                 $AuditQuery = new Builder($db);
                 $AuditQuery->table('audit_trail')->insert(data: [
                        'user_id' => $login_userid,
                        'action' => 'Create Estate',
                        'audit_type' => USER_AUDIT,
                        'module' => ESTATE_MANAGEMENT,
                        'channel' => 'Web',
                        'role_name' => $login_roleName,
                        'status' => 'Success',
                        'description' => "$login_session created an estate with an account number $estateAccNo was created successfully. Message Sent: $msg",
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                    ]);

                echo "<script>alert('Estate with Account Number $estateAccNo Created!'); window.location='../../../pages/estates/estates.php'</script>";
                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    notify('danger', "Duplicate entry. Please enter unique values.");
                    dd('Duplicate items. Please enter unique values');
                } else {
                    // Handle other PDO exceptions
                    $msg =   "Error: " . $e->getMessage();
                    dd($msg);
                    notify('danger', $msg);
                } 

            }
                            
            } else {
                    // this is for audit records....
                    $AuditQuery = new Builder($db);
                    $AuditQuery->table('audit_trail')->insert(data: [
                        'user_id' => $login_userid,
                        'action' => 'Creation',
                        'audit_type' => USER_AUDIT,
                        'module' => ESTATE_MANAGEMENT,
                        'status' => 'Failed',
                        'description' => 'User tried creating an estate.',
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'channel' => 'Web'
                    ]);

                // set old data to retrieve later if validation fails 
                // setOldInput($_POST);
                // dd($validator->getErrors());
                // Validation failed, show errors in HTML form page
                $_SESSION['errors'] = $validator->getErrors();

                notify('danger', 'Please check forms for errors');
                // dd($validator->getErrors());
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

            } 
}