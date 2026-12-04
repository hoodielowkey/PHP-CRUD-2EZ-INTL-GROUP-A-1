<?php
include('../config/constant.php');

if (!isset($_GET['id'])) {
    header("Location: ../patients.php");
    exit();
}

$id = (int) $_GET['id'];

$patientSql = "SELECT patient_name FROM patients WHERE id = $id LIMIT 1";
$patientRes = mysqli_query($conn, $patientSql);

if (!$patientRes || mysqli_num_rows($patientRes) === 0) {
    header("Location: ../patients.php");
    exit();
}

$patient = mysqli_fetch_assoc($patientRes);
$patient_name = $patient['patient_name'];

$name = mysqli_real_escape_string($conn, $patient_name);

$archiveSql = "
    SELECT id
    FROM archive
    WHERE patient_name = '$name'
      AND status = 'Completed'
    LIMIT 1
";

$archiveRes = mysqli_query($conn, $archiveSql);

if ($archiveRes && mysqli_num_rows($archiveRes) > 0) {

    $update = mysqli_query($conn, "
        UPDATE patients
        SET verified = 'yes'
        WHERE id = $id
        LIMIT 1
    ");

    if ($update) {
    
        $db_username = $_SESSION['user_name'];
    
        $action = "verify patient";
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
            alert('Patient has been successfully verified.');
            window.location.href='../patients.php';
        </script>";
        exit();
    } else {
    
        $db_username = $_SESSION['user_name'];
    
        $action = "verify patient";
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
            alert('Failed to verify patient.');
            window.location.href='../patients.php';
        </script>";
        exit();
    }
}

header("Location: ../patients.php");
exit();
?>