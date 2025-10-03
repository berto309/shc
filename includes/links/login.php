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

        
    } else {
        // Define $username and $password
        $username = $_POST['username'];
        $password = $_POST['password'];
        // Establishing Connection with Server by passing server_name, user_id and password as a parameter

        $db_user = production() ? 'electlhh_shc309_usr' : 'root';
        $db_pass = production() ? 'z3AH-Z2Qm[Ha' : '';
        $db_name = production() ? 'electlhh_shc' : 'shc';

        $connection = mysqli_connect('localhost', $db_user, $db_pass);
        // To protect MySQL injection for Security purpose
        $username = stripslashes($username);
        $password = stripslashes($password);

        $username = mysqli_real_escape_string($connection, $username);
        $password = mysqli_real_escape_string($connection, $password);
        // Selecting Database
        $db = mysqli_select_db($connection, $db_name);
        
        $sql = "select id, username, userrole, status, password from users where username='$username'";
        // SQL query to fetch information of registered users and finds user match.
        $query = mysqli_query($connection, $sql);

        $rows = mysqli_num_rows($query);
        $row = mysqli_fetch_assoc($query);

        if(is_null($row)) {
            setOldInput($_POST);
            $_SESSION['error'] = 'Invalid Credentials. Please try again.';
            if (production()) {
                header('location: ../../../shc');
                return;
            } else {
                header('location: /');
                return;
            }
            exit();
        } 

        if (!password_verify($password, $row['password'])) {
            setOldInput($_POST);
            $_SESSION['error'] = 'Invalid Credentials. Please try again.';
            if (production()) {
                header('location: ../../../shc');
                return;
            } else {
                header('location: /');
                return;
            }
            exit();
        }


        $role = $row['userrole'];
        $login_userid = $row['id'];
        $defn = $row['id'];
        
        if ($rows == 1) {
          
            try {
                // get role sql
                $userId = $row['id'];
                $roleSql = "SELECT roles.id, roles.name FROM roles JOIN role_users ON roles.id = role_users.role_id WHERE role_users.user_id = $userId";
                
               
                $roleQuery = mysqli_query($connection, $roleSql);

                $roleNum = mysqli_num_rows($roleQuery);

                if($roleNum == 0) {
                      // if no roles were found
                      $_SESSION['error'] = 'No user role was found.';

                      if (production()) {
                          header('location: ../../../shc');
                          return;
                      } else {
                          header('location: /');
                          return;
                      }
                }

                            
                if ($row['status'] !== ACTIVE) {
                    $_SESSION['error'] = 'Sorry, your account has been disabled.';
                    production() ? header('location: ../../../shc') :  header('location: /'); // Redirecting to login page or home page
                    return;
                }

                $foundRole = mysqli_fetch_assoc($roleQuery);
                $roleId = $foundRole['id'];
                $roleName = $foundRole['name'];

                $ipAddress = $_SERVER['REMOTE_ADDR'];
                $desc = "$username logged in successfully.";
                $channel = 'Web';
               
                 // audit insert 
                 $auditSql = "INSERT INTO audit_trail (user_id,action,audit_type,module,role_name,status,description,ip_address,channel) VALUES(
                 $login_userid,
                 'User Login',
                 'UserAudit',
                 'User Account Management',
                 '$roleName',
                 'Success',
                 '$desc',
                 '$ipAddress',
                 '$channel'
                 )";
        
                $auidtQuery = mysqli_query($connection, $auditSql);
              
                if ($auidtQuery) {
                      
                    $_SESSION['login_user'] = $username; // Initializing Session

                    unset($_SESSION['_old_input']); // remove old input data

                     production() ? header('location: ../../../shc/pages/dashboards/admin_dashboard.php') :  header('location: ../../pages/dashboards/admin_dashboard.php');
                
                } else {

                      // error recording audit
                      $_SESSION['error'] = 'Error recording audit.';

                      if (production()) {
                          header('location: ../../../shc');
                      } else {
                          header('location: /');
                      }

                }

                
               
            } catch (\Exception $e) {
                $_SESSION['error'] = 'Error: ' . $e->getMessage();

                if (production()) {
                    header('location: ../../../shc');
                } else {
                    header('location: /');
                }
            }
          
             
            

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
