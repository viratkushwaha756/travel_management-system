<?php
// Database connection details
$host = "localhost";
$user = "root";
$password = "";
$database = "travel_db";
$port=3307;

// Create connection
$conn = mysqli_connect($host, $user, $password, $database,$port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
