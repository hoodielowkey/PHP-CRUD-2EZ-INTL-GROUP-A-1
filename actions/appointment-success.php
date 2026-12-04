<?php
include('../config/connOnly.php');

if (!isset($_GET['code'])) {
    header("Location: book-appointment.php");
    exit();
}

$code = $_GET['code'];

$sql = "SELECT *
        FROM appointments
        WHERE appointment_code = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $code);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$row = mysqli_fetch_assoc($result)) {
    die("Appointment not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointment Submitted</title>

<link rel="stylesheet" href="css/style.css">

<style>
body{
    background:#121212;
    color:#fff;
    font-family:Arial;
}

.success-box{
    width:700px;
    max-width:95%;
    margin:60px auto;
    background:#1f1f1f;
    border-radius:12px;
    padding:30px;
}

.success-icon{
    font-size:60px;
    text-align:center;
    color:#28a745;
}

h2{
    text-align:center;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    padding:12px;
    border-bottom:1px solid #333;
}

td:first-child{
    font-weight:bold;
    width:220px;
}

.code{
    font-size:24px;
    color:#00d4ff;
    font-weight:bold;
}

.note{
    margin-top:25px;
    color:#ccc;
    line-height:1.6;
}

.btn{
    display:inline-block;
    margin-top:25px;
    background:#0d6efd;
    color:#fff;
    text-decoration:none;
    padding:12px 25px;
    border-radius:8px;
}
</style>

</head>

<body>

<div class="success-box">

<div class="success-icon">
✓
</div>

<h2>Appointment Successfully Submitted</h2>

<table>

<tr>
<td>Appointment Code</td>
<td class="code"><?php echo htmlspecialchars($row['appointment_code']); ?></td>
</tr>

<tr>
<td>Patient Name</td>
<td><?php echo htmlspecialchars($row['patient_name']); ?></td>
</tr>

<tr>
<td>Contact Number</td>
<td><?php echo htmlspecialchars($row['contact']); ?></td>
</tr>

<tr>
<td>Email Address</td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
</tr>

<tr>
<td>Appointment Date</td>
<td><?php echo date('F d, Y', strtotime($row['appointment_datetime'])); ?></td>
</tr>

<tr>
<td>Appointment Time</td>
<td><?php echo date('g:i A', strtotime($row['appointment_datetime'])); ?></td>
</tr>

<tr>
<td>Service</td>
<td><?php echo htmlspecialchars($row['service']); ?></td>
</tr>

<tr>
<td>Status</td>
<td><?php echo "Pending"; ?></td>
</tr>

<tr>
<td>Medical Notes</td>
<td><?php echo nl2br(htmlspecialchars($row['note'])); ?></td>
</tr>

</table>

<div class="note">

Your appointment request has been received.

Your appointment is currently <strong>Pending</strong> until confirmed by the clinic.

Please save your <strong>Appointment Code</strong>. You may use it when contacting the clinic regarding your appointment.

</div>

<a class="btn" href="../index.php">
Return to Home
</a>

</div>

</body>
</html>