<?php
// Database configuration
$servername = "127.0.0.1";  // use 127.0.0.1 instead of localhost
$username   = "root";       // your DB username
$password   = "";           // your DB password
$dbname     = "flower_shop"; // your DB name
$port       = 3307;         // your MariaDB port

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session (if not already started)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
