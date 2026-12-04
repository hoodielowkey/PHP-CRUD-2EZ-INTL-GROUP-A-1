<?php
include('../config/constant.php');

$range = $_GET['range'] ?? 'all';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';
$action = $_GET['action'] ?? 'print';

$where = "";

if ($range === 'this_month') {
    $where = "WHERE MONTH(appointment_datetime) = MONTH(CURDATE())
              AND YEAR(appointment_datetime) = YEAR(CURDATE())";
} elseif ($range === '3_months') {
    $where = "WHERE appointment_datetime >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)";
} elseif ($range === '6_months') {
    $where = "WHERE appointment_datetime >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)";
} elseif ($range === '12_months') {
    $where = "WHERE appointment_datetime >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)";
} elseif ($range === 'custom' && !empty($from_date) && !empty($to_date)) {
    $from = mysqli_real_escape_string($conn, $from_date);
    $to = mysqli_real_escape_string($conn, $to_date);

    $where = "WHERE DATE(appointment_datetime) BETWEEN '$from' AND '$to'";
}

$sql = "
    SELECT appointment_code, patient_name, contact, email, service,
           appointment_datetime, status, note, amount_paid, created_at
    FROM archive
    $where
    ORDER BY appointment_datetime DESC
";

$result = mysqli_query($conn, $sql);

if ($action === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="archive-records.csv"');

    $output = fopen("php://output", "w");

    fputcsv($output, [
        'Code',
        'Patient Name',
        'Contact',
        'Email',
        'Operation',
        'Appointment Date',
        'Status',
        'Notes',
        'Amount Paid',
        'Recorded On'
    ]);

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row['appointment_code'],
            $row['patient_name'],
            $row['contact'],
            $row['email'],
            $row['service'],
            date('M d, Y g:i A', strtotime($row['appointment_datetime'])),
            $row['status'],
            $row['note'],
            $row['amount_paid'],
            date('M d, Y g:i A', strtotime($row['created_at']))
        ]);
    }

    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Archive Records</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            color: #000;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .print-btn {
            margin-bottom: 20px;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">Print</button>

<h2>Archived Appointment Records</h2>

<div class="subtitle">
    SmartSmile Dental Clinic
</div>

<table>
    <tr>
        <th>Code</th>
        <th>Patient</th>
        <th>Contact</th>
        <th>Operation</th>
        <th>Date</th>
        <th>Status</th>
        <th>Amount Paid</th>
        <th>Recorded On</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['appointment_code']) ?></td>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['contact']) ?></td>
                <td><?= htmlspecialchars($row['service']) ?></td>
                <td><?= date('M d, Y g:i A', strtotime($row['appointment_datetime'])) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td>₱<?= number_format($row['amount_paid'], 2) ?></td>
                <td><?= date('M d, Y g:i A', strtotime($row['created_at'])) ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="8" style="text-align:center;">No records found.</td>
        </tr>
    <?php endif; ?>
</table>

<script>
window.onload = function () {
    window.print();
};
</script>

</body>
</html>