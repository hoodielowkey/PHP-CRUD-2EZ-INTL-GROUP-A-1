<?php

include('../config/constant.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_id = (int)$_POST['patient_id'];
    
    $uploadDir = '../uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $dbPath = null;

    // Option 1: Uploaded file
    if (isset($_FILES['gallery_image'])) {

        foreach ($_FILES['gallery_image']['tmp_name'] as $key => $tmpName) {
    
            if ($_FILES['gallery_image']['error'][$key] != 0) {
                continue;
            }
    
            $extension = strtolower(
                pathinfo($_FILES['gallery_image']['name'][$key], PATHINFO_EXTENSION)
            );
    
            $filename = 'history_' . $patient_id . '_' . uniqid() . '.' . $extension;
    
            $targetFile = $uploadDir . $filename;
    
            if (move_uploaded_file($tmpName, $targetFile)) {
    
                $dbPath = 'uploads/' . $filename;
                
                $stmt = $conn->prepare("
                    INSERT INTO patient_medical_history
                    (patient_id, image_path)
                    VALUES (?, ?)
                ");
                
                $stmt->bind_param("is", $patient_id, $dbPath);
                $stmt->execute();
                $stmt->close();
            }
    
        }
    
    }

    // Option 2: PC camera capture
    elseif (!empty($_POST['camera_capture'])) {

        $imageData = $_POST['camera_capture'];

        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);

        $decodedImage = base64_decode($imageData);

        if ($decodedImage !== false) {
            $filename = 'history_' . $patient_id . '_' . time() . '.jpg';
            $targetFile = $uploadDir . $filename;

            file_put_contents($targetFile, $decodedImage);

            $dbPath = 'uploads/' . $filename;
        }
    }

}

header('Location: ../patients.php');
exit;

?>