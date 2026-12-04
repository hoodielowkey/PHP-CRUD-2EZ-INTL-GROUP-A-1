<?php

require_once "config/constant.php";

if (isset($_GET['patient_name']) && isset($_GET['appointment_code'])) {
    $patient_name = mysqli_real_escape_string($conn, $_GET['patient_name']);
    $appointment_code = mysqli_real_escape_string($conn, $_GET['appointment_code']);

    $row = null;

    // Check 'official'
    $sql1 = "SELECT * FROM official WHERE patient_name = '$patient_name' AND appointment_code = '$appointment_code'";
    $res1 = mysqli_query($conn, $sql1);

    if ($res1 && mysqli_num_rows($res1) > 0) {
        $row = mysqli_fetch_assoc($res1);
    } else {
        // Check 'appointments'
        $sql2 = "SELECT * FROM appointments WHERE patient_name = '$patient_name' AND appointment_code = '$appointment_code'";
        $res2 = mysqli_query($conn, $sql2);

        if ($res2 && mysqli_num_rows($res2) > 0) {
            $row = mysqli_fetch_assoc($res2);
        } else {
            // Check 'archive'
            $sql3 = "SELECT * FROM archive WHERE patient_name = '$patient_name' AND appointment_code = '$appointment_code'";
            $res3 = mysqli_query($conn, $sql3);

            if ($res3 && mysqli_num_rows($res3) > 0) {
                $row = mysqli_fetch_assoc($res3);
            } else {
                $row = null; // Not found in any table
            }
        }
    }


    if ($row) {
        echo "<div class='form-wrapper'>";
        echo "<a href='appointment-creation.php?page=view' style='display:inline-block; margin-bottom:10px; text-decoration:none; color:#00acc1;'>&larr; Back</a>";
        echo "<h2>Appointment Details</h2>";
        echo "<p><strong>Patient Name:</strong> " . htmlspecialchars($row['patient_name']) . ", " . htmlspecialchars($row['age']) . " years old</p>";
        echo "<p><strong>Date:</strong> " . date("F j, Y (D) @ g:i A", strtotime($row['appointment_datetime'])) . "</p>";
        echo "<p><strong>Service:</strong> " . htmlspecialchars($row['service']) . "</p>";
        echo "<p><strong>Note:</strong> " . htmlspecialchars($row['note']) . "</p>";
        
        $status = htmlspecialchars($row['status']);
        $icon = "";

        switch (strtolower($status)) {
            case "approved":
                $icon = "icon/approved.png";
                break;
            case "declined":
                $icon = "icon/declined.png";
                break;
            case "pending":
                $icon = "icon/pending.png";
                break;
            default:
                $icon = "icon/pending.png"; // fallback
        }

        echo "<div style='text-align: center; margin-top: 10px;'>";
        echo "<strong></strong> <img src='$icon' alt='$status icon' style='width: 20px; vertical-align: middle;'> $status";
        echo "</div>";

        echo "</div>";
    } else {
        // Redirect to page=none
        header("Location: appointment-creation.php?page=none");
        exit();
    }
} else {
    echo "<p style='color:red;'>Missing required data.</p>";
}
?>
