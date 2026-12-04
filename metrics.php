<!-- metrics.php -->
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Metrics & Analytics Page</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
</head>

<body>
    <!-- Hamburger / toggle button – only visible on mobile -->
    <button class="sidebar-toggle" aria-label="Toggle sidebar">
        ☰
    </button>
    <?php include 'sidebar.php'; ?>
    <?php include 'right-side-bar.php'; ?>
    
    <?php
    if (!$isAdmin && !$isDentist) {
        echo "<script>window.location.href='dashboard.php';</script>";
        exit();
    }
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

        <div class="nav-btns">
            <div class="nav-btn active">
                <a href="metrics.php">
                    Analytics
                </a>
            </div>
            
           
        
        <!-- Statistics -->
        <?php
        /* Average Daily Revenue */
        $dailyRevenueQuery = mysqli_query($conn, "
            SELECT COALESCE(AVG(daily_total),0) AS avg_daily
            FROM (
                SELECT DATE(payment_date) AS day,
                       SUM(amount) AS daily_total
                FROM archive_payments
                GROUP BY DATE(payment_date)
            ) t
        ");
        $avgDailyRevenue = mysqli_fetch_assoc($dailyRevenueQuery)['avg_daily'];
        
        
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
        
        
        /* Average Yearly Revenue */
        $yearlyRevenueQuery = mysqli_query($conn, "
            SELECT COALESCE(AVG(yearly_total),0) AS avg_yearly
            FROM (
                SELECT YEAR(payment_date) AS year,
                       SUM(amount) AS yearly_total
                FROM archive_payments
                GROUP BY YEAR(payment_date)
            ) t
        ");
        $avgYearlyRevenue = mysqli_fetch_assoc($yearlyRevenueQuery)['avg_yearly'];
        
        
        /* Overall Revenue */
        $totalRevenueQuery = mysqli_query($conn, "
            SELECT COALESCE(SUM(amount),0) AS total
            FROM archive_payments
        ");
        $totalRevenue = mysqli_fetch_assoc($totalRevenueQuery)['total'];
        ?>
        
            <div class="patients-stats">
                <div class="stat-box">
                    <span>Total Revenue</span>
                    <strong>₱<?php echo number_format($totalRevenue, 2); ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Avg. Daily</span>
                    <strong>₱<?php echo number_format($avgDailyRevenue, 2); ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Avg. Monthly</span>
                    <strong>₱<?php echo number_format($avgMonthlyRevenue, 2); ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Avg. Yearly</span>
                    <strong>₱<?php echo number_format($avgYearlyRevenue, 2); ?></strong>
                </div>
            </div>
        
        </div>
        
        <?php
        $range = $_GET['range'] ?? 'daily';
        
        $from_date = $_GET['from_date'] ?? '';
        $to_date   = $_GET['to_date'] ?? '';
        
        switch ($range) {
        
            case 'daily':
        
                // Last 30 days
                $sql = "
                    SELECT
                        DATE_FORMAT(created_at,'%b %d') AS label,
                        COUNT(*) AS total
                    FROM archive
                    WHERE status = 'Completed'
                    AND DATE(created_at) >= CURDATE() - INTERVAL 29 DAY
                    GROUP BY DATE(created_at)
                    ORDER BY DATE(created_at)
                ";
                
                $actualDates = [];
                
                for ($i = 29; $i >= 0; $i--) {
                
                    $date = date('Y-m-d', strtotime("-$i days"));
                
                    $actualDates[] = $date;
                }
        
                break;
        
            case 'weekly':

                $year = date('Y');
            
                $sql = "
                    SELECT
                        FLOOR((DAYOFYEAR(created_at)-1)/7)+1 AS week_no,
                        COUNT(*) AS total
                    FROM archive
                    WHERE status = 'Completed'
                    AND YEAR(created_at) = $year
                    GROUP BY week_no
                    ORDER BY week_no
                ";
            
                break;
        
        
            case 'monthly':
        
                // Current month
                $sql = "
                SELECT
                    DATE_FORMAT(created_at,'%Y-%m') AS ym,
                    DATE_FORMAT(created_at,'%b') AS label,
                    COUNT(*) AS total
                FROM archive
                WHERE status = 'Completed'
                AND created_at >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
                GROUP BY ym
                ORDER BY ym
                ";
                
                $actualDates = [];
                
                for ($i = 11; $i >= 0; $i--) {
                
                    $actualDates[] = date('Y-m-01', strtotime("-$i months"));
                }
                
                break;
                
            case 'custom':
                
                $sql = "
                SELECT
                    DATE(created_at) AS label,
                    COUNT(*) AS total
                FROM archive
                WHERE status = 'Completed'
                AND DATE(created_at)
                BETWEEN '$from_date' AND '$to_date'
                GROUP BY DATE(created_at)
                ORDER BY DATE(created_at)
                ";

                $start = new DateTime($from_date);
                $end   = new DateTime($to_date);
            
                $end->modify('+1 day');
            
                $period = new DatePeriod(
                    $start,
                    new DateInterval('P1D'),
                    $end
                );
            
                foreach ($period as $date){
                    
                    $label = $date->format('Y-m-d');
                    $actualDates[] = $label;
                    $labels[] = $label;
                    $data[] = 0;
            
                    $map[$label] = count($labels)-1;
                }
            
                break;
                
        }
        
        $result = mysqli_query($conn, $sql);
        
        if (!$result) {
            die("SQL Error: " . mysqli_error($conn));
        }
        
        switch ($range) {
        
            case 'daily':
        
                // Last 30 days
                for ($i = 29; $i >= 0; $i--) {
                
                    $label = date('M d', strtotime("-$i days"));
                
                    $labels[] = $label;
                    $data[] = 0;
                
                    $map[$label] = count($labels) - 1;
                }
        
                break;
        
            case 'weekly':

                $labels = [];
                $data = [];
                $map = [];
                $actualDates = [];
            
                $year = date('Y');
                $start = new DateTime("$year-01-01");
            
                for ($week = 1; $week <= 53; $week++) {
            
                    $labels[] = "W$week";
                    $data[] = 0;
            
                    $weekStart = clone $start;
                    $weekStart->modify('+' . (($week - 1) * 7) . ' days');
            
                    if ($weekStart->format('Y') != $year) {
                        break;
                    }
            
                    $actualDates[] = $weekStart->format('Y-m-d');
                    $map[$week] = count($actualDates) - 1;
                }
            
                break;
        
            case 'monthly':
        
        
                for ($i = 11; $i >= 0; $i--) {

                    $label = date('M', strtotime("-$i months"));
                
                    $labels[] = $label;
                    $data[] = 0;
                
                    $map[$label] = count($labels) - 1;
                }
        
                break;
        }
        
        while ($row = mysqli_fetch_assoc($result)) {

            if ($range == 'weekly') {
        
                $week = (int)$row['week_no'];
        
                if (isset($map[$week])) {
                    $data[$map[$week]] = (int)$row['total'];
                }
        
            } else {
        
                $label = $row['label'];
        
                if (isset($map[$label])) {
                    $data[$map[$label]] = (int)$row['total'];
                }
        
            }
        }
        ?>

        <div class="panel">
        
            <div class="d-flex align-items-center mb-3">

                <div class="btn-group">
            
                    <a href="?range=daily"
                       class="btn <?= ($range == 'daily') ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        Daily
                    </a>
            
                    <a href="?range=weekly"
                       class="btn <?= ($range == 'weekly') ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        Weekly
                    </a>
            
                    <a href="?range=monthly"
                       class="btn <?= ($range == 'monthly') ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        Monthly
                    </a>
            
                </div>
            
                <button
                    type="button"
                    class="add-btn ml-3"
                    data-toggle="modal"
                    data-target="#dateRangeModal">
                    Select Duration
                </button>
            
            </div>
        
            <div class="chart-container">
                <canvas id="patientsChart"></canvas>
            </div>
            
            <hr>
            
            <div id="selectedInfo" class="mt-4">

                <h4 id="selectedTitle">
                    Select a point on the chart
                </h4>
            
                <div class="patients-stats mb-3">
                    <div class="stat-box">
                        <span>Total Revenue</span>
                        <strong id="totalRevenue">₱0.00</strong>
                    </div>
            
                    <div class="stat-box">
                        <span>Total Patients</span>
                        <strong id="totalPatients">0</strong>
                    </div>
                </div>
            
                <table class="modal-table">
            
                    <thead>
            
                        <tr>
                            <th>Patient Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Procedure</th>
                            <th>Amount Paid</th>
                        </tr>
            
                    </thead>
            
                    <tbody id="patientTable">
            
                        <tr>
                            <td colspan="6" class="text-center">
                                Click a point on the chart.
                            </td>
                        </tr>
            
                    </tbody>
            
                </table>
            
            </div>
        
        </div>
        
    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- All Data -->
    <script>
    let selectedIndex = -1;
    
    const labels = <?php echo json_encode($labels); ?>;
    const patientCounts = <?php echo json_encode($data); ?>;
    const actualDates = <?php echo json_encode($actualDates); ?>;

    const ctx = document.getElementById('patientsChart');
    
    const patientsChart = new Chart(ctx,{
    
        type:'line',
    
        data:{
            labels:labels,
    
            datasets: [{
                label: 'Patients',
                data: patientCounts,
                borderWidth: 3,
                tension: .35,
                fill: false,
            
                pointRadius: (ctx) =>
                    ctx.dataIndex === selectedIndex ? 9 : 5,
            
                pointBackgroundColor: (ctx) =>
                    ctx.dataIndex === selectedIndex ? '#dc3545' : '#0d6efd',
            
                pointBorderColor: (ctx) =>
                    ctx.dataIndex === selectedIndex ? '#ffffff' : '#0d6efd',
            
                pointBorderWidth: (ctx) =>
                    ctx.dataIndex === selectedIndex ? 3 : 1,
            
                pointHoverRadius: 10
            }]
        },
    
        options:{
    
            responsive: true,
            maintainAspectRatio: false,
    
            plugins:{
                legend:{
                    display:false
                }
            },
            
            scales:{
                y:{
                    beginAtZero:true,
                    min:0,
                    max: 10,
                    ticks:{
                        precision:0,
                        stepSize:1
                    }
                }
            },
            
            interaction: {
                mode: 'nearest',
                intersect: true
            },
            
            onHover: (event, elements) => {
                event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
            },
    
            onClick:(event,elements)=>{
    
                if(elements.length===0)
                    return;
    
                const index=elements[0].index;
    
                const patients=patientCounts[index];

                selectedIndex = index;
                patientsChart.update();
    
                let formatted = "";

                <?php if ($range == "daily" || $range == "custom"): ?>
                
                const date = new Date(actualDates[index]);
                
                formatted = date.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                <?php elseif ($range == "weekly"): ?>
                
                const start = new Date(actualDates[index]);
                const end = new Date(start);
                end.setDate(end.getDate() + 6);
                
                formatted =
                    start.toLocaleDateString('en-US', {
                        month: 'long',
                        day: 'numeric'
                    }) +
                    " - " +
                    end.toLocaleDateString('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric'
                    });
                
                <?php elseif ($range == "monthly"): ?>
                
                const month = new Date(actualDates[index]);
                
                formatted = month.toLocaleDateString('en-US', {
                    month: 'long',
                    year: 'numeric'
                });
                
                <?php endif; ?>
                
                document.getElementById("selectedTitle").innerHTML = formatted;
    
                console.log(formatted);
    
                fetch(
    "actions/fetch-metrics-details.php?date=" +
    actualDates[index] +
    "&range=<?= $range ?>"
)
                .then(response => response.json())
                .then(data => {
                
                    document.getElementById("totalRevenue").innerHTML =
                        "₱" + Number(data.revenue).toLocaleString(undefined,{
                            minimumFractionDigits:2
                        });
                
                    document.getElementById("totalPatients").innerHTML =
                        data.patients.length;
                
                    let html = "";
                
                    if(data.patients.length===0){
                
                        html =
                        `<tr>
                            <td colspan="4" class="text-center">
                                No records found.
                            </td>
                        </tr>`;
                
                    }else{
                
                        data.patients.forEach(function(patient){
                
                            html += `
                            <tr>
                
                                <td>${patient.name}</td>
                
                                <td>${patient.date}</td>
                
                                <td>${patient.time}</td>
                                
                                <td>${
                                    patient.procedure_count > 1
                                        ? patient.service.split(', ')[0] + " (+" + (patient.procedure_count - 1) + " more)"
                                        : patient.service
                                }</td>
                                
                                <td>
                                    ₱${Number(patient.revenue).toLocaleString(undefined,{
                                        minimumFractionDigits:2
                                    })}
                                </td>
                
                            </tr>`;
                        });
                
                    }
                
                    document.getElementById("patientTable").innerHTML = html;
                
                });
    
            }
    
        }
    
    });
    
    </script>
    
    <div class="modal fade" id="dateRangeModal" tabindex="-1">

    <div class="modal-dialog">

            <div class="modal-content">
    
                <form method="GET">
    
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Select Date Range
                        </h5>
    
                        <button class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>
    
                    <div class="modal-body">
    
                        <input type="hidden" name="range" value="custom">
    
                        <div class="form-group">
    
                            <label>From</label>
    
                            <input
                                type="date"
                                class="form-control"
                                name="from_date"
                                required>
    
                        </div>
    
                        <div class="form-group">
    
                            <label>To</label>
    
                            <input
                                type="date"
                                class="form-control"
                                name="to_date"
                                required>
    
                        </div>
    
                    </div>
    
                    <div class="modal-footer">
    
                        <button
                            type="submit"
                            class="btn btn-primary">
                            Apply
                        </button>
    
                    </div>
    
                </form>
    
            </div>
    
        </div>
    
    </div>
    
    <!-- Sidebar toggle script -->
    <script>
    document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    </script>

    <!-- Bootstrap JS + dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <!-- Account Pane Dropdown -->
    <script src="js/admin-account-pane.js?v=<?php echo time(); ?>"></script>
    <!-- Notification Bell Dropdown -->
    <script src="js/admin-notification-bell.js?v=<?php echo time(); ?>"></script>
    <!-- Right Side Bar JS -->
    <script src="js/right-side-bar.js?v=<?php echo time(); ?>"></script>
    
    <!-- Save scroll position before leaving the page -->
    <script>
    
    window.addEventListener("beforeunload", function () {
        sessionStorage.setItem("metricsScrollY", window.scrollY);
    });
    
    // Restore scroll position after page loads
    window.addEventListener("load", function () {
        const scrollY = sessionStorage.getItem("metricsScrollY");
    
        if (scrollY !== null) {
            window.scrollTo({
                top: parseInt(scrollY),
                behavior: "instant"
            });
        }
    });
    </script>
    
</div>
    
</body>
</html>