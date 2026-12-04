<?php
header('Content-Type: application/json');
require_once '../config/constant.php';
session_start();

if (!isset($_SESSION['user_email'])) {
    echo json_encode([]);
    exit;
}

$user_email = $_SESSION['user_email'];

$sql = "SELECT id, message, status, created_at, appointment_id 
        FROM notifications 
        WHERE user_email = ? 
        ORDER BY created_at DESC 
        LIMIT 20";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $user_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$notifications = [];
while ($row = mysqli_fetch_assoc($result)) {
    $notifications[] = $row;
}

echo json_encode($notifications);
exit;