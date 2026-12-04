<?php
include 'config/constant.php';

function generateAppointmentCode($length = 7) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $code;
}

// Ensure the code is unique
function getUniqueAppointmentCode($conn) {
    do {
        $code = generateAppointmentCode();
        $check = $conn->prepare("SELECT id FROM appointments WHERE appointment_code = ?");
        $check->bind_param("s", $code);
        $check->execute();
        $check->store_result();
    } while ($check->num_rows > 0);
    $check->close();
    return $code;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $patient_name = $_POST['patient_name'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $service = $_POST['service'];
    $note = $_POST['note'];
    $status = "Pending"; 

    $appointment_datetime = $_POST['appointment_date'] . ' ' . $_POST['appointment_time'] . ':00';

    // Generate unique code
    $appointment_code = getUniqueAppointmentCode($conn);

    // Prepare SQL with the new field
    $stmt = $conn->prepare("INSERT INTO appointments (appointment_code, patient_name, age, contact, email, appointment_datetime, service, note, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind 8 parameters now
    $stmt->bind_param("ssissssss", $appointment_code, $patient_name, $age, $contact, $email, $appointment_datetime, $service, $note, $status);

    // Execute
    if ($stmt->execute()) {
        include './actions/appReqEmail.php';
        echo "<script>alert('An email will be sent to you shortly. Your code is: $appointment_code'); window.location.href='./appointment-creation.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>
