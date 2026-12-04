<?php
include '../config/constant.php';

header('Content-Type: application/json');

$sql = "
    SELECT DATE(appointment_datetime) AS date, COUNT(*) AS total
    FROM (
        SELECT appointment_datetime FROM appointments
        UNION ALL
        SELECT appointment_datetime FROM official
        UNION ALL
        SELECT appointment_datetime FROM archive
    ) AS combined
    GROUP BY DATE(appointment_datetime)
    ORDER BY date ASC
";

$result = $conn->query($sql);

$events = [];

while ($row = $result->fetch_assoc()) {
    $count = (int)$row['total'];
    $text = $count . " patient" . ($count > 1 ? "s" : "");

    $events[] = [
        "title" => $text,
        "start" => $row['date'],
        "allDay" => true
    ];
}

echo json_encode($events);
exit;
