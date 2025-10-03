<?php
	$servername = "localhost";
	$username = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret username" : "root";
	$password = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret pwd" : "";
	$dbname = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret db" : "shc";

	// Create connection
	$conn = mysqli_connect($servername, $username, $password, $dbname) or die('Unable to Connect');


?>