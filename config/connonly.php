<?php
// DB connection
$host = "localhost";
$user = "u917942772_admin"; // or your db user
$password = "Robin12184"; // or your db password
$database = "u917942772_smartsmile"; // your DB name

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// PHP timezone
date_default_timezone_set('Asia/Manila');

// MySQL session timezone
$conn->query("SET time_zone = '+08:00'");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>