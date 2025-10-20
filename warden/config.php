<?php
// config.php

// Database credentials
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Your MySQL username (e.g., 'root' for XAMPP)
define('DB_PASSWORD', '');     // Your MySQL password (e.g., '' for XAMPP default)
define('DB_NAME', 'prison_management');

// Attempt to connect to MySQL database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if($mysqli === false){
    die("ERROR: Could not connect. " . $mysqli->connect_error);
}
?>