<?php

if (!$conn) {
    die("Database connection failed.");
}

$currentlyLogged = $_SESSION['user_email'] ?? '';

function countAppointments($conn, $table, $email) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM $table WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['cnt'] ?? 0;
    $stmt->close();
    return $count;
}

$official_count = countAppointments($conn, 'official', $currentlyLogged);
$request_count  = countAppointments($conn, 'appointments', $currentlyLogged);
$archive_count  = countAppointments($conn, 'archive', $currentlyLogged);

$total_appointments = $official_count + $request_count + $archive_count;
?>

<h1>Hello, 
    <span style="overflow-wrap: break-word; word-wrap: break-word; word-break: break-word; display: inline-block; max-width: 100%;">
        <?php echo $username; ?>
    </span>
</h1>
<p style="color: gray;">Patient (since 2021)</p>
<p><strong>Total Appointments:</strong> <?= $total_appointments; ?></p>
<p><strong>Upcoming Appointment:</strong> <?= $official_count; ?></p>
