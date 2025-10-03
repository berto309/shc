<?php
require_once '../../../../includes/links/session.php';
require_once '../../../../includes/class/Builder.php';
require_once '../../../../includes/class/Date.php';
require_once '../../../../includes/class/SMS.php';
require_once '../../../../includes/links/config.php';
require_once '../../../../includes/function/functions.php';



if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
   
       $code = inputValue($_POST['code']);
        // Proceed with further processing (e.g., saving to database)
        try {
            
            if (!isset($_SESSION['payInfo'])) {
                
                echo "<script>alert('Payment or Client information is required'); window.location='../../../../pages/admin/confirm-payment-otp.php'</script>";
                return;
            }
            
     
                $payInfo = $_SESSION['payInfo'];
               
                $bindings = [
                    'estate_owners',
                    $payInfo['estate_owner_id'],
                    $_POST['code']
                ];
            
                // Verify OTP
                    $q = new Builder($db);
                    $otp = $q->statement("SELECT * FROM `otps` WHERE model_type = ? and model_id = ? and code = ? LIMIT 1", $bindings, first: true);
            
                
               

                    if(isset($otp['code'])) {
                       
                        $otpQuery = new Builder($db);
                        $otpQuery->table('otps')->where('id', $otp['id'])->delete();

                    } else {

                        echo "<script>alert('The OTP is invalid or expired'); window.location='../../../../pages/admin/confirm-payment-otp.php'</script>";
                        return;
                    }
  
                    
                    if($payInfo['payment_mode'] === SINGLE_BILL_PAYMENT){
                        
                        $payQuery = new Builder($db);
                        
                        if($payInfo['payment_source'] !== 'Cheque') {
                            
                            $paymentUpdated =  $payQuery->table('payments')->where('id', $payInfo['payment_id'])->update(['status' => 'success']);
                   
                            $bQuery = new Builder($db);
                            $bQuery->table('billings')->where('id', $payInfo['bill'])->update(['outstanding_amount' => $payInfo['out_stand'], 'paid_amount' => $payInfo['paid_amount']]);

                           
                        }else {

                            $paymentUpdated =  $payQuery->table('payments')->where('id', $payInfo['payment_id'])->update(['status' => 'pending']);

                        }
                     
                       

                    } else if($payInfo['payment_mode'] === PAYMENT_ON_ACCOUNT) {
                        
                       

                        
                        $payments = $payInfo['payments'];
                     
                        $bills = $payInfo['bills'];
                      
                        if($payInfo['payment_source'] !== 'Cheque') {
                            
                            foreach ($payments as $pay) {
                                
                               $payQuery = new Builder($db);
                               $payQuery->table('payments')->where('id', $pay['id'])->update(['status' => 'success']);      

                            }
                            
                            foreach ($bills as $bill) {
                                
                                $bQuery = new Builder($db);
                                $bQuery->table('billings')->where('id', $bill['id'])->update(['outstanding_amount' => $bill['outstanding_amount'], 'paid_amount' => $bill['paid_amount']]);  

                            }

                            
        
                           
                        }else {

                            foreach ($payments as $pay) {
                                
                                $payQuery = new Builder($db);
                                $payQuery->table('payments')->where('id', $pay['id'])->update(['status' => 'pending']);      
 
                             }
                             
                        
                        }
                    }


                    try {
                        
                       
                        $sms = new SMS();
                        $sms->sendSMS(phone: $payInfo['phone'], message: $payInfo['paySms']);


                    } catch (\Exception $e) {
                    
                        echo "<script>alert('Could not send message'); window.location='../../../../pages/admin/confirm-payment-otp.php'</script>";
                    }

                  
                    // clear payInfo from session
                    unset($_SESSION['payInfo']);
                    
                    if ($payInfo['payment_source'] === 'Cheque') {
                       
                        echo "<script>alert('Payment processed! Pending Bank withdrawal'); window.location='../../../../pages/admin/transactions-dashboard.php'</script>";
                    }else {
                        
                        echo "<script>alert('Payment processed!'); window.location='../../../../pages/admin/transactions-dashboard.php'</script>";

                    }
            


          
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
            

            


  
}


