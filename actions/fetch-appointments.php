<?php
// fetch-appointments.php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once '../config/constant.php';

session_start();

if (!isset($_SESSION['user_email']) || empty($_SESSION['user_email'])) {
    http_response_code(401);
    echo json_encode([]);
    exit;
}

$user_email = $_SESSION['user_email'];

// ── Query all appointments for this user ───────────────────────────────
$sql = "SELECT id, service, appointment_datetime, status 
        FROM official 
        WHERE email = ? 
        ORDER BY appointment_datetime ASC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $user_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$events = [];
$status_colors = [
    'approved'  => '#2ecc71',   // green
    'pending'   => '#f39c12',   // orange
    'cancelled' => '#e74c3c',   // red
    'completed' => '#3498db',   // blue
    'no-show'   => '#95a5a6',   // gray
    // add more statuses if you have them
];

while ($row = mysqli_fetch_assoc($result)) {
    $start = $row['appointment_datetime'];
    $start_iso = str_replace(' ', 'T', $start);

    // Optional: assume 60-minute duration if no end time exists
    $end_iso = null;
    if (strpos($start, ':') !== false) { // has time
        $dt = new DateTime($start);
        $dt->modify('+60 minutes');
        $end_iso = $dt->format('Y-m-d\TH:i:s');
    }

    $status = strtolower($row['status'] ?? 'pending');
    $color = $status_colors[$status] ?? '#00acc1'; // default teal

    $events[] = [
    'id' => (int)$row['id'],
    'title' => ($row['service'] ?: 'Appointment') . ' • ' . ucfirst($status),
    'start' => $start_iso,
    'end' => $end_iso,
    'color' => $color,
    'textColor' => '#ffffff',
    'extendedProps' => [
        'service' => $row['service'],
        'status' => ucfirst($status),
        'raw_start_from_db' => $row['appointment_datetime'],  // ← add this for debug
        'computed_start_iso' => $start_iso                    // ← add this
    ]
];
}

mysqli_stmt_close($stmt);
echo json_encode($events, JSON_UNESCAPED_SLASHES);
exit;