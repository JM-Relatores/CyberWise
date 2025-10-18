<?php
$host = "localhost";  // Change if using a remote database
$username = "root";   // Default username for local MySQL
$password = "";       // Default password (leave empty for local MySQL)
$database = "cyberwise_db"; // Change to match your actual database name

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
