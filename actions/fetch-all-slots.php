<?php
include '../config/constant.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the year and month from query string (optional, default to current month)
$year  = $_GET['year'] ?? date('Y');
$month = $_GET['month'] ?? date('m');

$startHour = 9;
$endHour   = 17; // Clinic hours 9AM - 5PM

// Get all appointments in the month
$sql = "
    SELECT appointment_datetime
    FROM (
        SELECT appointment_datetime FROM appointments
        UNION ALL
        SELECT appointment_datetime FROM official
        UNION ALL
        SELECT appointment_datetime FROM archive
    ) AS all_appts
    WHERE YEAR(appointment_datetime) = ? AND MONTH(appointment_datetime) = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $year, $month);
$stmt->execute();
$stmt->bind_result($appointment_datetime);

$allAppointments = [];
while ($stmt->fetch()) {
    $allAppointments[] = $appointment_datetime;
}
$stmt->close();

// Initialize slots array
$slotsByDate = [];

// Generate slots for each day of the month
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

for ($day = 1; $day <= $daysInMonth; $day++) {
    $dateStr = sprintf("%04d-%02d-%02d", $year, $month, $day);
    $slotsByDate[$dateStr] = [];

    for ($hour = $startHour; $hour < $endHour; $hour++) {
        $startTime = sprintf("%02d:00", $hour);
        $endTime   = sprintf("%02d:00", $hour + 1);

        // Count appointments in this slot
        $count = 0;
        foreach ($allAppointments as $appt) {
            if (date('Y-m-d', strtotime($appt)) === $dateStr &&
                (int)date('H', strtotime($appt)) === $hour) {
                $count++;
            }
        }

        $slotsByDate[$dateStr][] = [
            "time"  => date("g:00 A", strtotime($startTime)) . " - " . date("g:00 A", strtotime($endTime)),
            "count" => $count
        ];
    }
}

// Return JSON
header('Content-Type: application/json');
echo json_encode($slotsByDate);
exit;
