<?php
	// Establishing Connection with Server by passing server_name, user_id and password as a parameter
	// Selecting Database
    
    if(	$_SERVER['SERVER_ADDR'] !== '127.0.0.1') {
        $connection = mysqli_connect("localhost", "secret user", "secret password");
	    $db = mysqli_select_db($connection, "secret db");
    }else {
        $connection = mysqli_connect("localhost", "root", "");
	    $db = mysqli_select_db($connection, "shc");
    }
	
	session_start();// Starting Session


	if(isset($_SESSION['login_user'])) {

		// Storing Session
	$user_check=$_SESSION['login_user'];

	// SQL Query To Fetch Complete Information Of User
	$ses_sql=mysqli_query($connection, "select id, username, first_name, other_names, last_name, status, phone, email, country_code, first_login, birth_date, userrole, created_at from users where username='$user_check'");
	$row = mysqli_fetch_assoc($ses_sql);

    // SQL Query To Fetch Complete Information Of User
	$login_userid =$row['id'];
	$login_session =$row['username'];
	$login_roles =$row['userrole'];
	$login_email = $row['email'];
	$login_phone = $row['phone'];
	$login_birth_date = $row['birth_date'];
	$login_country_code = $row['country_code'];

	$login_firstName = $row['first_name'];
	$login_lastName = $row['last_name'];
	$login_otherNames = $row['other_names'];
	$login_status = $row['status'];
	$firstTimeLogin = $row['first_login'];
	$login_fullName = $login_firstName . ' ' . $login_otherNames . ' ' . $login_lastName;


	// SQL Query To Fetch General Settings 
	$settings_sql=mysqli_query($connection, "SELECT setting_key, setting_value FROM general_settings");
	$genSettings = mysqli_fetch_all($settings_sql, MYSQLI_ASSOC) ?? [];
	$_SESSION['general_settings'] = $genSettings;
	
	
	// SQL Query To Fetch Role Of User
	$role_sql=mysqli_query($connection, "SELECT roles.id, roles.name FROM roles JOIN role_users ON roles.id = role_users.role_id WHERE  role_users.user_id = $login_userid");
	$role = mysqli_fetch_assoc($role_sql);
	
	$login_roleId = $role['id'];
	$login_roleName = $role['name'];

	$_SESSION['role_name'] = $login_roleName;
	
	// SQL Query To Fetch Permissions of a Role
	$roleAccesRightsSql = "SELECT access_rights.slug, grouped_under FROM access_rights
                  JOIN role_access_rights ON access_rights.id = role_access_rights.access_right_id
                  WHERE role_access_rights.role_id = $login_roleId";

	$roleAccessRightsQuery = mysqli_query($connection, $roleAccesRightsSql);
	$roleAccessRightsResult = mysqli_fetch_all($roleAccessRightsQuery, MYSQLI_ASSOC) ?? [];
	$roleAccessMenus = array_column($roleAccessRightsResult, 'grouped_under');
	$roleAccesRights = array_column($roleAccessRightsResult, 'slug');

	$_SESSION['role_access_rights'] = $roleAccesRights;
	
	// SQL Query To Fetch Permissions of a Role
	$userAccessRights = "SELECT name, slug, user_access_rights.access_right_id, grouped_under 
							FROM user_access_rights INNER JOIN access_rights ON access_rights.id = user_access_rights.access_right_id 
							WHERE user_id = $login_userid";

	$userAccessRightsQuery = mysqli_query($connection, $userAccessRights);
	$userAccessRightsResult = mysqli_fetch_all($userAccessRightsQuery, MYSQLI_ASSOC) ?? [];
	$userAcceesMenus = array_column($userAccessRightsResult, 'grouped_under');
	$userAccesRights = array_column($userAccessRightsResult, 'slug');

	$_SESSION['user_access_rights'] = $userAccesRights;
	$_SESSION['merged_menus'] = array_merge($roleAccessMenus, $userAcceesMenus);



	}

	if (!isset($login_session)) {
		
		if($_SERVER['SERVER_ADDR'] !== '127.0.0.1'){
			if($_SERVER['HTTP_HOST'] === 'electronicdiv.com'){
				header('location: ../../../shc');
			} else {
				header('location: /');
			}
		} else {
			header('location: /');
		}
		 // Redirecting to login page or home page
        mysqli_close($connection); // Closing database connection
    }

	if (isset($login_session) && $login_status !== 'Active') {
		session_destroy();
		session_start();
		$_SESSION['error'] = 'Sorry, your account has been disabled.';
		
		if($_SERVER['SERVER_ADDR'] !== '127.0.0.1'){
			if($_SERVER['HTTP_HOST'] === 'electronicdiv.com'){
				header('location: ../../../shc');
			} else {
				header('location: /');
			}
		} else {
			header('location: /');
		}
		// Redirecting to login page or home page
    }


	
?>
