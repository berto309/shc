<?php
include '../links/config.php'; 
include '../links/session.php';
require_once '../../includes/function/functions.php';



$query = "UPDATE users SET code = null WHERE id = $login_userid";
$result = mysqli_query($conn, $query);


if($result){

    if(session_destroy()) // Destroying All Sessions
    {
    
        if (production()) {
            header('location: ../../../shc');
        } else {
            header('location: /');
        } // Redirecting To Home Page
    }

} else{

    echo("<br>Input data is fail");

}

mysqli_close($conn);


?>