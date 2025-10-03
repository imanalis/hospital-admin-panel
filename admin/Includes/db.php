<?php
// admin/includes/db.php

$host = "localhost";    // or 127.0.0.1
$user = "root";         // MySQL username
$pass = "";             // MySQL password
$db   = "php_care";     // Database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");
?>
