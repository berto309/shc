<?php
include '../links/config.php'; 
include '../links/session.php';
require_once '../../includes/function/functions.php';

if(session_destroy()) // Destroying All Sessions
{
    if (production()) {
       if($_SERVER['HTTP_HOST'] === 'electronicdiv.com'){
         header('location: ../../../shc');
       } else {
         header('location: ../../');
       }
    } else {
        header('location: ../../');
    } // Redirecting To Home Page
}
mysqli_close($conn);
?>