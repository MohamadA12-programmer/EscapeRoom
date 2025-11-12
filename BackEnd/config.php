<?php
// config.php
// Database connection configuration for the Escape Room application
$servername = "localhost";
$username = "root";
$password = "";
$database = "escape_room";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
?>
