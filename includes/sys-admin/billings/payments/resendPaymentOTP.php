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

        $payInfo = $_SESSION['payInfo'];
        $estOwnerId = $input['estate_owner_id'];

        if($payInfo['payment_mode'] === SINGLE_BILL_PAYMENT) {
                        
            $query = new Builder($db);
            
         if($payInfo['paid_by'] === 'Others') {


           $payment =  $query->table('payment')->where('id', $payInfo['payment_id'])->select(['payer_contact'])->first();
           $phone = $payment['payer_contact'];

         } else {

            $payment =  $query->table('estate_owners')->where('id', $estOwnerId)->select(['phone'])->first();
            $phone = $payment['phone'];

         }

        }else if($payInfo['payment_mode'] === PAYMENT_ON_ACCOUNT) {
                        
            $query = new Builder($db);
            
            if($payInfo['paid_by'] === 'Others') {
                
                $payments = $payInfo['payments'];
                
                $payment =  $query->table('payment')->where('id', $payments[0]['id'])->select(['payer_contact'])->first();
                $phone = $payment['payer_contact'];
     
              } else {
     
                 $payment =  $query->table('estate_owners')->where('id', $estOwnerId)->select(['phone'])->first();
                 $phone = $payment['phone'];
     
              }
        }


    
        // Proceed with further processing (e.g., saving to database)
      
            try {

                // Perform db operation
            try {
                       
               $oldOtpQuery = new Builder($db);

               $oldOtpQuery->table('otps')->where('model_id', $estOwnerId)->delete();
                
                $otp = rand(100000, 999999);
                $current_timestamp = date('Y-m-d H:i:s');
                $expiresIn = ' +' . OTP_EXPIRE_TIME_MINUTES . ' minutes';
                $newTimeStamp = date('Y-m-d H:i:s', strtotime($current_timestamp . $expiresIn));
                $expiresAt = $newTimeStamp;


               $q = new Builder($db);

               $data = [
                  'code' => $otp,
                  'model_type' => 'estate_owners',
                  'model_id' => $estOwnerId,
                  'expires_at' => $expiresAt
               ];

               $q->table('otps')->insert($data);

               $otpmsg = 'Your OTP code is'.''.$otp;
                // $otpmsg = $message;
                $msg = urldecode($otpmsg);
               // Send OTP sms 
               $sms = new SMS();
               $sms->sendSMS(phone: $phone, message: $msg);

          } catch (\Exception $e) {
          
            $response['success'] = false;
            $response['error'] = 'Could not send message.';
          }

         
               

                $response['success'] = true;
                $response['message'] = 'OTP code sent successfully.';
   
                
            } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    // Handle unique constraint violation
                    $response['success'] = false;
                    $response['error'] = "Duplicate entry. Please enter unique values.";

                } else {
                    // Handle other PDO exceptions
                    $response['success'] = false;
                    $response['error'] = 'Could not send message.';
                }

             

            }
            

                
           


       echo json_encode($response);
}
  

