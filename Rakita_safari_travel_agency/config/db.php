<?php
// Start database connection
$host = "localhost";      // Usually localhost on XAMPP
$user = "root";           // Default XAMPP username
$pass = "";               // Default XAMPP password is empty
$db   = "rakita_safari";  // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to utf8 for proper encoding
$conn->set_charset("utf8");
?>