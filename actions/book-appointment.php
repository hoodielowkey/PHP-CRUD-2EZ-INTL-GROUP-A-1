<?php
include('../config/connOnly.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = trim($_POST['full_name']);
    $contact      = trim($_POST['contact']);
    $email        = trim($_POST['email']);

    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];

    // Combine into DATETIME
    $appointment_datetime = $date . " " . $time . ":00";

    // Get service name from service ID
    $service_id = (int)$_POST['service_id'];

    $service = "";

    $sql = "SELECT service_name FROM services WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $service_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $service = $row['service_name'];
    }

    // Concatenate notes
    $conditions = trim($_POST['conditions']);
    $allergies  = trim($_POST['allergies']);
    
    // Check if contact number already has a pending/active appointment
    $checkSql = "SELECT appointment_code
                 FROM appointments
                 WHERE contact = ?
                 LIMIT 1";
    
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "s", $contact);
    mysqli_stmt_execute($checkStmt);
    
    $checkResult = mysqli_stmt_get_result($checkStmt);
    
    if (mysqli_num_rows($checkResult) > 0) {
        header("Location: ../book-appointment.php?error=contact_exists");
        exit();
    }
    
    // Generate UNIQUE code for new patients
    $sql = "
        SELECT MAX(CAST(SUBSTRING(appointment_code, 4) AS UNSIGNED)) AS last_sn
        FROM appointments
        WHERE appointment_code LIKE 'NEW%'
    ";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    $sn = ($row['last_sn'] ?? 0) + 1;
    $appointment_code = "NEW" . $sn;

    $note = "Medical Conditions: " . $conditions .
            " / Allergies: " . $allergies;

    // Reject Sundays (server-side)
    if (date('w', strtotime($date)) == 0) {
        die("The clinic is closed on Sundays.");
    }

    // Insert appointment
    $sql = "INSERT INTO appointments
            (appointment_code, patient_name, contact, email, appointment_datetime, service, note)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $appointment_code,
        $patient_name,
        $contact,
        $email,
        $appointment_datetime,
        $service,
        $note
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../actions/appointment-success.php?code=" . urlencode($appointment_code));
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}