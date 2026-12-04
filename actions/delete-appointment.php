<?php
include '../config/connOnly.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['appointment_code'])) {
        die("Invalid request.");
    }

    $appointment_code = $_POST['appointment_code'];

    $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_code = ?");
    $stmt->bind_param("s", $appointment_code);

    if ($stmt->execute() && $stmt->affected_rows > 0) {

        echo "<script>
        alert('Appointment successfully deleted.');
        window.location.href='../appointments.php';
        </script>";

    } else {

        echo "<script>
        alert('Error: Appointment not found.');
        window.location.href='../appointments.php';
        </script>";

    }

    $stmt->close();
    $conn->close();
}
?>