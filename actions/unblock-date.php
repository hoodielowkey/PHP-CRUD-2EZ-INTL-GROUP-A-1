<?php
header('Content-Type: application/json');

include '../config/constant.php';

$date = $_POST['date'] ?? '';

if (!$date) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid date."
    ]);
    exit;
}

$stmt = $conn->prepare("
    DELETE FROM blocked_dates
    WHERE blocked_date = ?
");

$stmt->bind_param("s", $date);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Database error."
    ]);

}

$stmt->close();