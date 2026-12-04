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

    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link rel="stylesheet" href="css/admin-page.css">
    <link rel="stylesheet" href="css/charts.css">
</head>

<body>

<!-- Mobile Sidebar Toggle -->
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

<!-- =========================================================
     ACCOUNT + NOTIFICATION AREA
========================================================= -->

<div class="top-left-controls">

    <div class="account-pane">

        <div class="account-dropdown">

            <?php
            $name = $full_name;

            $parts = array_values(
                array_filter(
                    explode(' ', $name)
                )
            );

            $firstInitial = strtoupper(substr($parts[0] ?? '', 0, 1));

            $lastInitial = '';

            if (count($parts) > 1) {
                $lastInitial = strtoupper(
                    substr(
                        $parts[count($parts) - 1],
                        0,
                        1
                    )
                );
            }

            $initials = $firstInitial . $lastInitial;
            ?>

            <button class="account-btn">

                <div class="account-avatar">
                    <?php echo $initials; ?>
                </div>

                <span class="account-name">
                    <?php echo htmlspecialchars($name); ?>
                </span>

                <span class="account-arrow">
                    ⌄
                </span>

            </button>

            <div class="account-menu">
                <a href="accounts.php">Account</a>
                <a href="confirm-logout.php">Logout</a>
            </div>

        </div>

    </div>


    <!-- Notifications -->

    <div class="notification-wrapper">

        <a href="javascript:void(0)"
           id="notificationBell"
           class="notification-pane"
           title="Notifications">

            <div class="bell-container">

                <span class="bell-symbol">
                    🔔
                </span>

                <span id="notifCount"
                      class="badge"
                      style="display:none;">
                    0
                </span>

            </div>

        </a>


        <div id="notificationDropdown"
             class="notification-dropdown"
             style="display:none;">

            <div class="notif-header">

                <h4>
                    Notifications
                </h4>

                <button id="markAllRead"
                        class="small-btn">
                    Mark all as read
                </button>

            </div>


            <div id="notifList"
                 class="notif-list">
            </div>


            <div class="notif-footer">

                <a href="notifications.php">
                    View All
                </a>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     MAIN CONTENT
========================================================= -->

<div class="main-content">


    <!-- =====================================================
         PAGE NAVIGATION
    ====================================================== -->

    <div class="nav-btns">

        <div class="nav-btn">
            <a href="metrics.php">
                Analytics
            </a>
        </div>

        <div class="nav-btn active">
            <a href="charts.php">
                Charts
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

    <!-- ==============================
         REVENUE STATISTICS
    =============================== -->

    <?php

    $dailyRevenueQuery = mysqli_query(
        $conn,
        "
        SELECT COALESCE(AVG(daily_total),0) AS avg_daily
        FROM (
            SELECT
                DATE(payment_date) AS day,
                SUM(amount) AS daily_total
            FROM archive_payments
            GROUP BY DATE(payment_date)
        ) t
        "
    );

    $avgDailyRevenue =
        mysqli_fetch_assoc($dailyRevenueQuery)['avg_daily'] ?? 0;


    $monthlyRevenueQuery = mysqli_query(
        $conn,
        "
        SELECT COALESCE(AVG(monthly_total),0) AS avg_monthly
        FROM (
            SELECT
                DATE_FORMAT(payment_date,'%Y-%m') AS month,
                SUM(amount) AS monthly_total
            FROM archive_payments
            GROUP BY DATE_FORMAT(payment_date,'%Y-%m')
        ) t
        "
    );

    $avgMonthlyRevenue =
        mysqli_fetch_assoc($monthlyRevenueQuery)['avg_monthly'] ?? 0;


    $yearlyRevenueQuery = mysqli_query(
        $conn,
        "
        SELECT COALESCE(AVG(yearly_total),0) AS avg_yearly
        FROM (
            SELECT
                YEAR(payment_date) AS year,
                SUM(amount) AS yearly_total
            FROM archive_payments
            GROUP BY YEAR(payment_date)
        ) t
        "
    );

    $avgYearlyRevenue =
        mysqli_fetch_assoc($yearlyRevenueQuery)['avg_yearly'] ?? 0;


    $totalRevenueQuery = mysqli_query(
        $conn,
        "
        SELECT COALESCE(SUM(amount),0) AS total
        FROM archive_payments
        "
    );

    $totalRevenue =
        mysqli_fetch_assoc($totalRevenueQuery)['total'] ?? 0;

    ?>

    <!-- ==============================
         FILTERS
    =============================== -->

    <?php

    $filter_services =
        $_GET['filter_services'] ?? 'all';

    $filter_revenue =
        $_GET['filter_revenue'] ?? 'weekly';

    $filter_patients =
        $_GET['filter_patients'] ?? 'all';


    function chartsGetDateCondition($filter)
    {
        switch ($filter) {

            case 'all':
                return "1";

            case 'weekly':
                return "appointment_datetime >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";

            case 'monthly':
                return "appointment_datetime >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";

            case 'yearly':
                return "YEAR(appointment_datetime) = YEAR(CURDATE())";

            default:
                return "1";
        }
    }


    function chartsBuildFilterUrl($key, $value)
    {
        $params = $_GET;

        $params[$key] = $value;

        return '?' . http_build_query($params);
    }


    $date_condition_services =
        chartsGetDateCondition($filter_services);

    $date_condition_revenue =
        chartsGetDateCondition($filter_revenue);

    $date_condition_patients =
        chartsGetDateCondition($filter_patients);

    ?>


    <!-- ==============================
         CHART GRID
    =============================== -->

    <div class="charts-grid">


        <!-- ==========================
             TOP SERVICES
        =========================== -->

        <?php

        $sqlTotalServices = "
            SELECT COUNT(*) AS total
            FROM archive
            WHERE status = 'Completed'
            AND $date_condition_services
        ";

        $resultTotal =
            mysqli_query($conn, $sqlTotalServices);

        $rowTotal =
            mysqli_fetch_assoc($resultTotal);

        $total_services_all =
            $rowTotal['total'] ?? 0;


        $sql = "
            SELECT
                service,
                COUNT(*) AS total
            FROM archive
            WHERE status = 'Completed'
            AND $date_condition_services
            GROUP BY service
            ORDER BY total DESC
        ";

        $result = $conn->query($sql);

        $services = [];
        $counts = [];

        while ($row = $result->fetch_assoc()) {

            $services[] = $row['service'];
            $counts[] = $row['total'];

        }

        ?>


        <script>
            window.TOTAL_SERVICES =
                <?php echo $total_services_all; ?>;
        </script>


        <div class="charts-card">

            <div class="charts-card-header">

                <h3>Top Services Availed</h3>

                <div class="charts-filter">

                    <button
                        type="button"
                        class="charts-filter-button"
                    >
                        <?php echo ucfirst($filter_services); ?>
                        ▼
                    </button>

                    <div class="charts-filter-menu">

                        <a href="#"
                           class="charts-filter-btn"
                           data-filter="all">
                            All
                        </a>

                        <a href="#"
                           class="charts-filter-btn"
                           data-filter="weekly">
                            Weekly
                        </a>

                        <a href="#"
                           class="charts-filter-btn"
                           data-filter="monthly">
                            Monthly
                        </a>

                        <a href="#"
                           class="charts-filter-btn"
                           data-filter="yearly">
                            Yearly
                        </a>

                    </div>

                </div>

            </div>

            <div class="charts-canvas-container">
                <canvas id="serviceChart"></canvas>
            </div>

        </div>


        <!-- ==========================
             REVENUE COMPARISON
        =========================== -->

        <?php

        $labels = [];
        $this_year = [];
        $last_year = [];


        switch ($filter_revenue) {

            case 'weekly':

                for ($i = 6; $i >= 0; $i--) {

                    $date = date(
                        'Y-m-d',
                        strtotime("-$i days")
                    );

                    $labels[] = date(
                        'M d',
                        strtotime($date)
                    );


                    $sql1 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE(appointment_datetime) = '$date'
                        AND status='Completed'
                    ";

                    $res1 = mysqli_query($conn, $sql1);
                    $row1 = mysqli_fetch_assoc($res1);

                    $this_year[] =
                        (float)($row1['total'] ?? 0);


                    $lastDate = date(
                        'Y-m-d',
                        strtotime("$date -1 year")
                    );


                    $sql2 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE(appointment_datetime) = '$lastDate'
                        AND status='Completed'
                    ";

                    $res2 = mysqli_query($conn, $sql2);
                    $row2 = mysqli_fetch_assoc($res2);

                    $last_year[] =
                        (float)($row2['total'] ?? 0);
                }

            break;


            case 'monthly':

                for ($i = 29; $i >= 0; $i--) {

                    $date = date(
                        'Y-m-d',
                        strtotime("-$i days")
                    );

                    $labels[] = date(
                        'M d',
                        strtotime($date)
                    );


                    $sql1 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE(appointment_datetime) = '$date'
                        AND status='Completed'
                    ";

                    $res1 = mysqli_query($conn, $sql1);
                    $row1 = mysqli_fetch_assoc($res1);

                    $this_year[] =
                        (float)($row1['total'] ?? 0);


                    $lastDate = date(
                        'Y-m-d',
                        strtotime("$date -1 year")
                    );


                    $sql2 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE(appointment_datetime) = '$lastDate'
                        AND status='Completed'
                    ";

                    $res2 = mysqli_query($conn, $sql2);
                    $row2 = mysqli_fetch_assoc($res2);

                    $last_year[] =
                        (float)($row2['total'] ?? 0);
                }

            break;


            case '6months':

                for ($i = 5; $i >= 0; $i--) {

                    $month = date(
                        'Y-m',
                        strtotime("-$i months")
                    );

                    $labels[] = date(
                        'M Y',
                        strtotime($month)
                    );


                    $sql1 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE_FORMAT(
                            appointment_datetime,
                            '%Y-%m'
                        ) = '$month'
                        AND status='Completed'
                    ";

                    $res1 = mysqli_query($conn, $sql1);
                    $row1 = mysqli_fetch_assoc($res1);

                    $this_year[] =
                        (float)($row1['total'] ?? 0);


                    $lastMonth = date(
                        'Y-m',
                        strtotime("$month -1 year")
                    );


                    $sql2 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE_FORMAT(
                            appointment_datetime,
                            '%Y-%m'
                        ) = '$lastMonth'
                        AND status='Completed'
                    ";

                    $res2 = mysqli_query($conn, $sql2);
                    $row2 = mysqli_fetch_assoc($res2);

                    $last_year[] =
                        (float)($row2['total'] ?? 0);
                }

            break;


            case 'lastyear':

                for ($m = 1; $m <= 12; $m++) {

                    $currentYear = date('Y');
                    $lastYear = $currentYear - 1;
                    $prevYear = $currentYear - 2;


                    $month =
                        $lastYear . '-' .
                        str_pad(
                            $m,
                            2,
                            '0',
                            STR_PAD_LEFT
                        );


                    $labels[] = date(
                        'M',
                        strtotime($month)
                    );


                    $sql1 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE_FORMAT(
                            appointment_datetime,
                            '%Y-%m'
                        ) = '$month'
                        AND status='Completed'
                    ";

                    $res1 = mysqli_query($conn, $sql1);
                    $row1 = mysqli_fetch_assoc($res1);

                    $this_year[] =
                        (float)($row1['total'] ?? 0);


                    $prevMonth =
                        $prevYear . '-' .
                        str_pad(
                            $m,
                            2,
                            '0',
                            STR_PAD_LEFT
                        );


                    $sql2 = "
                        SELECT SUM(amount_paid) AS total
                        FROM archive
                        WHERE DATE_FORMAT(
                            appointment_datetime,
                            '%Y-%m'
                        ) = '$prevMonth'
                        AND status='Completed'
                    ";

                    $res2 = mysqli_query($conn, $sql2);
                    $row2 = mysqli_fetch_assoc($res2);

                    $last_year[] =
                        (float)($row2['total'] ?? 0);
                }

            break;
        }


        $total_this = array_sum($this_year);
        $total_last = array_sum($last_year);


        if ($total_last > 0) {

            $growth_percent =
                (
                    ($total_this - $total_last)
                    / $total_last
                ) * 100;

        } else {

            $growth_percent = 0;

        }


        $growth_percent =
            round($growth_percent, 1);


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


        <div class="charts-card charts-revenue-card">

            <div class="charts-card-header">

                <h3>
                    Revenue Comparison
                </h3>

                <div class="charts-growth">

                    Growth:
                    <?php echo $label_last; ?>

                    vs

                    <strong class="<?php
                        echo $growth_percent >= 0
                            ? 'growth-positive'
                            : 'growth-negative';
                    ?>">
                        <?php
                        echo ($growth_percent >= 0 ? '+' : '')
                             . $growth_percent;
                        ?>%
                    </strong>

                </div>


                <div class="charts-filter">

                    <button
                        type="button"
                        class="charts-filter-button"
                    >
                        <?php echo ucfirst($filter_revenue); ?>
                        ▼
                    </button>


                    <div class="charts-filter-menu">

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_revenue',
                                'weekly'
                            );
                        ?>">
                            Weekly
                        </a>

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_revenue',
                                'monthly'
                            );
                        ?>">
                            Monthly
                        </a>

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_revenue',
                                '6months'
                            );
                        ?>">
                            Last 6 Months
                        </a>

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_revenue',
                                'lastyear'
                            );
                        ?>">
                            Last Year
                        </a>

                    </div>

                </div>

            </div>


            <div class="charts-canvas-container charts-line-container">
                <canvas id="revenueChart"></canvas>
            </div>

        </div>


        <!-- ==========================
             PATIENT GROWTH
        =========================== -->

        <?php

        $growth_months = [];
        $growth_counts = [];


        $sqlGrowth = "
            SELECT
                DATE_FORMAT(
                    appointment_datetime,
                    '%b'
                ) AS month,

                COUNT(*) AS total

            FROM archive

            WHERE $date_condition_patients

            AND status='Completed'

            GROUP BY
                YEAR(appointment_datetime),
                MONTH(appointment_datetime)

            ORDER BY appointment_datetime
        ";


        $resultGrowth =
            mysqli_query($conn, $sqlGrowth);


        while ($row =
            mysqli_fetch_assoc($resultGrowth)) {

            $growth_months[] =
                $row['month'];

            $growth_counts[] =
                $row['total'];
        }

        ?>


        <div class="charts-card">

            <div class="charts-card-header">

                <h3>
                    Monthly Patient Growth
                </h3>


                <div class="charts-filter">

                    <button
                        type="button"
                        class="charts-filter-button"
                    >
                        <?php echo ucfirst($filter_patients); ?>
                        ▼
                    </button>


                    <div class="charts-filter-menu">

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_patients',
                                'weekly'
                            );
                        ?>">
                            Weekly
                        </a>

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_patients',
                                'monthly'
                            );
                        ?>">
                            Monthly
                        </a>

                        <a href="<?php
                            echo chartsBuildFilterUrl(
                                'filter_patients',
                                'yearly'
                            );
                        ?>">
                            Yearly
                        </a>

                    </div>

                </div>

            </div>


            <div class="charts-canvas-container">
                <canvas id="growthChart"></canvas>
            </div>

        </div>


        <!-- ==========================
             SERVICE REVENUE
        =========================== -->

        <?php

        $sqlServiceRevenue = "
            SELECT
                service,
                SUM(amount_paid) AS revenue

            FROM archive

            WHERE $date_condition_revenue

            GROUP BY service

            ORDER BY revenue DESC

            LIMIT 5
        ";


        $resultSR =
            mysqli_query(
                $conn,
                $sqlServiceRevenue
            );


        $sr_labels = [];
        $sr_values = [];


        while ($row =
            mysqli_fetch_assoc($resultSR)) {

            $sr_labels[] =
                $row['service'];

            $sr_values[] =
                $row['revenue'];
        }

        ?>


        <div class="charts-card">

            <div class="charts-canvas-container">
                <canvas id="serviceRevenueChart"></canvas>
            </div>

        </div>


        <!-- ==========================
             APPOINTMENT STATUS
        =========================== -->

        <?php

        $status_labels = [];
        $status_counts = [];


        $sqlStatus = "
            SELECT
                status,
                COUNT(*) AS total

            FROM archive

            GROUP BY status
        ";


        $resultStatus =
            mysqli_query(
                $conn,
                $sqlStatus
            );


        while ($row =
            mysqli_fetch_assoc($resultStatus)) {

            $status_labels[] =
                $row['status'];

            $status_counts[] =
                $row['total'];
        }

        ?>


        <div class="charts-card">

            <div class="charts-canvas-container">
                <canvas id="statusChart"></canvas>
            </div>

        </div>
        
        </div>


        <!-- ==========================
             PEAK HOURS
        =========================== -->

        <?php

        $hours = [];
        $hour_counts = [];


        $sqlHours = "
            SELECT
                HOUR(appointment_datetime) AS hour,
                COUNT(*) AS total

            FROM archive

            WHERE HOUR(appointment_datetime)
            BETWEEN 8 AND 16

            GROUP BY hour
        ";


        $resultHours =
            mysqli_query(
                $conn,
                $sqlHours
            );


        $hourData = [];


        while ($row =
            mysqli_fetch_assoc($resultHours)) {

            $hourData[$row['hour']] =
                $row['total'];
        }


        for ($h = 8; $h <= 16; $h++) {

            $hours[] =
                date(
                    "g A",
                    strtotime("$h:00")
                );

            $hour_counts[] =
                $hourData[$h] ?? 0;
        }

        ?>


        <div class="charts-card">

            <div class="charts-canvas-container">
                <canvas id="hourChart"></canvas>
            </div>

        </div>


    </div>

</div>


<!-- ==============================
     CHART.JS
================================ -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>

const chartTextColor = '#ffffff';
const chartGridColor = '#333333';


/* =================================
   TOP SERVICES
================================= */

const serviceCanvas =
    document.getElementById('serviceChart');

if (serviceCanvas) {

    const serviceCtx =
        serviceCanvas.getContext('2d');

    window.serviceChart =
        new Chart(serviceCtx, {

            type: 'pie',

            data: {

                labels:
                    <?php echo json_encode($services); ?>,

                datasets: [{

                    data:
                        <?php echo json_encode($counts); ?>,

                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40',
                        '#E91E63',
                        '#8BC34A',
                        '#FF5722',
                        '#03A9F4'
                    ]

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        position: 'right',

                        labels: {

                            color:
                                chartTextColor,

                            usePointStyle: true,

                            boxWidth: 10,

                            padding: 15

                        }

                    },

                    tooltip: {

                        callbacks: {

                            label:
                                function(context) {

                                const value =
                                    context.raw;

                                const total =
                                    window.TOTAL_SERVICES || 0;

                                const percent =
                                    total > 0
                                        ? (
                                            (value / total) * 100
                                        ).toFixed(1)
                                        : 0;

                                return `${context.label}: ${value} (${percent}%)`;
                            }

                        }

                    }

                }

            }

        });

}


/* =================================
   TOP SERVICES FILTER
================================= */

function loadTopServices(filter) {

    fetch(
        'get_top_services.php?filter='
        + encodeURIComponent(filter)
    )

    .then(response => response.json())

    .then(data => {

        if (!window.serviceChart) {
            return;
        }

        window.serviceChart.data.labels =
            data.services;

        window.serviceChart.data.datasets[0].data =
            data.counts;

        window.TOTAL_SERVICES =
            data.total;

        window.serviceChart.update();


        const button =
            document.querySelector(
                '.charts-filter-btn-services'
            );

        if (button) {

            button.innerText =
                filter.charAt(0).toUpperCase()
                + filter.slice(1)
                + ' ▼';

        }

    })

    .catch(error =>
        console.error(error)
    );

}


document
    .querySelectorAll('.charts-filter-btn')
    .forEach(btn => {

        btn.addEventListener(
            'click',
            function(e) {

                if (!this.dataset.filter) {
                    return;
                }

                e.preventDefault();

                loadTopServices(
                    this.dataset.filter
                );

            }
        );

    });


/* =================================
   SERVICE REVENUE
================================= */

const serviceRevenueCanvas =
    document.getElementById(
        'serviceRevenueChart'
    );

if (serviceRevenueCanvas) {

    new Chart(
        serviceRevenueCanvas.getContext('2d'),
        {

            type: 'bar',

            data: {

                labels:
                    <?php echo json_encode($sr_labels); ?>,

                datasets: [{

                    label: 'Revenue',

                    data:
                        <?php echo json_encode($sr_values); ?>,

                    backgroundColor:
                        '#FFC107'

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    title: {

                        display: true,

                        text:
                            'Most Profitable Services',

                        color:
                            chartTextColor

                    },

                    legend: {

                        labels: {

                            color:
                                chartTextColor

                        }

                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    },

                    y: {

                        ticks: {

                            color:
                                chartTextColor,

                            callback:
                                function(value) {

                                return '₱'
                                    + Number(value)
                                        .toLocaleString();

                            }

                        },

                        grid: {
                            color: chartGridColor
                        }

                    }

                }

            }

        }
    );

}


/* =================================
   PEAK HOURS
================================= */

const hourCanvas =
    document.getElementById('hourChart');

if (hourCanvas) {

    new Chart(
        hourCanvas.getContext('2d'),
        {

            type: 'bar',

            data: {

                labels:
                    <?php echo json_encode($hours); ?>,

                datasets: [{

                    label: 'Appointments',

                    data:
                        <?php echo json_encode($hour_counts); ?>,

                    backgroundColor:
                        '#FF9F40'

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    title: {

                        display: true,

                        text:
                            'Peak Appointment Hours',

                        color:
                            chartTextColor

                    },

                    legend: {

                        labels: {

                            color:
                                chartTextColor

                        }

                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    },

                    y: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    }

                }

            }

        }
    );

}


/* =================================
   APPOINTMENT STATUS
================================= */

const statusCanvas =
    document.getElementById('statusChart');

if (statusCanvas) {

    new Chart(
        statusCanvas.getContext('2d'),
        {

            type: 'pie',

            data: {

                labels:
                    <?php echo json_encode($status_labels); ?>,

                datasets: [{

                    data:
                        <?php echo json_encode($status_counts); ?>,

                    backgroundColor: [
                        '#4BC0C0',
                        '#FF6384',
                        '#FFCE56',
                        '#9966FF'
                    ]

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    title: {

                        display: true,

                        text:
                            'Appointment Status Distribution',

                        color:
                            chartTextColor

                    },

                    legend: {

                        labels: {

                            color:
                                chartTextColor

                        }

                    },

                    tooltip: {

                        callbacks: {

                            label:
                                function(context) {

                                const data =
                                    context.dataset.data;

                                const total =
                                    data.reduce(
                                        (a, b) => a + b,
                                        0
                                    );

                                const value =
                                    context.raw;

                                const percent =
                                    total > 0
                                        ? (
                                            (value / total) * 100
                                        ).toFixed(1)
                                        : 0;

                                return `${context.label}: ${value} (${percent}%)`;

                            }

                        }

                    }

                }

            }

        }
    );

}


/* =================================
   PATIENT GROWTH
================================= */

const growthCanvas =
    document.getElementById('growthChart');

if (growthCanvas) {

    new Chart(
        growthCanvas.getContext('2d'),
        {

            type: 'bar',

            data: {

                labels:
                    <?php echo json_encode($growth_months); ?>,

                datasets: [{

                    label: 'Patients',

                    data:
                        <?php echo json_encode($growth_counts); ?>,

                    backgroundColor:
                        '#36A2EB'

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    title: {

                        display: true,

                        text:
                            'Monthly Patient Growth',

                        color:
                            chartTextColor

                    },

                    legend: {

                        labels: {

                            color:
                                chartTextColor

                        }

                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    },

                    y: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    }

                }

            }

        }
    );

}


/* =================================
   REVENUE COMPARISON
================================= */

const revenueCanvas =
    document.getElementById('revenueChart');

if (revenueCanvas) {

    new Chart(
        revenueCanvas.getContext('2d'),
        {

            type: 'line',

            data: {

                labels:
                    <?php echo json_encode($labels); ?>,

                datasets: [

                    {

                        label:
                            '<?php echo $label_this; ?>',

                        data:
                            <?php echo json_encode($this_year); ?>,

                        borderColor:
                            '#00acc1',

                        backgroundColor:
                            'rgba(0, 172, 193, 0.1)',

                        tension: 0.3,

                        fill: true

                    },

                    {

                        label:
                            '<?php echo $label_last; ?>',

                        data:
                            <?php echo json_encode($last_year); ?>,

                        borderColor:
                            '#FF6384',

                        backgroundColor:
                            'rgba(255, 99, 132, 0.1)',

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

                        labels: {

                            color:
                                chartTextColor

                        }

                    },

                    title: {

                        display: true,

                        text:
                            'Revenue Comparison (<?php
                                echo $label_this;
                            ?> vs <?php
                                echo $label_last;
                            ?>)',

                        color:
                            chartTextColor

                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    },

                    y: {

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }

                    }

                }

            }

        }
    );

}

</script>

</div>

</body>
</html>