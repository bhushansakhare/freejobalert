<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$db   = "freejobalert"; // your database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8");
?>
