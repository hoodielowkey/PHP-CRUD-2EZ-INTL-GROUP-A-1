<?php
// This is where the green bar inside a date is located (eg. 2 patients)

header('Content-Type: application/json; charset=utf-8');
require_once '../config/constant.php';
session_start();

if (!isset($_SESSION['user_email'])) {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

$sql = "
    SELECT 
        DATE_FORMAT(appointment_datetime, '%Y-%m-%d') AS date,
        COUNT(*) AS patient_count
    FROM (
        SELECT appointment_datetime FROM official 
        WHERE status = 'approved'
    ) AS all_appts
    GROUP BY DATE_FORMAT(appointment_datetime, '%Y-%m-%d')
    HAVING patient_count > 0
    ORDER BY date ASC
";

$result = mysqli_query($conn, $sql);
if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => mysqli_error($conn)]);
    exit;
}

$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $date = $row['date']; // guaranteed YYYY-MM-DD
    $count = (int)$row['patient_count'];

    $events[] = [
        'title'       => $count . ' patient' . ($count !== 1 ? 's' : ''),
        'start'       => $date,                    // exact YYYY-MM-DD
        'allDay'      => true,
        'display'     => 'block',
        'editable'    => false,
        'color'       => $count <= 2 ? '#28a745' : ($count <= 5 ? '#ffc107' : '#dc3545'),
        'textColor'   => '#fff',
        'extendedProps' => [
            'date'  => $date,
            'count' => $count
        ]
    ];
}

echo json_encode($events);
exit;