<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php';
$title = 'Confirm Payment OTP - SHC Office Automation System'; // title in <head></head> tag
?>

<?php 
   if(!isset($_SESSION['payInfo'])) {

        notify('danger', 'User not allowed on OTP page at the moment.');
            
            echo "<script>alert('User not allowed on OTP page at the moment.'); window.location='../../../../pages/admin'</script>";
     
   }
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
   


<div id="reset-password-modal" tabindex="-1" class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full flex" aria-modal="true" role="dialog">
<div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <img class="mx-auto h-24  w-auto" src="../../resources/images/shc.png-removebg-preview.png" alt="SHC logo" />
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex flex-col  justify-center p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                
           
                    <h3 class="text-xl font-semibold text-gray-900 text-center">
                        Confirm OTP 
                    </h3>
                   
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5" x-data="{
                    otpSuccessMsg: '',
                    otpErrorMsg: '',
                    message: '',
                    isOtpLoading: false,
                    error: '',
                    form: {
                        estate_owner_id: <?= $_SESSION['payInfo']['estate_owner_id'] ?>,
                    },
                    
                                async resendOTP() {
                                    this.isOtpLoading = true
                                    this.message = ''
                                    this.otpSuccessMsg = ''
                                    this.otpErrorMsg = ''
                                
                                    await fetch('../../includes/sys-admin/billings/payments/resendPaymentOTP.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify(this.form)
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                
                                        if(data.success) {
                                            
                                            this.otpSuccessMsg = data.message
                                            this.otpErrorMsg = ''
                                            setTimeout(() => this.otpSuccessMsg = '', 500)

                                        } else {
                                            this.otpSuccessMsg = ''
                                            this.otpErrorMsg = data.error
                                            setTimeout(() => this.otpErrorMsg = '', 500)
                                            
                                        }
                                    })
                                    .catch(error => {
                                        console.log(error)
                                        console.error('Error:' , error)
                                    })
                                    .finally(() => this.isOtpLoading = false);
                            }
                    }">
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/billings/payments/confirmPaymentOtp.php">
                        <div  class="relative mb-4">
                            <label for="otp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                OTP</label>
                            <input type="number" name="code"  max="999999" id="otp" autofocus placeholder="Enter OTP" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required="" type="text">
                        </div>

                        <div x-show="isOtpLoading">
                            <p class='text-sm text-blue-600 font-medium mt-1'>Sending...</p>
                        </div>    
                            <p class='text-sm text-green-600 font-medium mt-1' x-text="otpSuccessMsg"></p>
                            <p class='text-sm text-red-600 font-medium mt-1' x-text="otpErrorMsg"></p> 
                        <div class="flex items-end">
                       
                        
                        <button type="button" @click.prevent="resendOTP"
                             class="ms-auto text-sm font-medium text-shc hover:underline dark:text-blue-500">Resend
                            OTP</button>
                    </div>
                      
                        <button type="submit" class="w-full  text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" :class="{ 'opacity-50': error }">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <?php include '../../layouts/admin/scripts.php'; ?>

</body>

</html>
