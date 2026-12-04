<?php
require_once '../config/constant.php';
session_start();

if (!isset($_POST['id'])) {
    exit;
}

$id = (int)$_POST['id'];

if (isset($_SESSION['user_email'])) {

    // Patient notification
    $user = $_SESSION['user_email'];

    $sql = "
        UPDATE notifications
        SET status = 'read'
        WHERE id = ?
          AND user_email = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'is', $id, $user);
    mysqli_stmt_execute($stmt);

} elseif (isset($_SESSION['user_name'])) {

    // Admin notification
    $sql = "
        UPDATE notifications
        SET status = 'read'
        WHERE id = ?
          AND user_email = 'admin'
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
}

exit;