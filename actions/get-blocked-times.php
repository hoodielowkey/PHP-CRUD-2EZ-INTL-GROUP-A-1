<?php
include '../config/connOnly.php';

$date = $_GET['date'] ?? '';

$data = [];

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {

    $stmt = $conn->prepare("
        SELECT id, start_time, end_time, reason
        FROM blocked_times
        WHERE blocked_date = ?
        ORDER BY start_time
    ");

    $stmt->bind_param("s", $date);
    $stmt->execute();

    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    $stmt->close();
}

header("Content-Type: application/json");
echo json_encode($data);