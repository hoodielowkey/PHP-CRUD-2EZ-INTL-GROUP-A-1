
<?php
// Database connection - GitHub Codespaces
$host = "localhost";
$user = "smartsmile";
$password = "your_password";
$database = "u917942772_smartsmile";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

// PHP timezone
date_default_timezone_set('Asia/Manila');

// MySQL session timezone
$conn->query("SET time_zone = '+08:00'");

?>
