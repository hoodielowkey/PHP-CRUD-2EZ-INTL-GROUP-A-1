<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "config/constant.php"; // contains DB connection + session_start()

// Ensure user is logged in
if (!isset($_SESSION['user_email'])) {
    die("You must be logged in to book an appointment.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $service          = trim($_POST['service'] ?? '');
    $note             = trim($_POST['note'] ?? '');
    $appointment_code = trim($_POST['appointment_code'] ?? '');

    $appointment_datetime = (!empty($appointment_date) && !empty($appointment_time)) 
        ? $appointment_date . ' ' . $appointment_time 
        : '';

    if (empty($appointment_datetime) || empty($service)) {
        die("Please fill up all required fields.");
    }

    // ================================
    // BLOCK SUNDAYS
    // ================================
    $day = date('w', strtotime($appointment_datetime));

    if ($day == 0) {
        echo "<script>alert('Clinic is closed on Sundays.'); window.history.back();</script>";
        exit;
    }

    // ================================
    // BLOCK CUSTOM BLOCKED DATES
    // ================================
    $date_only = date('Y-m-d', strtotime($appointment_datetime));

    $stmtBlocked = $conn->prepare("SELECT blocked_date FROM blocked_dates WHERE blocked_date = ?");
    $stmtBlocked->bind_param("s", $date_only);
    $stmtBlocked->execute();
    $resultBlocked = $stmtBlocked->get_result();

    if ($resultBlocked->num_rows > 0) {
        echo "<script>alert('This date is blocked due to upcoming holidays. Please choose another date.'); window.history.back();</script>";
        exit;
    }

    // ================================
    // UPDATE APPOINTMENT
    // ================================
    $stmt = $conn->prepare("
        UPDATE appointments
        SET appointment_datetime = ?, service = ?, note = ?
        WHERE appointment_code = ?
    ");

    $stmt->bind_param("ssss", $appointment_datetime, $service, $note, $appointment_code);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment updated successfully.'); window.location.href='appointments.php';</script>";
    } else {
        echo "<script>alert('Error: Cannot edit booking details.'); window.location.href='appointments.php';</script>";
    }
}
?>