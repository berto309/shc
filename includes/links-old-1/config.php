<?php
	$servername = "localhost";
	$username = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "root" : "root";
	$password = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? " " : "";
	$dbname = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "electlhh_shc" : "electlhh_shc";

	// Create connection
	$conn = mysqli_connect($servername, $username, $password, $dbname) or die('Unable to Connect');


?>