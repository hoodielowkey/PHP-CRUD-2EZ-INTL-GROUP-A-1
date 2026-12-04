<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSmile Dashboard</title>
    <link rel="stylesheet" href="css/admin-page.css?v=<?php echo time(); ?>">
</head>

<body>
    
    <!-- Hamburger / toggle button – only visible on mobile -->
    <button class="sidebar-toggle" aria-label="Toggle sidebar">
        ☰
    </button>
    <?php include 'sidebar.php' ?>
    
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
    
    <?php
        // Count total patients
        $patient_result = mysqli_query($conn, "SELECT COUNT(*) AS total_patients FROM patients");
        $patient_data = mysqli_fetch_assoc($patient_result);
        $total_patients = $patient_data['total_patients'] ?? 0;
    
        // Count total appointments
        $appt_result = mysqli_query($conn, "SELECT COUNT(*) AS total_appointments FROM official");
        $appt_data = mysqli_fetch_assoc($appt_result);
        $total_appointments = $appt_data['total_appointments'] ?? 0;
    
        // Count today's appointments
        $today = date('Y-m-d');
        $today_count_result = mysqli_query($conn, "SELECT COUNT(*) AS today_appt FROM official WHERE DATE(appointment_datetime) = '$today'");
        $today_data = mysqli_fetch_assoc($today_count_result);
        $today_appointments = $today_data['today_appt'] ?? 0;
    
        // Fetch today's appointments
        $today_list_result = mysqli_query($conn, "SELECT * FROM official WHERE DATE(appointment_datetime) = '$today' ORDER BY appointment_datetime ASC");
        
        // Count today's requests
        $today2 = date('Y-m-d');
        $today_count_result2 = mysqli_query($conn, "SELECT COUNT(*) AS today_req FROM appointments");
        $today_data2 = mysqli_fetch_assoc($today_count_result2);
        $today_requests = $today_data2['today_req'] ?? 0;
    
        // Fetch today's requests
        $today_list_result2 = mysqli_query($conn, "SELECT * FROM appointments ORDER BY appointment_datetime ASC");

    ?>

    <div class="main-content">
        
        <!-- Filters for every graph with reusable functions-->
        <?php
        $filter_services = $_GET['filter_services'] ?? 'all';
        $filter_revenue = $_GET['filter_revenue'] ?? 'weekly';
        $filter_patients = $_GET['filter_patients'] ?? 'all';
        
        function getDateCondition($filter) {
            switch ($filter) {
                case 'all':
                    return "1"; // no filter (ALL data)
                case 'weekly':
                    return "appointment_datetime >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
                case 'monthly':
                    return "appointment_datetime >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
                case 'yearly':
                    return "YEAR(appointment_datetime) = YEAR(CURDATE())";
                default:
                    return "1"; // no filter (ALL data)
            }
        }
        
        function buildFilterUrl($key, $value) {
            $params = $_GET;
            $params[$key] = $value;
            return '?' . http_build_query($params);
        }
        
        $date_condition_services = getDateCondition($filter_services);
        $date_condition_revenue = getDateCondition($filter_revenue); // needed for service revenue
        $date_condition_patients = getDateCondition($filter_patients);
        ?>

        <?php

        /** Total Services Chart & Query **/
        $sqlTotalServices = "
        SELECT COUNT(*) as total
        FROM archive
        WHERE status = 'Completed'
        AND $date_condition_services
        ";
        
        $resultTotal = mysqli_query($conn, $sqlTotalServices);
        $rowTotal = mysqli_fetch_assoc($resultTotal);
        $total_services_all = $rowTotal['total'] ?? 0;

        // Query all services
        $sql = "SELECT service, COUNT(*) as total
                FROM archive
                WHERE status = 'Completed'
                AND $date_condition_services
                GROUP BY service
                ORDER BY total DESC";

        $result = $conn->query($sql);

        $services = [];
        $counts = [];
        while ($row = $result->fetch_assoc()) {
            $services[] = $row['service'];
            $counts[] = $row['total'];
        }
        ?>
        <!-- Pass it to JS -->
        <script>
        window.TOTAL_SERVICES = <?php echo $total_services_all; ?>;
        </script>

        <?php
        $filter_services = $_GET['filter_services'] ?? 'all'; // default to all
        ?>
        <div class="charts-wrapper">
            <!-- Top Services Availed -->
            <div class="chart-container">
                <div class="filter-dropdown">
                    <button class="dropdown-top-btn">
                        <?php echo ucfirst($filter_services); ?> ▼
                    </button>
                    <div class="dropdown-top-content">
                        <a href="#" class="filter-btn" data-filter="all">All</a>
                        <a href="#" class="filter-btn" data-filter="weekly">Weekly</a>
                        <a href="#" class="filter-btn" data-filter="monthly">Monthly</a>
                        <a href="#" class="filter-btn" data-filter="yearly">Yearly</a>
                    </div>
                </div>
                <canvas id="serviceChart"></canvas>
            </div>
                
                <!-- Revenue Line Chart -->
            <div class="chart-container" style="flex: 1; min-width: 450px;">
                <!-- Growth & Query -->
                <?php
                $labels = [];
                $this_year = [];
                $last_year = [];
                
                $filter_revenue = $_GET['filter_revenue'] ?? 'weekly';
                
                switch ($filter_revenue) {
                
                    // ✅ WEEKLY (last 7 days)
                    case 'weekly':
                        for ($i = 6; $i >= 0; $i--) {
                            $date = date('Y-m-d', strtotime("-$i days"));
                            $label = date('M d', strtotime($date));
                
                            $labels[] = $label;
                
                            // THIS YEAR
                            $sql1 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE(appointment_datetime) = '$date' 
                                     AND status='Completed'";
                            $res1 = mysqli_query($conn, $sql1);
                            $row1 = mysqli_fetch_assoc($res1);
                            $this_year[] = (float)($row1['total'] ?? 0);
                
                            // LAST YEAR
                            $lastDate = date('Y-m-d', strtotime("$date -1 year"));
                            $sql2 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE(appointment_datetime) = '$lastDate' 
                                     AND status='Completed'";
                            $res2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($res2);
                            $last_year[] = (float)($row2['total'] ?? 0);
                        }
                    break;
                
                
                    // ✅ MONTHLY (last 30 days)
                    case 'monthly':
                        for ($i = 29; $i >= 0; $i--) {
                            $date = date('Y-m-d', strtotime("-$i days"));
                            $label = date('M d', strtotime($date));
                
                            $labels[] = $label;
                
                            $sql1 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE(appointment_datetime) = '$date' AND status='Completed'";
                            $res1 = mysqli_query($conn, $sql1);
                            $row1 = mysqli_fetch_assoc($res1);
                            $this_year[] = (float)($row1['total'] ?? 0);
                
                            $lastDate = date('Y-m-d', strtotime("$date -1 year"));
                            $sql2 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE(appointment_datetime) = '$lastDate' AND status='Completed'";
                            $res2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($res2);
                            $last_year[] = (float)($row2['total'] ?? 0);
                        }
                    break;
                
                
                    // ✅ LAST 6 MONTHS (monthly grouping)
                    case '6months':
                        for ($i = 5; $i >= 0; $i--) {
                            $month = date('Y-m', strtotime("-$i months"));
                            $label = date('M Y', strtotime($month));
                
                            $labels[] = $label;
                
                            $sql1 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE_FORMAT(appointment_datetime,'%Y-%m') = '$month'
                                     AND status='Completed'";
                            $res1 = mysqli_query($conn, $sql1);
                            $row1 = mysqli_fetch_assoc($res1);
                            $this_year[] = (float)($row1['total'] ?? 0);
                
                            $lastMonth = date('Y-m', strtotime("$month -1 year"));
                            $sql2 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE_FORMAT(appointment_datetime,'%Y-%m') = '$lastMonth'
                                     AND status='Completed'";
                            $res2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($res2);
                            $last_year[] = (float)($row2['total'] ?? 0);
                        }
                    break;
                
                
                    // ✅ LAST YEAR ONLY
                    case 'lastyear':
                        for ($m = 1; $m <= 12; $m++) {
                    
                            $currentYear = date('Y');
                            $lastYear = $currentYear - 1;
                            $prevYear = $currentYear - 2;
                    
                            $month = $lastYear . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
                            $label = date('M', strtotime($month));
                    
                            $labels[] = $label;
                    
                            // LAST YEAR (main)
                            $sql1 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE_FORMAT(appointment_datetime,'%Y-%m') = '$month'
                                     AND status='Completed'";
                            $res1 = mysqli_query($conn, $sql1);
                            $row1 = mysqli_fetch_assoc($res1);
                            $this_year[] = (float)($row1['total'] ?? 0);
                    
                            // YEAR BEFORE LAST
                            $prevMonth = $prevYear . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
                            $sql2 = "SELECT SUM(amount_paid) as total FROM archive 
                                     WHERE DATE_FORMAT(appointment_datetime,'%Y-%m') = '$prevMonth'
                                     AND status='Completed'";
                            $res2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($res2);
                            $last_year[] = (float)($row2['total'] ?? 0);
                        }
                    break;
                }
                
                ?>
                <?php
                // ✅ Calculate Growth FIRST (before HTML)
                $total_this = array_sum($this_year);
                $total_last = array_sum($last_year);
                
                if ($total_last > 0) {
                    $growth_percent = (($total_this - $total_last) / $total_last) * 100;
                } else {
                    $growth_percent = 0;
                }
                
                $growth_percent = round($growth_percent, 1);
                
                // ✅ Year labels
                $currentYear = date('Y');
                $lastYear = $currentYear - 1;
                $prevYear = $currentYear - 2;
                
                if ($filter_revenue === 'lastyear') {
                    $label_this = (string)$lastYear;
                    $label_last = (string)$prevYear;
                } else {
                    $label_this = (string)$currentYear;
                    $label_last = (string)$lastYear;
                }
                ?>
                
                <div style="color:#fff; font-size:14px; margin-bottom:6px;">
                    Growth: 
                    <?php echo $label_last; ?>
                    vs
                    <strong style="color: <?php echo $growth_percent >= 0 ? '#4CAF50' : '#F44336'; ?>">
                        <?php echo ($growth_percent >= 0 ? '+' : '') . $growth_percent; ?>%
                    </strong>
                </div>
                <div class="filter-dropdown">
                    <button class="dropdown-top-btn">
                        <?php echo ucfirst($filter_revenue); ?> ▼
                    </button>
                    <div class="dropdown-top-content">
                        <a href="<?php echo buildFilterUrl('filter_revenue','weekly'); ?>">Weekly</a>
                        <a href="<?php echo buildFilterUrl('filter_revenue','monthly'); ?>">Monthly</a>
                        <a href="<?php echo buildFilterUrl('filter_revenue','6months'); ?>">Last 6 Months</a>
                        <a href="<?php echo buildFilterUrl('filter_revenue','lastyear'); ?>">Last Year</a>
                    </div>
                </div>
                <canvas id="revenueChart"></canvas>
            </div>
            
                <!-- Patient Growth Chart -->
            <div class="chart-container">
                <div class="filter-dropdown">
                    <button class="dropdown-top-btn">
                        <?php echo ucfirst($filter_patients); ?> ▼
                    </button>
                    <div class="dropdown-top-content">
                        <a href="<?php echo buildFilterUrl('filter_patients','weekly'); ?>">Weekly</a>
                        <a href="<?php echo buildFilterUrl('filter_patients','monthly'); ?>">Monthly</a>
                        <a href="<?php echo buildFilterUrl('filter_patients','yearly'); ?>">Yearly</a>
                    </div>
                </div>
                <canvas id="growthChart"></canvas>
            </div>
            
                <!-- Appointment Status Distribution -->
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
                <!-- Peak Appointment Hours -->
            <div class="chart-container">
                <canvas id="hourChart"></canvas>
            </div>
        </div>


    </div> <!-- End of Main Content -->

    <!-- Top Services Availed Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('serviceChart').getContext('2d');

    let serviceChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($services); ?>,
            datasets: [{
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: [
                    '#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF',
                    '#FF9F40','#E91E63','#8BC34A','#FF5722','#03A9F4'
                ]
            }]
        },
        options: {
            responsive: true,
            layout: {
                padding: {
                    right: 50
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Top Services Availed',
                    color: '#fff',
                    font: {
                        size: 16
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.raw;
                            const total = window.TOTAL_SERVICES || 0;
                            const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
        
                            return `${context.label}: ${value} (${percent}%)`;
                        }
                    }
                },
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10,
                        padding: 15,
                        color: '#fff',
        
                        generateLabels: function(chart) {
                            const data = chart.data;
                            const dataset = data.datasets[0];
                            const total = window.TOTAL_SERVICES || 0;
        
                            return data.labels.map((label, i) => {
                                const value = dataset.data[i] || 0;
                                const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
        
                                return {
                                    text: `${label} (${value} - ${percent}%)`,
                                    fillStyle: dataset.backgroundColor[i],
                                    strokeStyle: dataset.backgroundColor[i],
                                    fontColor: '#fff',
                                    hidden: chart.getDataVisibility(i) === false,
                                    index: i
                                };
                            });
                        }
                    }
                }
            }
        }
    });
    </script>
    
    <script>
    function loadTopServices(filter) {
        fetch('get_top_services.php?filter=' + filter)
            .then(response => response.json())
            .then(data => {
    
                serviceChart.data.labels = data.services;
                serviceChart.data.datasets[0].data = data.counts;
    
                window.TOTAL_SERVICES = data.total;
    
                serviceChart.update();
    
                document.querySelector('.dropdown-top-btn').innerText =
                    filter.charAt(0).toUpperCase() + filter.slice(1) + ' ▼';
            })
            .catch(error => console.error(error));
    }
    </script>
    
    <script>
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault(); // 🚫 stop scroll
            const filter = this.dataset.filter;
            loadTopServices(filter);
        });
    });
    </script>
    
    <!-- Most Profitable Services -->
    <?php
    $sqlServiceRevenue = "
        SELECT service, SUM(amount_paid) as revenue
        FROM archive
        WHERE $date_condition_revenue
        GROUP BY service
        ORDER BY revenue DESC
        LIMIT 5
        ";
    
    $resultSR = mysqli_query($conn, $sqlServiceRevenue);
    
    $sr_labels = [];
    $sr_values = [];
    
    while($row = mysqli_fetch_assoc($resultSR)){
        $sr_labels[] = $row['service'];
        $sr_values[] = $row['revenue'];
    }
    ?>
    
    <script>
        new Chart(document.getElementById('serviceRevenueChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($sr_labels); ?>,
                datasets: [{
                    label: 'Revenue',
                    data: <?php echo json_encode($sr_values); ?>,
                    backgroundColor: '#FFC107'
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Most Profitable Services',
                        color: '#fff'
                    },
                    legend: {
                        labels: {
                            color: '#fff'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '₱' + context.raw.toLocaleString(); // 💰 peso tooltip
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#fff' // ✅ X-axis labels white
                        },
                        grid: {
                            color: '#333'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#fff', // ✅ Y-axis labels white
                            callback: function(value) {
                                return '₱' + value.toLocaleString(); // 💰 peso on axis
                            }
                        },
                        grid: {
                            color: '#333'
                        }
                    }
                }
            }
        });
    </script>
    
    <!-- Peak Appointment Hours -->
    <?php

    $hours = [];
    $hour_counts = [];
    
    // fetch actual data
    $sqlHours = "
    SELECT 
        HOUR(appointment_datetime) as hour,
        COUNT(*) as total
    FROM archive
    WHERE HOUR(appointment_datetime) BETWEEN 8 AND 16
    GROUP BY hour
    ";
    $resultHours = mysqli_query($conn,$sqlHours);
    
    $data = [];
    while($row = mysqli_fetch_assoc($resultHours)){
        $data[$row['hour']] = $row['total'];
    }
    
    // fill missing hours
    for ($h = 8; $h <= 16; $h++) {
        $hours[] = date("g A", strtotime("$h:00")); // 8 AM format
        $hour_counts[] = $data[$h] ?? 0;
    }
    
    ?>
    
    <script>

    const ctxHour = document.getElementById('hourChart').getContext('2d');
    
    new Chart(ctxHour,{
        type:'bar',
        data:{
            labels: <?php echo json_encode($hours); ?>,
            datasets:[{
                label:'Appointments',
                data: <?php echo json_encode($hour_counts); ?>,
                backgroundColor:'#FF9F40'
            }]
        },
        options:{
            plugins:{
                title:{
                    display:true,
                    text:'Peak Appointment Hours',
                    color:'#fff'
                },
                legend:{
                    labels:{color:'#fff'}
                }
            },
            scales:{
                x:{
                    ticks:{color:'#fff'},
                    grid:{color:'#333'}
                },
                y:{
                    ticks:{color:'#fff'},
                    grid:{color:'#333'}
                }
            }
        }
    });
    
    </script>
    
    <!-- Appointment Status Distribution -->
    <?php

    $status_labels = [];
    $status_counts = [];
    
    $sqlStatus = "
    SELECT status, COUNT(*) as total
    FROM archive
    GROUP BY status
    ";
    
    $resultStatus = mysqli_query($conn,$sqlStatus);
    
    while($row = mysqli_fetch_assoc($resultStatus)){
        $status_labels[] = $row['status'];
        $status_counts[] = $row['total'];
    }
    
    ?>
    
    <script>

    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    
    new Chart(ctxStatus,{
        type:'pie',
        data:{
            labels: <?php echo json_encode($status_labels); ?>,
            datasets:[{
                data: <?php echo json_encode($status_counts); ?>,
                backgroundColor:[
                    '#4BC0C0',
                    '#FF6384',
                    '#FFCE56',
                    '#9966FF'
                ]
            }]
        },
        options:{
            plugins:{
                title:{
                    display:true,
                    text:'Appointment Status Distribution',
                    color:'#fff'
                },
                legend:{
                    labels:{color:'#fff'}
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const data = context.dataset.data;
                            const total = context.dataset.data.reduce((a,b)=>a+b,0);
                            const value = context.raw;
                            const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
        
                            return `${context.label}: ${value} (${percent}%)`;
                        }
                    }
                }
            }
        }
    });
    
    </script>
    
    <!-- Monthly Patient Growth Query -->
    <?php

    $growth_months = [];
    $growth_counts = [];
    
    $sqlGrowth = "
    SELECT 
    DATE_FORMAT(appointment_datetime,'%b') AS month,
    COUNT(*) AS total
    FROM archive
    WHERE $date_condition_patients
    AND status='Completed'
    GROUP BY YEAR(appointment_datetime), MONTH(appointment_datetime)
    ORDER BY appointment_datetime
    ";
    
    $resultGrowth = mysqli_query($conn,$sqlGrowth);
    
    while($row = mysqli_fetch_assoc($resultGrowth)){
        $growth_months[] = $row['month'];
        $growth_counts[] = $row['total'];
    }
    ?>

    <!-- Growth Chart -->
    <script>

    const ctxGrowth = document.getElementById('growthChart').getContext('2d');
    
    new Chart(ctxGrowth,{
        type:'bar',
        data:{
            labels: <?php echo json_encode($growth_months); ?>,
            datasets:[{
                label:'Patients',
                data: <?php echo json_encode($growth_counts); ?>,
                backgroundColor:'#36A2EB'
            }]
        },
        options:{
            responsive:true,
            plugins:{
                title:{
                    display:true,
                    text:'Monthly Patient Growth',
                    color:'#fff'
                },
                legend:{
                    labels:{color:'#fff'}
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const data = context.dataset.data;
                            const total = context.dataset.data.reduce((a,b)=>a+b,0);
                            const value = context.raw;
                            const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                
                            return `${value} visits (${percent}%)`;
                        }
                    }
                }
            },
            scales:{
                x:{
                    ticks:{color:'#fff'},
                    grid:{color:'#333'}
                },
                y:{
                    ticks:{color:'#fff'},
                    grid:{color:'#333'}
                }
            }
        }
    });
    
    </script>
    
    <script>
    // === Revenue Line Chart ===
    const ctxLine = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [
                {
                    label: '<?php echo $label_this; ?>',
                    data: <?php echo json_encode($this_year); ?>,
                    borderColor: '#00acc1',
                    backgroundColor: 'rgba(0, 172, 193, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: '<?php echo $label_last; ?>',
                    data: <?php echo json_encode($last_year); ?>,
                    borderColor: '#FF6384',
                    backgroundColor: 'rgba(255, 99, 132, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#fff' }
                },
                title: {
                    display: true,
                    text: 'Revenue Comparison (<?php echo $label_this; ?> vs <?php echo $label_last; ?>)',
                    color: '#fff'
                }
            },
            scales: {
                x: {
                    ticks: { color: '#fff' },
                    grid: { color: '#333' }
                },
                y: {
                    ticks: { color: '#fff' },
                    grid: { color: '#333' }
                }
            }
        }
    });
    </script>
    
    <script>
    document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    </script>
    
    <!-- Account Pane Dropdown -->
    <script src="js/admin-account-pane.js?v=<?php echo time(); ?>"></script>
    <!-- Notification Bell Dropdown -->
    <script src="js/admin-notification-bell.js?v=<?php echo time(); ?>"></script>

</body>
</html>