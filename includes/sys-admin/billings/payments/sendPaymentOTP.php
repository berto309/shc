<?php 
require_once('../../../../includes/links/session.php');
require_once('../../../../includes/function/functions.php');
require_once '../../../../includes/class/SMS.php';
require_once '../../../../includes/class/Date.php';
require_once('../../../../includes/class/Builder.php');

    // set header to return json
    header('Content-Type: application/json');

    $response = [
        'success' => false,
        'data' => [],
        'errors' => [],
        'error' => '',
        'message' => ''
    ];

    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        
        $input = json_decode(file_get_contents('php://input'), true);
       
        try {
            $otpTempQuery = new Builder($db);
            $otpTempMsg = $otpTempQuery->table('msg_templates')->where('template_name', PAYMENT_OTP_SMS)->select('template_text')->firstOrFail();
            
            $otpTemplate = $otpTempMsg['template_text'];
            
        } catch (\Exception $e) {
            $response['success'] = false;
            $response['error'] = 'OTP SMS Template not found!';
            
        }

            $phone =  $input['payer_contact'];
            $estOwnerId = $input['estate_owner_id'];
            $paidBy = $input['paid_by'];
            $paidByContact = $input['paid_by_contact'];
            $paymentType = $input['payment_type'] ?? null; 
            $paymentSource = $input['payment_source'];
            $accNo = $input['account_no'] ?? null;
            $invNo = $input['billnumber'] ?? null;
            $payAccount = $input['account'] ?? false;
            $paidAmt = $input['paid_amount'];
            $billType = $input['bill_type'] ?? null;
            // method is payment by account
            if($payAccount){

                if($paidBy === 'Self'){

                    $ownerQuery = new Builder($db);
                    $owner = $ownerQuery->table('estate_owners')->where('id', $estOwnerId)->select('phone')->first();
                    $phone = $owner['phone'];
                   
                }else {
                    $phone = $paidByContact;
                }

            }
            elseif($paidBy === 'Self' && $payAccount == false) {
                        
                // Get Estate owner
                $phone = $phone;

            } elseif($paidBy === 'Others' && $payAccount == false) {
                // Get phone number of the person paying on behalf of estate owner
                $phone = $paidByContact;
            }
           
            // Proceed with further processing (e.g., saving to database)
        
                try {

                    // Perform db operation
                
                $updateInvalidOTPQuery = new Builder($db);
                $updateExpiredOTPQuery = new Builder($db);
               

                $checkBindings = [
                    'estate_owners',
                    $estOwnerId,
                    ACTIVE
                ];

                $checkCurDate = date('Y-m-d H:i:s');

                $invalidSql = "UPDATE otps  SET otp_status = '" . INVALID  . "' WHERE model_type = ? and model_id = ? and otp_status = ? and expires_at > '$checkCurDate'";
                $expiredSql = "UPDATE otps  SET otp_status = '" . EXPIRED  . "' WHERE model_type = ? and model_id = ? and otp_status = ? and expires_at < '$checkCurDate'";
       
                $updateInvalidOTPQuery->statement($invalidSql, $checkBindings, first: true);
                $updateExpiredOTPQuery->statement($expiredSql, $checkBindings, first: true);
                
                $expireOTPMins = getSetting('otp_expire_mins');
          
                try {
                    
                    $otp = rand(100000, 999999);
                    $current_timestamp = date('Y-m-d H:i:s');
                    $expiresIn = ' +' . $expireOTPMins . ' minutes';
                    $newTimeStamp = date('Y-m-d H:i:s', strtotime($current_timestamp . $expiresIn));
                    $expiresAt = $newTimeStamp;


                $q = new Builder($db);
                $currentDateTime = date('Y-m-d H:i:s');

                $data = [
                    'code' => $otp,
                    'model_type' => 'estate_owners',
                    'model_id' => $estOwnerId,
                    'expires_at' => $expiresAt,
                    'account_no' => $accNo,
                    'billnumber' => $invNo,
                    'otp_status' => ACTIVE,
                    'user_name' => $login_fullName,
                    'channel' => 'Web',
                    'bill_type' => $billType
                ];

                $q->table('otps')->insert($data);


                $_SESSION['code'] = $otp;
                
                // Send OTP sms 
                $otpTempData = [
                    'paysource' => $paymentSource,
                    'amount' => $paidAmt,
                    'paytype' => $paymentType,
                    'account' => $accNo,
                    'code' => $otp
                ];

                $msg = replaceTemplatePlaceholders($otpTempData, $otpTemplate);
                $key = "MkH5aKGP6mBfP69hDLbIJMJqP";
                $title = SHC;

                $url = "https://apps.mnotify.net/smsapi?key=$key&to=$phone&msg=$msg&sender_id=$title";
    
                $res = file_get_contents($url);
                
                $response['success'] = true;
                $response['message'] = 'OTP code sent successfully.';
    

            } catch (\Exception $e) {
                dd($e->getMessage());
                $response['error'] = 'Could not send message.';
            }

              
                    
                } catch (\PDOException  $e) {
                    if ($e->getCode() == '23000') {
                        // Handle unique constraint violation
                        $response['success'] = false;
                        $response['error'] = "Duplicate entry. Please enter unique values.";

                    } else {
                        dd($e->getMessage());
                        // Handle other PDO exceptions
                        $response['success'] = false;
                        $response['error'] = 'Could not send message.';
                    }

                

                }
                

        echo json_encode($response);
    }
    

