<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="css/admin-page.css">
</head>
<body>
    <?php $currentlyLogged = $_SESSION['user_email']; ?>
    <?php include 'patient-sidebar.php' ?>
    
    <?php
    // Count from official
    $official_result = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM official WHERE email = '$currentlyLogged'");
    $official_data = mysqli_fetch_assoc($official_result);
    $official_count = $official_data['cnt'] ?? 0;
    
    // Count from request
    $request_result = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM appointments WHERE email = '$currentlyLogged'");
    $request_data = mysqli_fetch_assoc($request_result);
    $request_count = $request_data['cnt'] ?? 0;
    
    // Count from archive
    $archive_result = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM archive WHERE email = '$currentlyLogged'");
    $archive_data = mysqli_fetch_assoc($archive_result);
    $archive_count = $archive_data['cnt'] ?? 0;
    
    // Total
    $total_appointments = $official_count + $request_count + $archive_count;
    
    // Count completed appointments
    $completed = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM archive WHERE email = '$currentlyLogged' && status = 'Completed'");
    $completed_data = mysqli_fetch_assoc($completed);
    $completed_count = $completed_data['cnt'] ?? 0;
    
    // Count pending appointments
    $pending = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM appointments WHERE status = 'Pending'");
    $pending_data = mysqli_fetch_assoc($pending);
    $pending_count = $pending_data['cnt'] ?? 0;
    
    // Count Declined appointments
    $declined = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM archive WHERE email = '$currentlyLogged' && status = 'Declined'");
    $declined_data = mysqli_fetch_assoc($declined);
    $declined_count = $declined_data['cnt'] ?? 0;
    
    // Count Approved Appointments
    $approved = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM official WHERE email = '$currentlyLogged' && status = 'Approved'");
    $approved_data = mysqli_fetch_assoc($approved);
    $approved_count = $approved_data['cnt'] ?? 0;
    ?>
    
    <div class="main-content">
        <h1>Welcome, <?php echo $_SESSION['user_email'] ?? 'User'; ?></h1>

        <div class="cards">

            <div class="card">
            <a href="#">
                <h3>Total Appointments</h3>
                <p><?php echo $total_appointments; ?></p>
            </a>
            <h3>Approved: <?php echo $approved_count; ?></h3>
            <h3>Pending: <?php echo $pending_count; ?></h3>
            <h3>Completed: <?php echo $completed_count; ?></h3>
            <h3>Declined: <?php echo $declined_count; ?></h3>
            </div>

        </div> <!-- End of class CARDS -->

    </div>

</body>
</html>