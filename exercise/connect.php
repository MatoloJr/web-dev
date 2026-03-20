<?php
$host = "localhost";        // Server name (usually localhost in XAMPP)
$username = "root";         // Default username for MySQL in XAMPP
$password = "";             // Default password is empty in XAMPP
$dbname = "firstdb";       // Your database name
// Create connection
$conn = new mysqli($host, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
