<!-- block-dates.php -->
<?php
session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/connOnly.php'; // your DB connection

// Handle blocking specific times
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['block_time'])) {

    $date = trim($_POST['block_date']);
    $start = trim($_POST['start_time']);
    $end = trim($_POST['end_time']);
    $reason = trim($_POST['reason']);

    if (
        preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) &&
        $start < $end
    ) {

        $stmt = $conn->prepare("
            INSERT INTO blocked_times
            (blocked_date, start_time, end_time, reason)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssss",
            $date,
            $start,
            $end,
            $reason
        );

        $stmt->execute();
        $stmt->close();

        header("Location: block-dates.php");
        exit();
    }

}

// Handle form submit (add blocked date)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['block_date'])) {
    $date = trim($_POST['block_date']);
    $reason = trim($_POST['reason'] ?? '');

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $stmt = $conn->prepare("
            INSERT INTO blocked_dates
            (blocked_date, reason)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE
                reason = VALUES(reason)
        ");
        $stmt->bind_param("ss", $date, $reason);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM blocked_dates WHERE id = $id");
    header("Location: block-dates.php");
    exit;
}

// Fetch all blocked dates
$result = $conn->query("SELECT id, blocked_date, reason FROM blocked_dates ORDER BY blocked_date ASC");
$blocked = [];
while ($row = $result->fetch_assoc()) {
    $blocked[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Date Manager</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
    <link rel="stylesheet" href="css/calendar.css">
</head>

<!-- Hamburger / toggle button – only visible on mobile -->
<button class="sidebar-toggle" aria-label="Toggle sidebar">
    ☰
</button>

<body>
    
    <?php include 'sidebar.php'; ?>
    <?php include 'right-side-bar.php'; ?>
    
    <?php
    if (!$isAdmin && !$isDentist && !$isReceptionist && !$isAssistant) {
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
            <div class="nav-btn">
                <a href="official.php">
                    APPOINTMENTS
                </a>
            </div>
            
            <div class="nav-btn">
                <a href="request.php">
                    REQUESTS
                </a>
            </div>
            
            <div class="nav-btn">
                <a href="archive.php">
                    ARCHIVES
                </a>
            </div>
            
            <div class="nav-btn active">
                <a href="block-dates.php">
                    CALENDAR
                </a>
            </div>
            
            <!-- Statistics -->
        <?php
        $todayQuery = mysqli_query($conn, "
            SELECT COUNT(*) AS total 
            FROM official
            WHERE DATE(appointment_datetime) = CURDATE()
        ");
        $todayAppointments = mysqli_fetch_assoc($todayQuery)['total'];
        
        $upcomingQuery = mysqli_query($conn, "
            SELECT COUNT(*) AS total 
            FROM official
            WHERE DATE(appointment_datetime) > CURDATE()
        ");
        $upcomingAppointments = mysqli_fetch_assoc($upcomingQuery)['total'];
        
        $completedMonthQuery = mysqli_query($conn, "
            SELECT COUNT(*) AS total 
            FROM archive
            WHERE status = 'Approved'
            AND MONTH(appointment_datetime) = MONTH(CURDATE())
            AND YEAR(appointment_datetime) = YEAR(CURDATE())
        ");
        $completedThisMonth = mysqli_fetch_assoc($completedMonthQuery)['total'];
        
        $pendingQuery = mysqli_query($conn, "
            SELECT COUNT(*) AS total 
            FROM appointments
            WHERE status = 'Pending'
        ");
        $pendingRequests = mysqli_fetch_assoc($pendingQuery)['total'];
        ?>
        
            <div class="patients-stats">
                <div class="stat-box">
                    <span>Today</span>
                    <strong><?php echo $todayAppointments; ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Upcoming</span>
                    <strong><?php echo $upcomingAppointments; ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Pending</span>
                    <strong><?php echo $pendingRequests; ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Completed</span>
                    <strong><?php echo $completedThisMonth; ?></strong>
                </div>
            </div>
        </div>
        <div class="panel">

            <div class="calendar-wrapper">
        
                <!-- Calendar -->
                <div class="calendar">
        
                    <div class="calendar-header">
        
                        <button id="prevMonth" class="calendar-btn">◀</button>
        
                        <h2 id="calendarTitle"></h2>
        
                        <button id="nextMonth" class="calendar-btn">▶</button>
        
                    </div>
        
                    <div class="calendar-weekdays">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>
        
                    <div id="calendarGrid" class="calendar-grid"></div>
        
                </div>
        
                <!-- Blocked Dates -->
                <div class="blocked-summary">
        
                    <h3>Blocked Dates</h3>
        
                    <?php
                    $currentMonth = '';
        
                    foreach ($blocked as $row):
        
                        $month = date('F', strtotime($row['blocked_date']));
        
                        if ($month != $currentMonth):
        
                            if ($currentMonth != '') {
                                echo "</ul>";
                            }
        
                            $currentMonth = $month;
        
                            echo "<h4>" . strtoupper($month) . "</h4>";
                            echo "<ul class='blocked-list'>";
        
                        endif;
                    ?>
        
                        <li>
                            <strong><?= date('j', strtotime($row['blocked_date'])) ?></strong>
        
                            <?php if (!empty($row['reason'])): ?>
                                - <?= htmlspecialchars($row['reason']) ?>
                            <?php else: ?>
                                - Closed
                            <?php endif; ?>
                        </li>
        
                    <?php endforeach;
        
                    if (!empty($blocked)) {
                        echo "</ul>";
                    } else {
                        echo "<p>No blocked dates.</p>";
                    }
                    ?>
        
                </div>
        
            </div>
        
        </div>
        
        <!-- Modal for blocking -->
        <div class="modal fade" id="calendarModal" tabindex="-1">
        
            <div class="modal-dialog modal-dialog-centered">
        
                <div class="modal-content">
        
                    <div class="modal-header">
        
                        <h5 class="modal-title">
                            Block Schedule
                        </h5>
        
                        <button
                            type="button"
                            class="close"
                            data-dismiss="modal">
        
                            &times;
        
                        </button>
        
                    </div>
        
                    <div class="modal-body">

                        <h4 id="selectedDate"></h4>
                        
                        <div id="blockedInfo" class="alert alert-danger" style="display:none;">
                            <strong>Blocked</strong><br>
                            <span id="blockedReason"></span>
                        </div>
                        
                        <div id="blockedTimesList"
                             class="alert alert-warning"
                             style="display:none;">
                        
                            <div id="blockedTimesContent"></div>
                        
                        </div>
                        
                        <hr>
                    
                        <form id="blockDayForm" method="POST">
                    
                            <input
                                type="hidden"
                                name="block_date"
                                id="blockDateInput">
                    
                            <div class="form-group">
                    
                                <label>Reason</label>
                    
                                <input
                                    type="text"
                                    class="form-control"
                                    name="reason"
                                    placeholder="Optional">
                    
                            </div>
                    
                            <button
                                type="submit"
                                class="btn btn-danger btn-block">
                    
                                Block Entire Day
                    
                            </button>
                    
                        </form>
                    
                        <button
                            id="btnSpecificTime"
                            class="btn btn-warning btn-block mt-3">
                    
                            Block Specific Time
                    
                        </button>
                        
                        <button
                            id="btnUnblockDay"
                            class="btn btn-success btn-block"
                            style="display:none;">
                            Unblock Day
                        </button>
                    
                    </div>
                
                </div>
        
            </div>
        
        </div>
        
        <!-- Block Specific Time Modal -->
        <div class="modal fade" id="timeBlockModal" tabindex="-1">
        
            <div class="modal-dialog modal-dialog-centered">
        
                <div class="modal-content">
        
                    <div class="modal-header">
                        <h5 class="modal-title">Block Specific Time</h5>
        
                        <button type="button" class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>
        
                    <form id="timeBlockForm" method="POST">
        
                        <div class="modal-body">
        
                            <input type="hidden"
                                   name="block_date"
                                   id="timeBlockDate">
        
                            <div class="form-group">
                                <label>Date</label>
        
                                <input
                                    type="text"
                                    id="timeBlockDateDisplay"
                                    class="form-control"
                                    readonly>
                            </div>
        
                            <div class="form-group">
                                <label>Start Time</label>
        
                                <select
                                    class="form-control"
                                    name="start_time"
                                    id="startTime"
                                    required>
                                </select>
                            </div>
        
                            <div class="form-group">
                                <label>End Time</label>
        
                                <select
                                    class="form-control"
                                    name="end_time"
                                    id="endTime"
                                    required>
                                </select>
                            </div>
        
                            <div class="form-group">
                                <label>Reason</label>
        
                                <input
                                    type="text"
                                    class="form-control"
                                    name="reason"
                                    placeholder="Optional">
                            </div>
        
                        </div>
        
                        <div class="modal-footer">
        
                            <button
                                class="btn btn-warning btn-block"
                                type="submit"
                                name="block_time">
        
                                Block Time
        
                            </button>
        
                        </div>
        
                    </form>
        
                </div>
        
            </div>
        
        </div>
        
    </div> <!-- Main content -->
    
    <!-- Account Pane Dropdown -->
    <script src="js/admin-account-pane.js?v=<?php echo time(); ?>"></script>
    <!-- Notification Bell Dropdown -->
    <script src="js/admin-notification-bell.js?v=<?php echo time(); ?>"></script>
    <!-- Right Side Bar JS -->
    <script src="js/right-side-bar.js?v=<?php echo time(); ?>"></script>
    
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
    
    <!-- Calendar Script -->
    <script>
    const currentMonth = <?= date('n') ?>;
    const currentYear = <?= date('Y') ?>;
    </script>
    
    <script src="js/calendar.js"></script>
    </body>
</html>