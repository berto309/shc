<?php 

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['sessionKey'])) {
        $_SESSION['user_id'] = $input['sessionKey'];
    }else {
        echo 'Invalid input';
    }
}