<?php
include '../config/connOnly.php';

session_start();

if (isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    // Get patient name before deleting
    $stmt = $conn->prepare("SELECT patient_name FROM patients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $patient_name = $row['patient_name'];

        // Delete patient
        $delete = $conn->prepare("DELETE FROM patients WHERE id = ?");
        $delete->bind_param("i", $id);

        if ($delete->execute()) {

            // Log success
            $db_username = $_SESSION['user_name'];

            $action = "delete patient";
            $affected_data = $patient_name;
            $status = "success";

            $log = $conn->prepare("
                INSERT INTO logs (username, action, affected_data, status)
                VALUES (?, ?, ?, ?)
            ");

            $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
            $log->execute();
            $log->close();

            echo "<script>
                alert('Patient profile deleted.');
                window.location.href='../patients.php';
            </script>";

        } else {

            // Log failed delete
            $db_username = $_SESSION['user_name'];

            $action = "delete patient";
            $affected_data = $patient_name;
            $status = "failed";

            $log = $conn->prepare("
                INSERT INTO logs (username, action, affected_data, status)
                VALUES (?, ?, ?, ?)
            ");

            $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
            $log->execute();
            $log->close();

            echo "<script>
                alert('Error: Unable to delete patient.');
                window.location.href='../patients.php';
            </script>";
        }

    } else {

        echo "<script>
            alert('Patient not found.');
            window.location.href='../patients.php';
        </script>";
    }

} else {

    echo "<script>
        alert('Invalid request.');
        window.location.href='../patients.php';
    </script>";
}
?>