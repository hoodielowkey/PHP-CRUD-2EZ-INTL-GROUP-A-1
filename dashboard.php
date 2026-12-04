<!-- dashboard.php -->
<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSmile Dashboard</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/dashboard-analytics.css?v=<?php echo time(); ?>">
</head>

<!-- Hamburger / toggle button – only visible on mobile -->
<button class="sidebar-toggle" aria-label="Toggle sidebar">
    ☰
</button>

<body>
    <?php include "sidebar.php"; ?>
    
    <?php
    // Count total patients
    $patient_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total_patients FROM patients"
    );
    $patient_data = mysqli_fetch_assoc($patient_result);
    $total_patients = $patient_data["total_patients"] ?? 0;

    // Count total appointments
    $appt_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total_appointments FROM official"
    );
    $appt_data = mysqli_fetch_assoc($appt_result);
    $total_appointments = $appt_data["total_appointments"] ?? 0;

    // Count today's appointments
    $today = date("Y-m-d");
    $today_count_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS today_appt FROM official WHERE DATE(appointment_datetime) = '$today'"
    );
    $today_data = mysqli_fetch_assoc($today_count_result);
    $today_appointments = $today_data["today_appt"] ?? 0;

    // Fetch today's appointments
    $today_list_result = mysqli_query(
        $conn,
        "SELECT * FROM official WHERE DATE(appointment_datetime) = '$today' ORDER BY appointment_datetime ASC"
    );

    // Count today's requests
    $today2 = date("Y-m-d");
    $today_count_result2 = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS today_req FROM appointments"
    );
    $today_data2 = mysqli_fetch_assoc($today_count_result2);
    $today_requests = $today_data2["today_req"] ?? 0;

    // Fetch today's requests
    $today_list_result2 = mysqli_query(
        $conn,
        "SELECT * FROM appointments ORDER BY appointment_datetime ASC"
    );
    ?>
    
    <div class="top-left-controls">
        <div class="account-pane">
            <div class="account-dropdown">
                <?php
                $name = $full_name;
                
                $parts = array_values(array_filter(explode(' ', $name)));
                
                $firstInitial = strtoupper(substr($parts[0], 0, 1));
    
                $lastInitial = '';
    
                if (count($parts) > 1) {
                    $lastInitial = strtoupper(substr($parts[count($parts) - 1], 0, 1));
                }
                
                $initials = $firstInitial . $lastInitial;
                ?>
                
                <button class="account-btn">
                    
                    <div class="account-avatar">
                        <?php echo $initials; ?>
                    </div>
                
                    <span class="account-name">
                        <?php echo $name; ?>
                    </span>
                
                    <span class="account-arrow">⌄</span>
                </button>
                    
                <div class="account-menu">
                    <a href="accounts.php">Account</a>
                    <a href="confirm-logout.php">Logout</a>
                </div>
            </div>
        </div>
        
        <div class="notification-wrapper">
            <!-- Notification bell -->
            <a href="javascript:void(0)" id="notificationBell" class="notification-pane" title="Notifications">
                <div class="bell-container">
                    <span class="bell-symbol">🔔</span>
                    <span id="notifCount" class="badge" style="display:none;">0</span>
                </div>
            </a>
            
            <div id="notificationDropdown" class="notification-dropdown" style="display:none;">
                <div class="notif-header">
                    <h4>Notifications</h4>
                    <button id="markAllRead" class="small-btn">Mark all as read</button>
                </div>
            
                <div id="notifList" class="notif-list"></div>
            
                <div class="notif-footer">
                    <a href="notifications.php">View All</a>
                </div>
            </div>
        </div>
    </div> <!-- End of Top left account and notification pane -->
    
    <div class="main-content">

    <div class="cards">
        <div class="card">
        <a href="patients.php">
            <?php
            // New patients this month
            $sqlNewPatients = "
            SELECT COUNT(*) AS total
            FROM patients
            WHERE MONTH(created_at) = MONTH(CURDATE())
            AND YEAR(created_at) = YEAR(CURDATE())
            ";
            $newPatients = mysqli_fetch_assoc(mysqli_query($conn, $sqlNewPatients))['total'];
            ?>
            
            <h3>👥 Patients</h3>
            <p><?php echo number_format($total_patients); ?> total patients</p>
            <p style="color:#9AD872;">+<?php echo $newPatients; ?> this month</p>
        </a>
        </div>
        
        <div class="card">
        <a href="archive.php">
    
            <?php
    
            /* =====================================================
               TOTAL PROCEDURES
               ===================================================== */
    
            $sqlTotalProcedures = "
                SELECT COUNT(*) AS total
                FROM archive_procedures
            ";
    
            $resultTotalProcedures = mysqli_query($conn, $sqlTotalProcedures);
    
            $totalProcedures = 0;
    
            if ($resultTotalProcedures) {
                $rowTotalProcedures = mysqli_fetch_assoc($resultTotalProcedures);
                $totalProcedures = $rowTotalProcedures['total'] ?? 0;
            }
    
    
            /* =====================================================
               PROCEDURES THIS MONTH
               ===================================================== */
    
            $sqlMonthProcedures = "
                SELECT COUNT(*) AS total
                FROM archive_procedures
                WHERE MONTH(created_at) = MONTH(CURDATE())
                AND YEAR(created_at) = YEAR(CURDATE())
            ";
    
            $resultMonthProcedures = mysqli_query($conn, $sqlMonthProcedures);
    
            $monthProcedures = 0;
    
            if ($resultMonthProcedures) {
                $rowMonthProcedures = mysqli_fetch_assoc($resultMonthProcedures);
                $monthProcedures = $rowMonthProcedures['total'] ?? 0;
            }
    
            ?>
    
            <h3>🗓️ Procedures</h3>
    
            <p>
                <?php echo number_format($totalProcedures); ?> completed
            </p>
    
            <p style="color:#9AD872;">
                <?php echo number_format($monthProcedures); ?> this month
            </p>
    
        </a>
    </div>
        
        <!-- Revenue Code -->
        <?php
        /* Average Monthly Revenue */
        $monthlyRevenueQuery = mysqli_query($conn, "
            SELECT COALESCE(AVG(monthly_total),0) AS avg_monthly
            FROM (
                SELECT DATE_FORMAT(payment_date,'%Y-%m') AS month,
                       SUM(amount) AS monthly_total
                FROM archive_payments
                GROUP BY DATE_FORMAT(payment_date,'%Y-%m')
            ) t
        ");
        $avgMonthlyRevenue = mysqli_fetch_assoc($monthlyRevenueQuery)['avg_monthly'];
        
        /* Overall Revenue */
        $totalRevenueQuery = mysqli_query($conn, "
            SELECT COALESCE(SUM(amount),0) AS total
            FROM archive_payments
        ");
        $totalRevenue = mysqli_fetch_assoc($totalRevenueQuery)['total'];
        ?>
        
        <!-- Revenue Card -->
        <div class="card">
            <a href="metrics.php">
                <h3>💰 Revenue</h3>
                <p>PHP <?php echo number_format($totalRevenue, 2); ?></p>
                <h3>last month: PHP <?php echo number_format($avgMonthlyRevenue, 2); ?></h3>
            </a>
        </div>
        
        <div class="card">
            <?php
            $sqlNoShow = "
            SELECT 
            COUNT(*) as total,
            SUM(CASE 
                WHEN LOWER(status) LIKE '%no%show%' THEN 1 
                ELSE 0 
            END) as no_show
            FROM archive
            ";

            $resultNoShow = mysqli_query($conn, $sqlNoShow);
            $rowNoShow = mysqli_fetch_assoc($resultNoShow);

            $total_all = $rowNoShow["total"] ?? 0;
            $no_show = $rowNoShow["no_show"] ?? 0;

            $no_show_rate =
                $total_all > 0 ? round(($no_show / $total_all) * 100, 1) : 0;
            ?>
        <a>
            <h3>📊 No-Show Rate</h3>
            <p><?php echo $no_show_rate; ?>%</p>
            <h3><?php echo $no_show; ?> out of <?php echo $total_all; ?> missed</h3>
        </a>
        </div>

    </div> <!-- End of Cards -->
    
    <!-- NEW ANALYTICS SECTION -->

    <?php
    
    /* =========================================================
       PROCEDURES — LAST 14 DAYS
       ========================================================= */
    
    $procedureLabels = [];
    $procedureData = [];
    
    // Create the last 14 days with zero values first
    for ($i = 13; $i >= 0; $i--) {
    
        $date = date('Y-m-d', strtotime("-$i days"));
    
        $procedureLabels[] = date('M d', strtotime($date));
        $procedureData[] = 0;
    }
    
    
    // Get procedure counts
    $procedureSql = "
        SELECT
            DATE(ap.created_at) AS procedure_date,
            COUNT(*) AS total
        FROM archive_procedures ap
        INNER JOIN archive a
            ON a.id = ap.archive_id
        WHERE a.status = 'Completed'
          AND DATE(ap.created_at) >= CURDATE() - INTERVAL 13 DAY
        GROUP BY DATE(ap.created_at)
        ORDER BY DATE(ap.created_at)
    ";
    
    $procedureResult = mysqli_query($conn, $procedureSql);
    
    if ($procedureResult) {
    
        while ($row = mysqli_fetch_assoc($procedureResult)) {
    
            $date = date('M d', strtotime($row['procedure_date']));
    
            $index = array_search($date, $procedureLabels);
    
            if ($index !== false) {
                $procedureData[$index] = (int)$row['total'];
            }
        }
    }
    
    
    /* =========================================================
   PATIENT OVERVIEW
   ========================================================= */
    
    // Total registered patients
    $totalPatientsQuery = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM patients
    ");
    
    $totalPatients = mysqli_fetch_assoc($totalPatientsQuery)['total'];
    
    
    // New patients
    $newPatientsQuery = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM patients
        WHERE created_at >= CURDATE() - INTERVAL 30 DAY
    ");
    
    $newPatients = mysqli_fetch_assoc($newPatientsQuery)['total'];
    
    // Returning patients
    // Patients with more than one completed visit
    $returningPatientsQuery = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM (
            SELECT p.id
            FROM patients p
            INNER JOIN archive a
                ON a.patient_name = p.patient_name
            WHERE a.status = 'Completed'
            GROUP BY p.id
            HAVING COUNT(a.id) > 1
        ) AS returning_patients
    ");
    
    $returningPatients = mysqli_fetch_assoc($returningPatientsQuery)['total'];
    
    ?>

    <!-- NEW ANALYTICS SECTION -->

    <div class="dashboard-analytics">
    
        <!-- PROCEDURES CHART -->
        <div class="procedure-chart-card">
    
            <div class="analytics-card-header">
                <div>
                    <h3>Procedures</h3>
                    <span>Last 14 days</span>
                </div>
            </div>
    
            <div class="procedure-chart-container">
                <canvas id="procedureChart"></canvas>
            </div>
    
        </div>
    
    
        <!-- PATIENT OVERVIEW -->
        <div class="patient-overview-card">
    
            <div class="analytics-card-header">
                <div>
                    <h3>Patient Overview</h3>
                    <span>Current patient statistics</span>
                </div>
            </div>
    
    
            <div class="patient-overview-content">
    
                <div class="patient-doughnut-container">
                    <canvas id="patientChart"></canvas>
    
                    <div class="patient-chart-center">
                        <strong><?php echo number_format($totalPatients); ?></strong>
                        <span>Total</span>
                    </div>
                </div>
    
    
                <div class="patient-stat-list">
    
                    <div class="patient-stat">
                        <div class="patient-stat-icon new">
                            +
                        </div>
    
                        <div>
                            <span>New Patients</span>
                            <strong>
                                <?php echo number_format($newPatients); ?>
                            </strong>
                        </div>
                    </div>
    
    
                    <div class="patient-stat">
                        <div class="patient-stat-icon returning">
                            ↻
                        </div>
    
                        <div>
                            <span>Returning Patients</span>
                            <strong>
                                <?php echo number_format($returningPatients); ?>
                            </strong>
                        </div>
                    </div>
    
                </div>
    
            </div>
    
        </div>
    
    </div>
    
    <!-- tabs -->
    <div class="tabs-container">
        <?php
        $todayObj = new DateTime();
        
        // Get week offset from URL (default = 0)
        $weekOffset = isset($_GET['week']) ? (int)$_GET['week'] : 0;
        
        // If today is Sunday, move to next week automatically
        if ($todayObj->format('w') == 0 && !isset($_GET['week'])) {
            $weekOffset = 1;
        }
        
        // Get Monday of current week, then apply offset
        $monday = clone $todayObj;
        $monday->modify('monday this week');
        $monday->modify("$weekOffset week");
        ?>
        <!-- Week tab -->
        <div class="week-tab">
            <div class="week-tab-head">
                <h3>This Week</h3>
            </div>
            <div class="week-tab-body">
                <div class="week-info">
                
                <?php
                for ($i = 0; $i < 6; $i++) {
                    $currentDay = clone $monday;
                    $currentDay->modify("+$i day");
                
                    $dayName = strtoupper($currentDay->format("D"));
                    $dayNum = $currentDay->format("d");
                    $fullDate = $currentDay->format("Y-m-d");
                
                    $isToday = ($fullDate == date("Y-m-d")) ? "active" : "";
                
                    // Count appointments from official table for this day
                    $countSql = "
                        SELECT COUNT(*) AS total 
                        FROM official 
                        WHERE DATE(appointment_datetime) = '$fullDate'
                    ";
                    $countResult = mysqli_query($conn, $countSql);
                    $countRow = mysqli_fetch_assoc($countResult);
                    $appointmentCount = $countRow['total'] ?? 0;
                ?>
                    <div class="day-row <?php echo $isToday; ?>">
                        <div class="left">
                            <span><?php echo $dayName; ?></span>
                            <span><?php echo $dayNum; ?></span>
                        </div>
                
                        <div class="right">
                            <?php if ($appointmentCount > 0): ?>
                                <span style="color:white;">• <?php echo $appointmentCount; ?></span>
                                <span>Appointment<?php echo $appointmentCount > 1 ? 's' : ''; ?></span>
                            <?php else: ?>
                                <span>No</span>
                                <span>Appointments</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php } ?>
                
                </div>
            </div>
    
            <div class="week-tab-footer"><a href="block-dates.php">View Calendar</a></div>
        </div> <!-- End of Week tab -->
        
        <div class="appointments-tab">
        <!-- This is where Accepted, Request, Archived -->
        <!-- Archived are deleted/declined/finished appointments that gets transferred to collections after 24 hours -->
        <!-- Collection is where finished appointments or walk-ins are located -->
            <!-- TAB HEADER -->
            <div class="appORA">
                <button class="tab-btn active" data-tab="official">Official</button>
                <button class="tab-btn" data-tab="request">Request</button>
                <button class="tab-btn" data-tab="archive">Marked as done</button>
            </div>
        
            <div class="cards-wrapper">       
                    <!-- TAB CONTENT -->
                    <div class="tab-content active" id="official">
                        <?php include 'tab-official.php'; ?>
                    </div> <!-- tab-content -->
                    
                    <div class="tab-content" id="request">
                        <?php include 'tab-request.php'; ?>
                    </div>
                
                    <div class="tab-content" id="archive">
                        <?php include 'tab-archive.php'; ?>
                    </div>
            </div> <!-- cards wrapper -->
            
            <?php
            mysqli_data_seek($res, 0);
            while ($row = mysqli_fetch_assoc($res)) {
            
                $id = $row['id'];
                $patient_id = $row['patient_id'];
                $patient_name = $row['patient_name'];
                $email = $row['email'] ?? '';
                $contact = $row['contact'] ?? '';
                $gender = $row['gender'] ?? '';
                $address = $row['address'] ?? '';
                $birthdate = $row['birthdate'] ?? '';
                $created_at = $row['patient_created_at'] ?? '';
            ?>
            
            <div class="modal fade" id="patient-info<?= $id ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
            
                        <div class="modal-header">
                            <h4 class="modal-title">
                                <?= htmlspecialchars($patient_name) ?>
                            </h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
            
                        <div class="modal-body">
                            <?php $currentId = $id; include 'patient-profile.php'; ?>
                        </div>
            
                    </div>
                </div>
            </div>
            
            <?php } ?>
        </div> <!-- appointments tab -->
    </div> <!-- tabs container -->
    
    <?php include 'right-side-bar.php'; ?>
            
        </div> <!-- main content -->
    
<!-- APORA tab-container, switching script -->
<script>
const tabs = document.querySelectorAll(".tab-btn");
const contents = document.querySelectorAll(".tab-content");

tabs.forEach(btn => {
    btn.addEventListener("click", () => {

        // remove active from all buttons
        tabs.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        // hide all content
        contents.forEach(c => c.classList.remove("active"));

        // show selected
        const target = btn.getAttribute("data-tab");
        document.getElementById(target).classList.add("active");
    });
});
</script>
    
<!-- Sidebar toggle script -->
<script>
document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('active');
});
</script>

<!-- Account Pane Dropdown -->
<script src="js/admin-account-pane.js?v=<?php echo time(); ?>"></script>
<!-- Notification Bell Dropdown -->
<script src="js/admin-notification-bell.js?v=<?php echo time(); ?>"></script>
<!-- Right Side Bar JS -->
<script src="js/right-side-bar.js?v=<?php echo time(); ?>"></script>

</body>

<!-- Table scrollbar -->
<script>
document.querySelectorAll('.cards-wrapper').forEach(wrapper => {
    wrapper.addEventListener('wheel', (e) => {

        // only trigger when scrolling vertically
        if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
            e.preventDefault();
            wrapper.scrollLeft += e.deltaY;
        }

    }, { passive: false });
});
</script>

<!-- Profile View -->
<script>
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.print-profile-btn');
    if (!btn) return;

    const modal = btn.closest('.modal');
    const profile = modal.querySelector('.profile-modern');

    const printWindow = window.open('', '', 'width=900,height=700');

    printWindow.document.write(`
        <html>
        <head>
            <title>Print Patient Profile</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    color: #000;
                    padding: 30px;
                }

                .profile-actions,
                .print-profile-btn,
                .history-toggle {
                    display: none !important;
                }

                .profile-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 12px;
                    margin-bottom: 20px;
                }

                .profile-card {
                    border: 1px solid #ccc;
                    border-radius: 8px;
                    padding: 12px;
                }

                .profile-card.wide {
                    grid-column: span 2;
                }

                .profile-card span {
                    display: block;
                    font-size: 12px;
                    color: #555;
                    margin-bottom: 4px;
                }

                .profile-card strong {
                    font-size: 14px;
                    color: #000;
                }

                .history-image-box {
                    display: block !important;
                    margin-bottom: 20px;
                }

                .history-image-box img {
                    max-width: 100%;
                    height: auto;
                }

                .history-title {
                    margin-top: 20px;
                    font-size: 18px;
                }

                .history-item {
                    border-bottom: 1px solid #ddd;
                    padding: 10px 0;
                }

                .status-pill {
                    float: right;
                    border: 1px solid #aaa;
                    padding: 3px 8px;
                    border-radius: 10px;
                    font-size: 12px;
                }

                @page {
                    margin: 15mm;
                }
            </style>
        </head>
        <body>
            ${profile.innerHTML}
        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function() {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    };
});
</script>

<!-- Image Modal inside Patient Profile -->
<script>
function openImageModal(src) {

    document.getElementById('imageModal').style.display = 'flex';
    document.getElementById('modalImage').src = src;

}

document.querySelector('.image-close').addEventListener('click', function() {

    document.getElementById('imageModal').style.display = 'none';

});

document.getElementById('imageModal').addEventListener('click', function(e) {

    if (e.target === this) {
        this.style.display = 'none';
    }

});
</script>

<!-- Render first -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Analytics chart -->
<script>

const procedureLabels =
    <?php echo json_encode($procedureLabels); ?>;

const procedureData =
    <?php echo json_encode($procedureData); ?>;


/* =========================================================
   PROCEDURE LINE CHART
   ========================================================= */

const procedureCtx =
    document.getElementById('procedureChart');


new Chart(procedureCtx, {

    type: 'line',

    data: {

        labels: procedureLabels,

        datasets: [{

            label: 'Procedures',

            data: procedureData,

            borderWidth: 3,

            tension: 0.35,

            fill: false,

            pointRadius: 4,

            pointHoverRadius: 7

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            }

        },

        scales: {
            x: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.15)'
                }
            },
        
            y: {
                beginAtZero: true,
        
                grid: {
                    color: 'rgba(255, 255, 255, 0.15)'
                },
        
                ticks: {
                    precision: 0,
                    stepSize: 1
                }
            }
        }

    }

});


/* =========================================================
   PATIENT OVERVIEW CHART
   ========================================================= */

const patientCtx =
    document.getElementById('patientChart');


new Chart(patientCtx, {

    type: 'doughnut',

    data: {

        labels: [
            'New Patients',
            'Returning Patients'
        ],

        datasets: [{

            data: [
                <?php echo (int)$newPatients; ?>,
                <?php echo (int)$returningPatients; ?>
            ],

            borderWidth: 0

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: '72%',

        plugins: {

            legend: {
                display: false
            }

        }

    }

});

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</html>