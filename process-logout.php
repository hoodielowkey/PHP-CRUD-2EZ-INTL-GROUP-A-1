<?php
require_once 'config/constant.php';
session_start();

// Only proceed if form was submitted with confirmation
if (!isset($_POST['confirm_logout'])) {
    header("Location: index.php");
    exit();
}

// Determine who is logging out (admin or regular user)
$user_id     = null;
$identifier  = null;   // what we'll store in logs (email or username)
$user_type   = 'unknown';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
}

if (isset($_SESSION['user_email'])) {
    $identifier = $_SESSION['user_email'];
    $user_type  = 'patient';   // or whatever label you prefer
} elseif (isset($_SESSION['user_name'])) {
    $identifier = $_SESSION['user_name'];
    $user_type  = 'admin';
}

// If we have some kind of user identifier → log the logout
if ($identifier !== null && $user_id !== null) {
    // Escape values properly (use prepared statement in production!)
    $log_sql = "INSERT INTO logs (user_id, username, action, affected_data, status)
                VALUES (?, ?, 'log out', 'none', 'success')";

    $stmt = mysqli_prepare($conn, $log_sql);
    
    if ($stmt) {
        // We're using 'username' column to store either email or username
        mysqli_stmt_bind_param($stmt, "is", $user_id, $identifier);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        // Optional: log error somewhere (don't show to user)
        error_log("Logout log insert failed: " . mysqli_error($conn));
    }
}

// Clear everything
$_SESSION = [];
session_unset();
session_destroy();

// If you have a remember-me cookie or similar, clear it here too
// Example:
// setcookie('remember_token', '', time() - 3600, '/');

// Redirect to login / home
header("Location: index.php");
exit();