<?php
require_once 'config/constant.php';
session_start();

if (isset($_POST['confirm_logout']) && isset($_SESSION['user_email'])) {
    $id = $_SESSION['user_id'];
    $db_email = $_SESSION['user_email'];

    // Record to logs
    $log_sql = "INSERT INTO logs (user_id, username, action, affected_data, status) 
                VALUES ('$id', '$db_email', 'log out', 'none', 'success')";
    mysqli_query($conn, $log_sql);

    session_unset();
    session_destroy();
}

header("Location: login.php");
exit();
