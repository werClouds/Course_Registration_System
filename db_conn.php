<?php
// Database configuration
$host = "localhost";
$user = "root";
$password = "";
$dbname = "course_registration_system";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set character encoding (good practice)
$conn->set_charset("utf8");
?>