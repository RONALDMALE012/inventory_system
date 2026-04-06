<?php
// Start session (optional but useful globally)


// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "company_system";

// Create connection
$conn = mysqli_connect($host, $username, $password);
$create = "create database IF NOT EXIST $database";
$query = mysqli_query($conn, $create);

// Check connection
if ($query) {
    echo "Database created";
}
else {
    echo "error";
}

// Optional: Set charset (important for real systems)
mysqli_set_charset($conn, "utf8");
?>