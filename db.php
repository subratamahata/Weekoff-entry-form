<?php
$host = "localhost";
$user = "root";
$password = "";   // 🔴 CHANGE THIS if you have set a password
$database = "work_calendar";
$port = 3307;      // ✅ Your MySQL port

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
