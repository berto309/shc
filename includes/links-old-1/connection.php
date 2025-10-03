<?php 


try {

    $servername = "localhost";
    $username = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "root" : "root";
    $password = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "" : "";
    $dbname = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "electlhh_shc" : "shc";
    
    $pdo = new PDO("mysql:host={$servername};dbname={$dbname}", "{$username}", "{$password}",  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
 
} catch (\PDOException  $e) {
     // Handle PDO exceptions
     echo "Error: " . $e->getMessage();

}

