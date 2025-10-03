<?php
require_once '../../../includes/links/session.php';
require_once '../../../includes/links/role-access-constants.php';
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/class/Mail.php';
require_once '../../../includes/class/SMS.php';
require_once '../../../includes/class/FormValidator.php';
require_once '../../../includes/function/functions.php';

if(cannot(CREATE_ONETIME_BILL)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
     

    $clientId = isset($_POST['estate_owner_id']) ? $_POST['estate_owner_id'] : false;;
    $estateId = isset($_POST['estate_id']) ? $_POST['estate_id'] : false;;
    $billToGenerate = [];
    
    


  
    $year = inputValue($_POST['year']);

    if ((int) $year > date('Y')) {
      
        echo "<script>alert('Bill can not be generated for this year'); window.location='../../../pages/billings/onetime-bill-generation.php'</script>";
         return;
     }


     
     $data = [
        'owner_title' => inputValue($_POST['owner_title']) !== 'Others' ? inputValue($_POST['owner_title']) :  inputValue($_POST['other_title']),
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
        'estate_owner_id' => $_POST['estate_owner_id'] ?? null,
        'estate_id' => $_POST['estate_id'] ?? null,
        'year' => inputValue($_POST['year'])
    ];

   

    $rules = [
        'owner_title' => 'required',
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'other_names' => '',
        'email' => "required",
        'phone' =>  "required",
        'id_type' => filled('id_type') ? "required" : '',
        'id_number' =>  filled('id_number') ? "required" : '',
        'country_code' =>  "required|max:3",
        'ghana_post' => "required",
        'country' => "required",
        'address' => "required",
        'notify_via' => "required",
        'estate_owner_id' => ownerExists() ? 'required' : '',
        'estate_id' => ownerExists() ? 'required' : '',
        'year' => 'required'
    ];

    $customAttributes = [
        'owner_title' => 'Title',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'other_names' => 'Other names',
        'bill_type' => 'Bill type',
        'notify_via' => 'Notify via',
        'country_code' => 'country code',
        'id_type' => 'ID type',
        'id_number' => 'ID Number',
        'estate_owner_id' => 'Estate owner',
        'estate_id' => 'Estate Account number',
        'year' => 'Bill Year',

    ];

      $customMessages = [
        'country_code' => [
            'required' => 'Please select phone country flag'
        ]
    ];
    
    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes, messages: $customMessages);

     if ($validator->validate()) {
        
        $validatedData = $validator->getValidatedData();
        try {
   // Proceed with further processing (e.g., saving to database)
   
            // Perform db operation
        $oneTimeQuery = new Builder($db);
        $billTypeQuery = new Builder($db);
        $findOwnerQuery = new Builder($db);
          

        $billGenQuery = new Builder($db);
        $billCount = $billGenQuery->table('billings')->count();
        $newSerial = $billCount + 1;

        $allBills = $_SESSION['all_bills'] ?? [];

        if($allBills === []) {
            echo "<script>alert('No bills selected to generate'); window.location='../../../pages/billings/create-onetime-bill.php'</script>";
            return;
        }
        
        $msg = '';
        $audMsg = '';
        $addMsg = '';

        $totalBillAmount = array_reduce($allBills, function($carry, $bill){
            return $carry + $bill['bill_amount'] ?? 0;
        }, 0);

        $foundEstate = [];

        if(ownerExists()) {
         
            $findOwnerQuery = new Builder($db);
            $estateQuery = new Builder($db);
            $estateOwner = $findOwnerQuery->table('estate_owners')->where('id', $clientId)->select(['id', 'phone', 'CONCAT(owner_title, " " , first_name, " " , other_names, " ",  last_name) as client'])->firstOrFail();
            $foundEstate = $estateQuery->table('estates')->where('id', $estateId)->select(['id', 'account_no'])->firstOrFail();

            // update with incoming data
            $existOwnerQuery = new Builder($db);
            $existOwnerQuery->table('estate_owners')->where('id', $clientId)->update([
                'owner_title' => $validatedData['owner_title'],
                'first_name' => $validatedData['first_name'],
                'last_name' => $validatedData['last_name'],
                'other_names' => $validatedData['other_names'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'country_code' => $validatedData['country_code'],
                'ghana_post' => $validatedData['ghana_post'],
                'address' => $validatedData['address'],
                'country' => $validatedData['country'],
                'id_type' => $validatedData['id_type'],
                'id_number' => $validatedData['id_number'],
                'notify_via' => $validatedData['notify_via']
            ]);

            $billToGenerate = configureBills(bills: $allBills, newSerial: $newSerial, login_userid: $login_userid);
            

            foreach($billToGenerate as $bill) {
               $msg .= $bill['bill_type'] . ' ' . $bill['bill_year'] . ' with amount GHS ' . number_format($bill['bill_amount'], 2);
            }

             $msg .= '. Total Amount GHS '. number_format($totalBillAmount,2) . '. ';

            $oneTimeQuery->table('billings')->bulkInsert($billToGenerate);

        } else {
            
            $uniqId = uniqid();

            $ownerData = [
                'owner_title' => $validatedData['owner_title'],
                'first_name' => $validatedData['first_name'],
                'last_name' => $validatedData['last_name'],
                'other_names' => $validatedData['other_names'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'country_code' => $validatedData['country_code'],
                'ghana_post' => $validatedData['ghana_post'],
                'address' => $validatedData['address'],
                'country' => $validatedData['country'],
                'id_type' => $validatedData['id_type'],
                'id_number' => $validatedData['id_number'],
                'notify_via' => $validatedData['notify_via'],
                'owner_code' => $uniqId
            ];

            

            $estateOwnerQuery = new Builder($db);
          

            $estateOwner = $estateOwnerQuery->table('estate_owners')->insert($ownerData);
            $owner = $findOwnerQuery->table('estate_owners')->where('owner_code', $uniqId)->select('id')->firstOrFail();
           
            $ownerFullName = $ownerData['owner_title'] . ' ' . $ownerData['first_name'] . ' ' . $ownerData['other_names'] . ' ' . $ownerData['last_name'];
            $estateOwnerId = $owner['id'];

            $billToGenerate = configureBills(bills: $allBills, newSerial: $newSerial, login_userid: $login_userid, newOwnerId: $estateOwnerId);

            foreach($billToGenerate as $bill) {
               $msg .= $bill['bill_type'] . ' ' . $bill['bill_year'] . ' with amount GHS ' . number_format($bill['bill_amount'], 2);
            }

             $msg .= '. Total Amount GHS '. number_format($totalBillAmount,2) . '. ';

            $oneTimeQuery->table('billings')->bulkInsert($billToGenerate);

        }
        
              
            

        $userTitle = $validatedData['owner_title'];
        $firstName = $validatedData['first_name'];
        $otherNames = $validatedData['other_names'];
        $lastName = $validatedData['last_name'];
        $email = $validatedData['email'];
        $phone = $validatedData['phone'];
        $notifyVia = $validatedData['notify_via'];
   

        $fullName = "{$userTitle} {$firstName} {$otherNames} {$lastName}";

        $message = "Dear $fullName, ";

        if($foundEstate !== []) {
           $addMsg .= "Bills generated for estate property " . $foundEstate['account_no'] . " to be paid for.";
           $audMsg .= $addMsg;

        } else {
            $addMsg .= "Bills generated to be paid for.";
            $audMsg .= $addMsg;
            
        }

        $message .= $addMsg;
        $message .= $msg;

        if ($notifyVia === EMAIL) {

            
            // Send an email
            try {
              $subject = SHC;

              $mail = new Mail();
              $sent = $mail->send(to: $email, subject: $subject, body: $message);

              if($sent) {    
                  unset($_SESSION['id']);
                
  
              }
      
            } catch (Exception $e) {
              unset($_SESSION['id']);
              echo "<script>alert('Failed to send email.'); window.location='../../../pages/billings/create-onetime-bill.php'</script>";
              return;
            }

      
 } else if($notifyVia === SMS) {
     
      try {
                          
          // send sms          
          $sms = new SMS();
          $sms->sendSMS(phone: $phone, message: $message);
          
          unset($_SESSION['id']);
       

      } catch (\Exception $e) {
          unset($_SESSION['id']);
          echo "<script>alert('Failed to send SMS'); window.location='../../../pages/billings/create-onetime-bill.php'</script>";
          return;
      }

 } else {

     
            // Send an email
            try {
              $subject = SHC;

              $mail = new Mail();
              $sent = $mail->send(to: $email, subject: $subject, body: $message);

      
            } catch (Exception $e) {
              unset($_SESSION['id']);
              echo "<script>alert('Failed to send email.'); window.location='../../../pages/billings/create-onetime-bill.php'</script>";
              return;
            }

            try {
                          
              // send sms          
              $sms = new SMS();
              $sms->sendSMS(phone: $phone, message: $message);
              
              unset($_SESSION['id']);
      
  
          } catch (\Exception $e) {
              unset($_SESSION['id']);
              echo "<script>alert('Failed to send SMS'); window.location='../../../pages/billings/create-onetime-bill.php'</script>";
              return;
          }
 }


            $auditMsg = "$login_session created onetime bill for $fullName.";
            $auditMsg .= $msg;
            $auditMsg .= $addMsg;

            
            $AuditQuery = new Builder($db);
            $AuditQuery->table('audit_trail')->insert(data: [
                'user_id' => $login_userid,
                'action' => 'Create Onetime Bill',
                'audit_type' => USER_AUDIT,
                'role_name' => $login_roleName,
                'module' => BILLING_MANAGEMENT,
                'status' => 'Success',
                'description' => $auditMsg,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'channel' => 'Web'
            ]);

            unset($_SESSION['all_bills']);
          
            echo "<script>alert('One time bill generated!'); window.location='../../../pages/billings/onetime-bill-generation.php'</script>";
            
        } catch (\PDOException  $e) {
            if ($e->getCode() == '23000') {
                // Handle unique constraint violation
                $_SESSION['danger'] = "Duplicate entry. Please enter unique values.";
            } else {
                // Handle other PDO exceptions
                // $_SESSION['danger'] =  "Error: " . $e->getMessage();
                dd($e->getTrace(),$e->getMessage());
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


function ownerExists() {
    return  (isset($_POST['estate_owner_id']) && !empty($_POST['estate_owner_id']));
}


/**
 * add inv no, bill type and estate_owner_id if estate owner doesn't exist
 */
function configureBills(array $bills, int $newSerial, int $login_userid, int $newOwnerId = null): array {
    
            $allBills = array_map(function ($bill, $i) use($newSerial, $login_userid, $newOwnerId) {
           
            $updatedSerial = $newSerial + $i;

            $inv = match(true) {
                $bill['bill_type'] === GROUND_RENT =>  generateBillCode($bill['code'], $bill['bill_year'], $updatedSerial),
                $bill['bill_type'] === GROUND_RENT_ARREARS =>  generateBillCode($bill['code'], $bill['bill_year'], $updatedSerial, arrears: true),
                default =>  generateBillCode($bill['code'], $bill['bill_year'], $updatedSerial)
            };
            
            $bill['inv_no'] = $inv;
            $bill['user_id'] = $login_userid;
            $phone = $_POST['phone'];
            $bill['client_contact'] = str_replace(['-', ' '], '', $phone);

            if(!is_null($newOwnerId)) {
                $bill['estate_owner_id'] = $newOwnerId; // add new estate owner 
            }

            return $bill;

            }, $bills, array_keys($bills));

            return $allBills;
}