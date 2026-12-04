<?php
header('Content-Type: application/json');
include '../config/constant.php';

$stmt = $conn->prepare("
    SELECT
        blocked_date,
        reason
    FROM blocked_dates
    ORDER BY blocked_date
");

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "error" => "Database query failed."
    ]);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();

$dates = [];

while ($row = $result->fetch_assoc()) {
    $dates[] = [
        "date"   => $row["blocked_date"],
        "reason" => $row["reason"]
    ];
}

echo json_encode($dates, JSON_PRETTY_PRINT);
$stmt->close();