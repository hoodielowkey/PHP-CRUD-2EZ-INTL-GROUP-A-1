<!-- logs.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartSmile Logs</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
    <link rel="stylesheet" href="css/patients.css">
</head>

<!-- Hamburger / toggle button – only visible on mobile -->
<button class="sidebar-toggle" aria-label="Toggle sidebar">
    ☰
</button>

<body>
<?php include "sidebar.php"; ?>
<?php include 'right-side-bar.php'; ?>

<?php
/* =========================
   Logs Statistics
========================= */

// Determine log visibility
include "role-check.php";

if ($isAdmin) {
    // Admin can see everything
    $logCondition = "1=1";
} else {
    // Other roles can only see their own logs
    $currentUser = mysqli_real_escape_string(
        $conn,
        $_SESSION['user_name'] ?? ''
    );

    $logCondition = "username = '$currentUser'";
}

// Total Logs
$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM logs
    WHERE $logCondition
");
$totalLogs = mysqli_fetch_assoc($result)['total'];

// Today's Logs
$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM logs
    WHERE $logCondition
      AND DATE(timestamp) = CURDATE()
");
$todayLogs = mysqli_fetch_assoc($result)['total'];

// This Week's Logs
$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM logs
    WHERE $logCondition
      AND YEARWEEK(timestamp, 1) = YEARWEEK(CURDATE(), 1)
");
$thisWeekLogs = mysqli_fetch_assoc($result)['total'];

// This Month's Logs
$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM logs
    WHERE $logCondition
      AND YEAR(timestamp) = YEAR(CURDATE())
      AND MONTH(timestamp) = MONTH(CURDATE())
");
$thisMonthLogs = mysqli_fetch_assoc($result)['total'];

// Failed Logs
$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM logs
    WHERE $logCondition
      AND status = 'failed'
");
$failedLogs = mysqli_fetch_assoc($result)['total'];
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
            <a href="accounts.php">
                ACCOUNTS
            </a>
        </div>
        <div class="nav-btn">
            <a href="services.php">
                OPERATIONS
            </a>
        </div>
        <div class="nav-btn active">
            <a href="logs.php">
                LOGS
            </a>
        </div>
        <div class="nav-btn">
            <?php if ($isAdmin): ?>
                <div class="nav-btn">
                    <a href="cron-jobs.php">
                        AUTOMATION
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Statistics -->
        <?php
        /* =========================
           Logs Statistics
        ========================= */
        
        // Total Logs
        $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM logs");
        $totalLogs = mysqli_fetch_assoc($result)['total'];
        
        // Today's Logs
        $result = mysqli_query($conn, "
            SELECT COUNT(*) AS total
            FROM logs
            WHERE DATE(timestamp) = CURDATE()
        ");
        $todayLogs = mysqli_fetch_assoc($result)['total'];
        
        // This Week's Logs (Monday–Sunday)
        $result = mysqli_query($conn, "
            SELECT COUNT(*) AS total
            FROM logs
            WHERE YEARWEEK(timestamp, 1) = YEARWEEK(CURDATE(), 1)
        ");
        $thisWeekLogs = mysqli_fetch_assoc($result)['total'];
        
        // This Month's Logs
        $result = mysqli_query($conn, "
            SELECT COUNT(*) AS total
            FROM logs
            WHERE YEAR(timestamp) = YEAR(CURDATE())
              AND MONTH(timestamp) = MONTH(CURDATE())
        ");
        $thisMonthLogs = mysqli_fetch_assoc($result)['total'];
        
        // failed
        $result = mysqli_query($conn, "
            SELECT COUNT(*) AS total
            FROM logs
            WHERE status = 'failed'
        ");
        $failedLogs = mysqli_fetch_assoc($result)['total'];
        
        ?>
        
        <div class="patients-stats">
            <div class="stat-box">
                <span>Today</span>
                <strong><?= $todayLogs ?></strong>
            </div>
        
            <div class="stat-box">
                <span>Failed</span>
                <strong><?= $failedLogs ?></strong>
            </div>
        
            <div class="stat-box">
                <span>This Month</span>
                <strong><?= $thisMonthLogs ?></strong>
            </div>
        
            <div class="stat-box">
                <span>Total Logs</span>
                <strong><?= $totalLogs ?></strong>
            </div>
        </div>
    </div>

    <div class="panel">
        <h2>Activity History</h2>
        
        <!-- Search Bar -->
        <?php
        $search = '';
        if (isset($_GET['search']) && trim($_GET['search']) !== '') {
            $search = mysqli_real_escape_string($conn, trim($_GET['search']));
        }
        ?>
        
        <?php
        $filter_columns = $_GET['filter_column'] ?? [];
        $filter_values  = $_GET['filter_value'] ?? [];
        
        $allowed_filters = [
            'username',
            'action',
            'affected_data',
            'timestamp',
            'status'
        ];
        
        $filters = [];
        $used_columns = [];
        
        for ($i = 0; $i < count($filter_columns); $i++) {
            $col = $filter_columns[$i] ?? '';
            $val = trim($filter_values[$i] ?? '');
        
            if (
                in_array($col, $allowed_filters) &&
                $val !== '' &&
                !in_array($col, $used_columns)
            ) {
                $filters[] = [
                    'column' => $col,
                    'value' => mysqli_real_escape_string($conn, $val)
                ];
        
                $used_columns[] = $col;
            }
        }
        ?>
        
        <!-- Search Form -->
        <form method="GET" class="form-inline mb-3">
        <div class="search">
            <div class="input-group" style="max-width: 400px; width: 100%;">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search by id, user, action, description, or timestamp ..." 
                       value="<?php echo htmlspecialchars($search ?? ''); ?>">
                <div class="input-group-append" style="display: block;">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </div>
            
            <div class="all-filters">
                <!-- Remove filters one by one -->
                <?php foreach ($filters as $removeIndex => $filter): ?>

                    <?php
                    $newColumns = [];
                    $newValues = [];
                
                    foreach ($filters as $index => $existingFilter) {
                        if ($index == $removeIndex) {
                            continue;
                        }
                
                        $newColumns[] = $existingFilter['column'];
                        $newValues[] = $existingFilter['value'];
                    }
                
                    $query = [];
                
                    if (!empty($search)) {
                        $query['search'] = $search;
                    }
                
                    if (!empty($newColumns)) {
                        $query['filter_column'] = $newColumns;
                        $query['filter_value'] = $newValues;
                    }
                
                    $query['page'] = 1;
                
                    $removeUrl = 'logs.php?' . http_build_query($query);
                    ?>
                
                    <a href="<?php echo $removeUrl; ?>" class="filter-plus-btn removeable-filter">
                        <?php echo htmlspecialchars($filter['column'] . ': ' . $filter['value']); ?>
                        <span>(x)</span>
                    </a>
                
                <?php endforeach; ?>
                
                <!-- Separate filter button -->
                <button type="button" class="filter-plus-btn" id="openFilterBtn">
                    Filter +
                </button>
                
                <?php if (!empty($search) || !empty($filters)): ?>
                    <button type="button" class="clear" onclick="window.location.href='logs.php'">
                        Clear All
                    </button>
                <?php endif; ?>
                
                <?php foreach ($filters as $filter): ?>
                    <input type="hidden" name="filter_column[]" value="<?php echo htmlspecialchars($filter['column']); ?>">
                    <input type="hidden" name="filter_value[]" value="<?php echo htmlspecialchars($filter['value']); ?>">
                <?php endforeach; ?>
                
                <div class="filter-popups">
                    <!-- First pop up -->
                    <div class="filter-menu" id="filterMenu">

                        <?php if (!in_array('username', $used_columns)): ?>
                            <button type="button" data-filter="username">User</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('action', $used_columns)): ?>
                            <button type="button" data-filter="action">Action</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('affected_data', $used_columns)): ?>
                            <button type="button" data-filter="affected_data">Data or Description</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('timestamp', $used_columns)): ?>
                            <button type="button" data-filter="timestamp">Timestamp</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('status', $used_columns)): ?>
                            <button type="button" data-filter="status">Status</button>
                        <?php endif; ?>
                    
                        <?php if (count($used_columns) === count($allowed_filters)): ?>
                            <div style="padding:10px;text-align:center;color:#888;">
                                No filters available
                            </div>
                        <?php endif; ?>
                    
                    </div>
            
                    <!-- Second pop up -->
                    <div class="filter-box" id="filterBox">
                        <div> <!-- Formerly form -->
                            <input type="hidden" name="filter_column[]" id="filterColumn">
                    
                            <label id="filterTitle">Filter</label>
                    
                            <div id="textFilterContainer">
                                <input type="text"
                                       name="filter_value[]"
                                       id="filterValue"
                                       class="form-control"
                                       placeholder="Enter value...">
                            </div>
                            
                            <div id="statusFilterContainer" style="display:none;">

                                <label>
                                    <input type="radio"
                                           name="status_choice"
                                           value="success">
                                    Success
                                </label>
                            
                                <label>
                                    <input type="radio"
                                           name="status_choice"
                                           value="failed">
                                    Failed
                                </label>
                            
                            </div>
                    
                            <div class="filter-actions">
                                <button type="button" class="btn btn-secondary" id="cancelFilter">Cancel</button>
                                <button type="submit" class="btn btn-primary">Apply Filter</button>
                            </div>
                    
                        </div>
                    </div>
                </div>
            </div> <!-- End of all-filters -->
            
            <!-- Preserve current page if needed, but usually better to reset to page 1 on new search -->
            <input type="hidden" name="page" value="1">
            
        </div> 
        </form>
        
        <?php
        // Allowed sortable columns
        $allowed_sort = [
            'id',
            'username',
            'action',
            'affected_data',
            'timestamp',
            'status'
        ];
        
        // Get sort column
        $sort = $_GET['sort'] ?? 'timestamp';
        
        // Prevent invalid column injection
        if (!in_array($sort, $allowed_sort)) {
            $sort = 'id';
        }
        
        // Toggle ASC / DESC
        $order = $_GET['order'] ?? 'DESC';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        // SQL
        $sql = "SELECT * FROM logs ORDER BY $sort $order";
        $res = mysqli_query($conn, $sql);
        ?>
        
        <?php
        function sortLink($column, $label, $sort, $order) {
            $query = $_GET;
            $query['sort'] = $column;
            $query['order'] = ($sort === $column && $order === 'ASC') ? 'DESC' : 'ASC';
            $query['page'] = 1;
        
            $icon = '↕';
            if ($sort === $column) {
                $icon = $order === 'ASC' ? '↑' : '↓';
            }
        
            return '<a class="sort-btn" href="?' . http_build_query($query) . '">' .
                   htmlspecialchars($label) .
                   ' <span class="sort-icon">' . $icon . '</span></a>';
        }
        ?>
        
        <div class="table-container">
            <table class="main-table">
                <tr>
                    <th><?php echo sortLink('id', 'ID', $sort, $order); ?></th>
                    <th><?php echo sortLink('username', 'Username', $sort, $order); ?></th>
                    <th><?php echo sortLink('action', 'Action', $sort, $order); ?></th>
                    <th><?php echo sortLink('affected_data', 'Data / Description', $sort, $order); ?></th>
                    <th><?php echo sortLink('timestamp', 'Timestamp', $sort, $order); ?></th>
                    <th><?php echo sortLink('status', 'Status', $sort, $order); ?></th>
                </tr>

                <?php
                // Pagination settings
                $limit = 10; // rows per page
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $start = ($page - 1) * $limit;
                
                // Count query
                $total_sql = "SELECT COUNT(*) FROM logs WHERE $logCondition";
                
                // Search
                if ($search !== '') { $total_sql .= " AND ( id LIKE '%$search%' OR username LIKE '%$search%' OR action LIKE '%$search%' OR affected_data LIKE '%$search%' OR timestamp LIKE '%$search%' OR status LIKE '%$search%' )"; }
                // Filters
                foreach ($filters as $filter) { $total_sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%'"; } $total_result = mysqli_query($conn, $total_sql) or die(mysqli_error($conn)); $total_row = mysqli_fetch_row($total_result); $total_records = $total_row[0]; $total_pages = ceil($total_records / $limit);
                // Main query
                $sql = "SELECT * FROM logs WHERE $logCondition";
                // Search
                if ($search !== '') { $sql .= " AND ( id LIKE '%$search%' OR username LIKE '%$search%' OR action LIKE '%$search%' OR affected_data LIKE '%$search%' OR timestamp LIKE '%$search%' OR status LIKE '%$search%' )"; }
                // Filters
                foreach ($filters as $filter) { $sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%'"; }
                // Sorting + Pagination
                $sql .= " ORDER BY $sort $order LIMIT $start, $limit"; $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>";
                        echo "<td>" .
                            htmlspecialchars($row["id"]) .
                            "</td>";
                        echo "<td>" .
                            htmlspecialchars($row["username"]) .
                            "</td>";
                        echo "<td>" .
                            htmlspecialchars($row["action"]) .
                            "</td>";
                        echo "<td>" .
                            htmlspecialchars($row["affected_data"]) .
                            "</td>";
                        echo "<td>" .
                            date("F j, Y g:i A", strtotime($row["timestamp"])) .
                            "</td>";

                        $status = htmlspecialchars($row["status"]);
                        $colorClass = "";

                        if ($status === "success") {
                            $colorClass = "status-success";
                        } elseif ($status === "failed") {
                            $colorClass = "status-failed";
                        } else {
                            $colorClass = "status-default";
                        }

                        echo "<td><span class='$colorClass'>$status</span></td>";

                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No logs available.</td></tr>";
                }
                ?>
            </table>
        </div>
        
        <div class="text-center text-muted mb-3">
            Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?>
            of <?= number_format($total_records) ?> logs
        </div>
        
        <div class="pagination">
        <?php
        $max_links = 10;
        
        $start_link = max(1, $page - floor($max_links / 2));
        $end_link = min($total_pages, $start_link + $max_links - 1);
        
        if ($end_link - $start_link < $max_links - 1) {
            $start_link = max(1, $end_link - $max_links + 1);
        }
        
        if ($page > 1) {
            $query = $_GET;
            $query['page'] = $page - 1;
        
            echo '<a href="?' . http_build_query($query) . '">« Prev</a>';
        }
        
        for ($i = $start_link; $i <= $end_link; $i++) {
            $query = $_GET;
            $query['page'] = $i;
        
            $active = ($i == $page) ? ' active' : '';
        
            echo '<a href="?' . http_build_query($query) . '" class="' . $active . '">' . $i . '</a>';
        }
        
        if ($end_link < $total_pages) {
            echo '<span>...</span>';
        
            $query = $_GET;
            $query['page'] = $total_pages;
        
            echo '<a href="?' . http_build_query($query) . '">' . $total_pages . '</a>';
        }
        
        if ($page < $total_pages) {
            $query = $_GET;
            $query['page'] = $page + 1;
        
            echo '<a href="?' . http_build_query($query) . '">Next »</a>';
        }
        ?>
</div>
    </div> <!-- End of panel -->
</div>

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
    
    <!-- Open Filter -->
    <script>
    const openFilterBtn = document.getElementById('openFilterBtn');
    const filterMenu = document.getElementById('filterMenu');
    const filterBox = document.getElementById('filterBox');
    const filterColumn = document.getElementById('filterColumn');
    const filterTitle = document.getElementById('filterTitle');
    const filterValue = document.getElementById('filterValue');
    const cancelFilter = document.getElementById('cancelFilter');
    
    openFilterBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        filterMenu.classList.toggle('active');
        filterBox.classList.remove('active');
    });
    
    filterMenu.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
    
            const column = this.dataset.filter;
            const label = this.textContent;
    
            const placeholders = {
                'username': 'Username or email address',
                'action': 'Login, logout, add, etc...',
                'affected_data': 'Data or description',
                'timestamp': 'YYYY-MM-DD',
                'status': 'Success or Failed'
            };
    
            filterColumn.value = column;
            filterTitle.textContent = 'Filter by ' + label;
            
            const textContainer = document.getElementById('textFilterContainer');
            const statusContainer = document.getElementById('statusFilterContainer');
            
            if (column === 'status') {
                textContainer.style.display = 'none';
                statusContainer.style.display = 'block';
            } else {
                textContainer.style.display = 'block';
                statusContainer.style.display = 'none';
            
                filterValue.placeholder = placeholders[column] || 'Enter value...';
                filterValue.value = '';
            }
            
            filterBox.classList.add('active');
        });
    });
    
    cancelFilter.addEventListener('click', function () {
        filterBox.classList.remove('active');
    });
    
    document.addEventListener('click', function () {
        filterMenu.classList.remove('active');
        filterBox.classList.remove('active');
    });
    
    filterMenu.addEventListener('click', e => e.stopPropagation());
    filterBox.addEventListener('click', e => e.stopPropagation());
    </script>
    
    <!-- Status selector -->
    <script>
    document.querySelector('form.form-inline').addEventListener('submit', function () {
        
        if (filterColumn.value === 'status') {
            const selected = document.querySelector('input[name="status_choice"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
        }
    });
    </script>
    
    <!-- Bootstrap 4 JS + dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>