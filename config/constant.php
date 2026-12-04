<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// DB connection
$host = "localhost";
$user = "u917942772_admin"; // or your db user
$password = "Robin12184"; // or your db password
$database = "u917942772_smartsmile"; // your DB name

$conn = new mysqli($host, $user, $password, $database);
mysqli_query($conn, "SET time_zone = '+08:00'");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set default timezone
date_default_timezone_set("Asia/Manila");


if (!function_exists('humanReadableTime')) {
    
    function humanReadableTime($datetime) {
        $timestamp = strtotime($datetime);
        $now = time();
        $diff = $now - $timestamp;
    
        $oneMinute = 60;
        $oneHour = 3600;
        $oneDay = 86400;
        $oneWeek = $oneDay * 7;
        $twoWeeks = $oneWeek * 2;
        
        // Less than 5 mins. show Just now 
        if ($diff < ($oneMinute*5)) {
            return 'Just now';
        }
    
        // Less than 1 hour → show in minutes
        if ($diff < $oneHour) {
            $minutes = floor($diff / $oneMinute);
            return $minutes . ' min' . ($minutes !== 1 ? 's' : '') . ' ago';
        }
    
        // Today but more than 1 hour ago
        if (date('Y-m-d', $timestamp) === date('Y-m-d')) {
            return 'Today at ' . date('g:i a', $timestamp);
        }
    
        // Yesterday
        if (date('Y-m-d', $timestamp) === date('Y-m-d', strtotime('-1 day'))) {
            return 'Yesterday at ' . date('g:i a', $timestamp);
        }
    
        // Within the last week
        if ($diff < $oneWeek) {
            return floor($diff / $oneDay) . ' day' . (floor($diff / $oneDay) > 1 ? 's' : '') . ' ago';
        }
    
        // More than 2 weeks ago
        if ($diff >= $twoWeeks) {
            return 'A long time ago';
        }
    
        // Fallback date
        return date('M j, Y', $timestamp);
    }
}
?>