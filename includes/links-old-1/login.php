<?php
require_once '../function/functions.php';
session_start(); // Starting Session
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        setOldInput($_POST);
        $_SESSION['error'] = 'Invalid Credentials. Please try again.';
        if (production()) {
            header('location: ../../../shc');
        } else {
            header('location: /');
        }

        exit();
    } else {
        // Define $username and $password
        $username = $_POST['username'];
        $password = $_POST['password'];
        // Establishing Connection with Server by passing server_name, user_id and password as a parameter

        $db_user = production() ? 'root' : 'root';
        $db_pass = production() ? '' : '';
        $db = production() ? 'electlhh_shc' : 'electlhh_shc';

        $connection = mysqli_connect('localhost', $db_user, $db_pass);
        // To protect MySQL injection for Security purpose
        $username = stripslashes($username);
        $password = stripslashes($password);

        $username = mysqli_real_escape_string($connection, $username);
        $password = mysqli_real_escape_string($connection, $password);
        // Selecting Database
        $db = mysqli_select_db($connection, $db);

        $sql = "select * from users where username='$username' and password ='$password'";
        // SQL query to fetch information of registered users and finds user match.
        $query = mysqli_query($connection, $sql);

        $rows = mysqli_num_rows($query);
        $row = mysqli_fetch_assoc($query);

        $role = $row['userrole'];
        $defn = $row['id'];

        if ($rows == 1) {
            $_SESSION['login_user'] = $username; // Initializing Session

            unset($_SESSION['_old_input']); // remove old input data
            
           production() ? header('location: ../../../shc/pages/admin') :  header('location: ../../pages/admin');
           
        } elseif ($rows == 1 && $role == '00*#*1') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/records/dashboard.php'); // Redirecting To Other Page

            unset($_SESSION['_old_input']); // remove old input data
        } elseif ($rows == 1 && $role == '0*##*#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/physical-planning/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*0*1#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/audit/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*#*1#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/cashier/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*##1#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/finance/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*#00#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/staff/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*#01#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/engineering/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*#33#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/revenue/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*#43#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/social-welfare/dashboard.php'); // Redirecting To Other Page
        } elseif ($rows == 1 && $role == '0*#44#') {
            $_SESSION['login_user'] = $username; // Initializing Session
            header('location: pages/works/dashboard.php'); // Redirecting To Other Page
        } else {
            setOldInput($_POST);
            $_SESSION['error'] = 'Invalid Credentials. Please try again.';
            if (production()) {
                header('location: ../../../shc');
            } else {
                header('location: /');
            }

            exit();
        }
        mysqli_close($connection); // Closing Connection
    }
}
?>
