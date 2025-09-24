<?php
// Database configuration
$servername = "sql310.infinityfree.com"; // Your server name, usually "localhost"
$username = "if0_39953844";      // Your database username
$password = "IN24Uazap12";          // Your database password
$dbname = "users";      // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to utf8mb4 for full Arabic support
$conn->set_charset("utf8mb4");
?>
