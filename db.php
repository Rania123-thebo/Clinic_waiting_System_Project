<?php
// Set the timezone so token time is saved correctly
date_default_timezone_set('Asia/Karachi');

// Database connection settings (XAMPP defaults)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "clinic_db";

// Connect to the MySQL database
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Stop the page and show an error if the connection fails
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>