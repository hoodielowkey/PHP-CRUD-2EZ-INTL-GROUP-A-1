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

    // Combine date & time
    $appointment_datetime = (!empty($appointment_date) && !empty($appointment_time)) 
        ? $appointment_date . ' ' . $appointment_time 
        : '';

    // Validation
    if (empty($appointment_datetime) || empty($service)) {
        die("Please fill up all required fields.");
    }

    // Get patient info
    $email = $_SESSION['user_email'];
    $stmt = $conn->prepare("
        SELECT id, patient_name, contact 
        FROM patients 
        WHERE email = ?
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $patient_result = $stmt->get_result();

    if ($patient_result->num_rows === 0) {
        die("Patient record not found.");
    }

    $patient       = $patient_result->fetch_assoc();
    $id    = $patient['id']; // Now separate from appointment ID
    $patient_name  = $patient['patient_name'];
    $contact       = $patient['contact'];

    // Generate unique appointment code
    $appointment_code = 'APT' . strtoupper(bin2hex(random_bytes(4))); 

    // Insert appointment
    $stmt = $conn->prepare("
    INSERT INTO appointments 
    (patient_name, email, contact, appointment_datetime, service, note, status, appointment_code, patient_id)
    VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?, ?)
    ");
    $stmt->bind_param("sssssssi", $patient_name, $email, $contact, $appointment_datetime, $service, $note, $appointment_code, $id);


    if ($stmt->execute()) {
        echo "<script>alert('Appointment Booking Successful.'); window.location.href='patient-appointment-creation.php';</script>";
    } else {
        echo "<script>alert('Error Booking Appointment.'); window.location.href='patient-appointment-creation.php';</script>";
    }
}
?>
