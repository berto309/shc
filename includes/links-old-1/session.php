<?php
	// Establishing Connection with Server by passing server_name, user_id and password as a parameter
	// Selecting Database
    
    if(	$_SERVER['SERVER_ADDR'] !== '127.0.0.1') {
        $connection = mysqli_connect("localhost", "root", "");
	    $db = mysqli_select_db($connection, "electlhh_shc");
    }else {
          $connection = mysqli_connect("localhost", "root", "");
	    $db = mysqli_select_db($connection, "electlhh_shc");
    }
	
	session_start();// Starting Session


	// Storing Session
	$user_check=$_SESSION['login_user'];

	// SQL Query To Fetch Complete Information Of User
	$ses_sql=mysqli_query($connection, "select * from users where username='$user_check'");
	$row = mysqli_fetch_assoc($ses_sql);
	$login_userid =$row['id'];
	$login_session =$row['username'];
	$login_roles =$row['role'];
	$login_email = $row['email'];
	$login_phone = $row['phone'];
	$login_birth_date = $row['birth_date'];
	$login_password = $row['password'];

	$login_firstName = $row['first_name'];
	$login_lastName = $row['last_name'];
	$login_otherNames = $row['other_names'];
	$login_fullName = $login_firstName . ' ' . $login_otherNames . ' ' . $login_lastName;

	if (!isset($login_session)) {
		$_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? header('location: ../../../shc') :  header('location: /'); // Redirecting to login page or home page
        mysqli_close($conn); // Closing database connection
    }
?>
