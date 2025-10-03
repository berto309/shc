<?php 


try {

    $servername = "localhost";
    $username = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secrret user" : "root";
    $password = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret pwd" : "";
    $dbname = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret db" : "shc";
    
    $pdo = new PDO("mysql:host={$servername};dbname={$dbname}", "{$username}", "{$password}",  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
 
} catch (\PDOException  $e) {
     // Handle PDO exceptions
     echo "Error: " . $e->getMessage();

}

