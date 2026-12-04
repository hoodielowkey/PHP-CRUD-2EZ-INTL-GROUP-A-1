<?php
session_start();
include '../config/constant.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../index.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// checkbox logic
$email_reminders = isset($_POST['email_reminders']) ? 'yes' : 'no';
$email_notifications = isset($_POST['email_notifications']) ? 'yes' : 'no';
$announcements = isset($_POST['announcements']) ? 'yes' : 'no';

// dropdown value
$reminder_timing = $_POST['reminder_timing'] ?? '1_day';

$sql = "UPDATE patients 
        SET email_reminders=?, email_notifications=?, announcements=?, reminder_timing=? 
        WHERE email=?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssss", 
    $email_reminders,
    $email_notifications,
    $announcements,
    $reminder_timing,
    $user_email
);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: ../settings.php?updated=1");
exit();
?>