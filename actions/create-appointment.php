<?php
// actions/create-appointment.php - clean version (mysqli)

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/constant.php';  // must define $conn (mysqli connection)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

if (!isset($_SESSION['user_email'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

if (!isset($conn) || $conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// ── Read form data ──────────────────────────────────────────────────────
$date       = trim($_POST['date']       ?? '');
$time       = trim($_POST['time']       ?? '');
$service_id = (int)($_POST['service_id'] ?? 0);
$note       = trim($_POST['note']       ?? '');

if (empty($date) || empty($time) || $service_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields (date, time, service)']);
    exit;
}

$datetime = $date . ' ' . $time;

// ── Get patient info from DB (secure, using session email) ─────────────
$stmt = $conn->prepare("SELECT patient_name, contact FROM patients WHERE email = ? LIMIT 1");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param("s", $_SESSION['user_email']);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();
$stmt->close();

if (!$patient) {
    echo json_encode(['success' => false, 'error' => 'No patient record found for this account']);
    exit;
}

$patient_name = $patient['patient_name'];
$contact      = $patient['contact'] ?? '';

// ── PER-PATIENT PENDING LIMIT CHECK (max 2 pending) ─────────────────────────────
$checkPending = $conn->prepare("
    SELECT COUNT(*) AS pending_count
    FROM appointments
    WHERE email = ?
      AND status = 'pending'
");
$checkPending->bind_param("s", $_SESSION['user_email']);
$checkPending->execute();
$checkPending->bind_result($pendingCount);
$checkPending->fetch();
$checkPending->close();

if ($pendingCount >= 2) {
    echo json_encode([
        'success' => false,
        'error'   => "You already have $pendingCount pending appointment(s). "
                   . "You cannot book more than 2 pending appointments at once. "
                   . "Please wait for approval or cancel an existing one."
    ]);
    exit;
}

// ── Check for time slot capacity (allow max 2 patients per exact datetime) ────────
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM official
    WHERE appointment_datetime = ?
      AND status != 'cancelled'
");
$stmt->bind_param("s", $datetime);
$stmt->execute();
$stmt->bind_result($slotCount);
$stmt->fetch();
$stmt->close();

if ($slotCount >= 2) {
    echo json_encode([
        'success' => false,
        'error' => 'This time slot is already at maximum capacity (2 patients)'
    ]);
    exit;
}

// ── Generate unique appointment code (10 chars alphanumeric) ───────────
function generateCode($conn, $length = 4) {
    $chars = '0123456789';
    do {
        $code = 'APT-';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $check = $conn->prepare("SELECT 1 FROM appointments WHERE appointment_code = ? LIMIT 1");
        $check->bind_param("s", $code);
        $check->execute();
        $check->store_result();
        $exists = $check->num_rows > 0;
        $check->close();
    } while ($exists);
    return $code;
}

$code = generateCode($conn);

// ── Get service name from services table ───────────────────────────────
$stmt = $conn->prepare("SELECT service_name FROM services WHERE id = ? LIMIT 1");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare service lookup failed']);
    exit;
}

$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();
$stmt->close();

if (!$service) {
    echo json_encode(['success' => false, 'error' => 'Invalid service selected']);
    exit;
}

$service_name = $service['service_name'];

// IMPORTANT: DATE TIME FIX
$date = trim($_POST['date'] ?? '');
$time = trim($_POST['time'] ?? '');

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode(['success' => false, 'error' => 'Invalid date format']);
    exit;
}

if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $time)) {
    echo json_encode(['success' => false, 'error' => 'Invalid time format']);
    exit;
}

$datetime = "$date $time";

// ── Insert the appointment ─────────────────────────────────────────────
$stmt = $conn->prepare("
    INSERT INTO appointments 
    (patient_name, email, contact, appointment_datetime, service, note, appointment_code, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare insert failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param(
    "sssssss", // ALL strings
    $patient_name,
    $_SESSION['user_email'],
    $contact,
    $datetime,
    $service_name,
    $note,
    $code
);

if ($stmt->execute()) {

    $appointment_id = $stmt->insert_id;

    // Notify admin about new patient appointment request
    $message = $patient_name . " requested an appointment for " . $service_name . 
           " on " . date("M d, Y g:i A", strtotime($datetime)) . 
           ". Code: " . $code;

    $notif = $conn->prepare("
        INSERT INTO notifications 
        (user_email, appointment_id, message, status, created_at)
        VALUES ('admin', ?, ?, 'unread', NOW())
    ");

    if ($notif) {
        $notif->bind_param("is", $appointment_id, $message);
        $notif->execute();
        $notif->close();
    }

    echo json_encode([
        'success' => true,
        'code'    => $code
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error'   => 'Failed to create appointment: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();