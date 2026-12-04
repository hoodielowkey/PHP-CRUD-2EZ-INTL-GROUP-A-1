<?php
include('../config/constant.php');

$id = (int)($_POST['notification_id'] ?? 0);

mysqli_query(
    $conn,
    "DELETE FROM notifications WHERE id = $id"
);

header('Location: ../admin-notifications.php');
exit();