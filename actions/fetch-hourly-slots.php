<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/constant.php';

session_start();

if (!isset($_SESSION['user_email']) || !isset($_GET['date'])) {
    http_response_code(400);
    echo json_encode([]);
    exit;
}

$date = $_GET['date'];
$user_email = $_SESSION['user_email'];

// Optional: very basic date validation
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid date format']);
    exit;
}

$sql = "
    SELECT 
        HOUR(appointment_datetime) AS hour,
        COUNT(*) AS count,
        SUM(CASE WHEN email = ? THEN 1 ELSE 0 END) > 0 AS user_booked
    FROM official
    WHERE DATE(appointment_datetime) = ?
    GROUP BY HOUR(appointment_datetime)
    ORDER BY hour ASC
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed']);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ss', $user_email, $date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$slots = [];
while ($row = mysqli_fetch_assoc($result)) {
    $hour = (int)$row['hour'];
    $slots[$hour] = [
        'count'       => (int)$row['count'],
        'user_booked' => (bool)$row['user_booked']
    ];
}

// Initialize the new fields for every hour
for ($h = 8; $h <= 16; $h++) {

    if (!isset($slots[$h])) {
        $slots[$h] = [
            'count'       => 0,
            'user_booked' => false
        ];
    }

    $slots[$h]['blocked'] = false;
    $slots[$h]['reason']  = "";
}

// Query the blocked times
$sql = "
    SELECT start_time,end_time
    FROM blocked_times
    WHERE blocked_date = ?
    ";

$stmt2 = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt2, "s", $date);

mysqli_stmt_execute($stmt2);

$result2 = mysqli_stmt_get_result($stmt2);

// Convert each interval into blocked hours
while($row = mysqli_fetch_assoc($result2)){

    $start = strtotime($row['start_time']);
    $end   = strtotime($row['end_time']);

    $startHour = (int)floor(date('G',$start) + date('i',$start)/60);

    $endHour = (int)ceil(date('G',$end) + date('i',$end)/60);

    for($h = $startHour; $h < $endHour; $h++){

        if(isset($slots[$h])){

            $slots[$h]['blocked'] = true;
            $slots[$h]['reason'] = "BREAK TIME";

        }

    }

}

ksort($slots); // optional – ensures consistent order

echo json_encode($slots);
mysqli_stmt_close($stmt);
exit;