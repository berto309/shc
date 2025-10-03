<?php
require_once '../../../includes/links/role-access-constants.php';
require_once '../../../includes/links/session.php';
require_once '../../../includes/class/Builder.php';
require_once '../../../includes/class/Mail.php';
require_once '../../../includes/class/SMS.php';
require_once('../../../includes/class/FormValidator.php');
require_once('../../function/functions.php');
use PHPMailer\PHPMailer\Exception;

require_once './../../../vendor/autoload.php';

if(cannot(ALL_PROPERTY_OWNERS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }

$id = isset($_GET['id']) ? $_GET['id'] : false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {

try {

    $queryBuilder = new Builder($db);
    $message = inputValue($_POST['message']);
   
    
    $validator = new FormValidator(
        data: ['message' => $message ],
        rules: ['message' => 'max:60'],
    );

    try {
        $owner = $queryBuilder->table('estate_owners')->select('*')->where('id', $id)->firstOrFail();
        $email = $owner['email'];
        $phone = $owner['phone'];

        
    } catch (PDOException $e) {

        // redirect back if record is not found.
        $msg = $e->getMessage();
        echo "<script>alert('Error: Client not found!'); window.location='../../../pages/estates/property-owners.php'</script>";

        
    }

    if (!$validator->validate()) {
       setOldInput($_POST);

       $_SESSION['errors'] = $validator->getErrors();
                
       // redirect back
       echo "<script>alert('Message should be 60 characters long.'); window.location='../../../pages/estates/property-owners.php'</script>";
    }
    
    

   if ($owner['notify_via'] === EMAIL) {

            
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
                echo "<script>alert('Failed to send email.'); window.location='../../../pages/estates/property-owners.php'</script>";
              }
  
        
   } else if($owner['notify_via'] === SMS) {
       
        try {
                            
            // send sms          
            $sms = new SMS();
            $sms->sendSMS(phone: $phone, message: $message);
            
            unset($_SESSION['id']);
         

        } catch (\Exception $e) {
            unset($_SESSION['id']);
            echo "<script>alert('Failed to send SMS'); window.location='../../../pages/estates/property-owners.php'</script>";
        }

   } else {

       
              // Send an email
              try {
                $subject = SHC;

                $mail = new Mail();
                $sent = $mail->send(to: $email, subject: $subject, body: $message);

        
              } catch (Exception $e) {
                unset($_SESSION['id']);
                echo "<script>alert('Failed to send email.'); window.location='../../../pages/estates/property-owners.php'</script>";
              }

              try {
                            
                // send sms          
                $sms = new SMS();
                $sms->sendSMS(phone: $phone, message: $message);
                
                unset($_SESSION['id']);
        
    
            } catch (\Exception $e) {
                unset($_SESSION['id']);
                echo "<script>alert('Failed to send SMS'); window.location='../../../pages/estates/property-owners.php'</script>";
            }
   }

   echo "<script>alert('Message sent successfully.'); window.location='../../../pages/estates/property-owners.php'</script>";
   

    
} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     notify('danger',  "Duplicate entry. Please enter unique values.");
     unset($_SESSION['id']);
     header('location' . $_SERVER['HTTP_REFERER']);

 } else {
     // Handle other PDO exceptions 
     $msg = "Error: " . $e->getMessage();
     notify('danger', $msg);
     unset($_SESSION['id']);
     header('location' . $_SERVER['HTTP_REFERER']);
 }
}

}