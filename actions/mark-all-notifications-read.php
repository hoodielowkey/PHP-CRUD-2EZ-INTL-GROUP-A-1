<?php
header('Content-Type: application/json');
require_once '../config/constant.php';
session_start();

$success = false;

if (isset($_SESSION['user_email'])) {

    // Patient
    $user_email = $_SESSION['user_email'];

    $stmt = mysqli_prepare($conn, "
        UPDATE notifications
        SET status = 'read'
        WHERE user_email = ?
          AND status = 'unread'
    ");

    mysqli_stmt_bind_param($stmt, 's', $user_email);
    $success = mysqli_stmt_execute($stmt);

} elseif (isset($_SESSION['user_name'])) {

    // Admin
    $sql = "
        UPDATE notifications
        SET status = 'read'
        WHERE user_email = 'admin'
          AND status = 'unread'
    ";

    $success = mysqli_query($conn, $sql);
}

echo json_encode(['success' => $success]);
exit;