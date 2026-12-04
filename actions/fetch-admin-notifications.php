<?php
header('Content-Type: application/json');
require_once '../config/constant.php';
session_start();

if (!isset($_SESSION['user_name'])) {
    echo json_encode([]);
    exit;
}

$sql = "
    SELECT 
        notifications.id,
        notifications.message,
        notifications.status,
        notifications.created_at,
        notifications.appointment_id,
        appointments.appointment_code
    FROM notifications
    LEFT JOIN appointments 
        ON notifications.appointment_id = appointments.id
    WHERE notifications.user_email = 'admin'
    ORDER BY notifications.created_at DESC
    LIMIT 20
";

$result = mysqli_query($conn, $sql);

$notifications = [];

while ($row = mysqli_fetch_assoc($result)) {
    $notifications[] = $row;
}

echo json_encode($notifications);
exit;