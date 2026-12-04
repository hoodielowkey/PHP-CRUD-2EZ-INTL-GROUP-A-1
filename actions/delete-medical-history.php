<?php

include('../config/constant.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_id = (int)$_POST['patient_id'];

    // Get current image path
    $stmt = $conn->prepare("
        SELECT medical_history_image
        FROM patients
        WHERE id = ?
    ");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $stmt->bind_result($imagePath);
    $stmt->fetch();
    $stmt->close();

    // Delete file
    if (!empty($imagePath)) {

        $fullPath = '../' . $imagePath;

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    // Remove path from database
    $stmt = $conn->prepare("
        UPDATE patients
        SET medical_history_image = NULL
        WHERE id = ?
    ");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: ../patients.php");
exit;