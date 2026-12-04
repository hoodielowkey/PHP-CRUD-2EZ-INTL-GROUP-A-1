<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
session_start();

include "sidebar.php";

// TOTAL REVENUE
$sqlTotal = "
    SELECT SUM(amount_paid) AS total_revenue
    FROM archive
    WHERE (status = 'Completed' OR status = 'Approved')
";
$resTotal = mysqli_query($conn, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($resTotal);
$total_revenue = $rowTotal['total_revenue'] ?? 0;

// THIS MONTH
$sqlMonth = "
    SELECT SUM(amount_paid) AS month_revenue
    FROM archive
    WHERE MONTH(appointment_datetime) = MONTH(CURDATE())
      AND YEAR(appointment_datetime) = YEAR(CURDATE())
      AND (status = 'Completed' OR status = 'Approved')
";
$resMonth = mysqli_query($conn, $sqlMonth);
$rowMonth = mysqli_fetch_assoc($resMonth);
$month_revenue = $rowMonth['month_revenue'] ?? 0;

// LAST MONTH
$sqlLastMonth = "
    SELECT SUM(amount_paid) AS last_month_revenue
    FROM archive
    WHERE MONTH(appointment_datetime) = MONTH(CURDATE() - INTERVAL 1 MONTH)
      AND YEAR(appointment_datetime) = YEAR(CURDATE() - INTERVAL 1 MONTH)
      AND (status = 'Completed' OR status = 'Approved')
";
$resLastMonth = mysqli_query($conn, $sqlLastMonth);
$rowLastMonth = mysqli_fetch_assoc($resLastMonth);
$last_month_revenue = $rowLastMonth['last_month_revenue'] ?? 0;

// TODAY
$sqlToday = "
    SELECT SUM(amount_paid) AS today_revenue
    FROM archive
    WHERE DATE(appointment_datetime) = CURDATE()
      AND (status = 'Completed' OR status = 'Approved')
";
$resToday = mysqli_query($conn, $sqlToday);
$rowToday = mysqli_fetch_assoc($resToday);
$today_revenue = $rowToday['today_revenue'] ?? 0;

// REVENUE RECORDS
$sqlRecords = "
    SELECT patient_name, appointment_datetime, service, status, amount_paid
    FROM archive
    WHERE amount_paid > 0
      AND (status = 'Completed' OR status = 'Approved')
    ORDER BY appointment_datetime DESC
";
$resRecords = mysqli_query($conn, $sqlRecords);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Revenue</title>
    <link rel="stylesheet" href="css/admin-page.css?v=<?php echo time(); ?>">
</head>

<body>

<button class="sidebar-toggle" aria-label="Toggle sidebar">☰</button>

<div class="main-content">

    <div class="nav-btns">
        <div class="nav-btn active">
            <a href="revenue.php">REVENUE</a>
        </div>

        <div class="nav-btn">
            <a href="dashboard.php">DASHBOARD</a>
        </div>
    </div>

    <div class="cards">

        <div class="card">
            <a>
                <h3>💰 Total Revenue</h3>
                <p>₱<?php echo number_format($total_revenue, 2); ?></p>
                <h3>All completed records</h3>
            </a>
        </div>

        <div class="card">
            <a>
                <h3>📅 This Month</h3>
                <p>₱<?php echo number_format($month_revenue, 2); ?></p>
                <h3>Current month revenue</h3>
            </a>
        </div>

        <div class="card">
            <a>
                <h3>📆 Last Month</h3>
                <p>₱<?php echo number_format($last_month_revenue, 2); ?></p>
                <h3>Previous month revenue</h3>
            </a>
        </div>

        <div class="card">
            <a>
                <h3>🦷 Today</h3>
                <p>₱<?php echo number_format($today_revenue, 2); ?></p>
                <h3>Today’s collected amount</h3>
            </a>
        </div>

    </div>

    <div class="panel">
        <h2>Revenue Records</h2>

        <div class="table-container">
            <table class="main-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Amount Paid</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($resRecords) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($resRecords)): ?>

                            <?php
                            $statusClass = strtolower(str_replace(' ', '-', $row['status']));
                            ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row['patient_name']); ?></td>

                                <td>
                                    <?php echo date("M d, Y", strtotime($row['appointment_datetime'])); ?>
                                </td>

                                <td><?php echo htmlspecialchars($row['service']); ?></td>

                                <td>
                                    <span class="status-pill status-<?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>

                                <td>
                                    ₱<?php echo number_format($row['amount_paid'], 2); ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">No revenue records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<script>
document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('active');
});
</script>

</body>
</html>