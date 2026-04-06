<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "company_system";

// Create connection directly to the database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>