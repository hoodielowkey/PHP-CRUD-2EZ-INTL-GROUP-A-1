<!-- archive.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Management</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
        
        <div class="nav-btn active">
            <a href="archive.php">
                ARCHIVES
            </a>
        </div>
        
        <div class="nav-btn">
            <a href="block-dates.php">
                CALENDAR
            </a>
        </div>
        
        <button class="add-btn" data-toggle="modal" data-target="#print-records-modal">
            Print Records
        </button>
        
        <!-- Print Modal --> 
        <div class="modal fade" id="print-records-modal" role="dialog"> 
            <div class="modal-dialog">
                <div class="modal-content">
        
                    <div class="modal-header">
                        <h4 class="modal-title">Print Records</h4> 
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
        
                    <div class="modal-body">
        
                        <form action="actions/print-archive.php" method="GET" target="_blank">
        
                            <label>Date Range</label>
                            <select name="range" class="form-control" id="dateRange" required>
                                <option value="all">Since the Beginning</option>
                                <option value="12_months">Last 12 Months</option>
                                <option value="30_days">Last 30 days</option>
                                <option value="7_days">Last 7 days</option>
                                <option value="custom">Custom Range</option>
                            </select>
        
                            <div id="customDateBox" style="display:none; margin-top:15px;">
                                <label>From</label>
                                <input type="date" name="from_date" class="form-control">
        
                                <label style="margin-top:10px;">To</label>
                                <input type="date" name="to_date" class="form-control">
                            </div>
        
                            <div style="margin-top:20px; display:flex; gap:10px;">
                                <button type="submit" name="action" value="print" class="btn btn-primary">
                                    Print
                                </button>
        
                                <button type="submit" name="action" value="csv" class="btn btn-success">
                                    Export CSV
                                </button>
                            </div>
        
                        </form>
        
                    </div>
                </div>
            </div>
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
    
    // Sort options
    $allowed_sort = [
        'id' => 'archive.id',
        'code' => 'archive.appointment_code',
        'patient' => 'archive.patient_name',
        'contact' => 'archive.contact',
        'email' => 'archive.email',
        'service' => 'archive.service',
        'date' => 'archive.appointment_datetime',
        'status' => 'archive.status',
        'amount_charged' => 'archive.amount_charged',
        'amount' => 'archive.amount_paid',
        'recorded' => 'archive.created_at'
    ];
    
    $sort = $_GET['sort'] ?? 'date';
    
    if (!array_key_exists($sort, $allowed_sort)) {
        $sort = 'date';
    }
    
    $order = $_GET['order'] ?? 'DESC';
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
    
    $sort_column = $allowed_sort[$sort];
    ?>

    <div class="panel">
        <h2>Archived Appointments</h2>
        
        <?php
        // Search handling
        $search = trim($_GET['search'] ?? '');
        $where_clause = '';
        $search_params = [];
        
        $filter_columns = $_GET['filter_column'] ?? [];
        $filter_values  = $_GET['filter_value'] ?? [];
        
        $allowed_filters = [
            'archive.status',
            'archive.service',
            'archive.appointment_datetime',
            'archive.created_at',
            'archive.amount_charged',
            'archive.amount_paid',
            'patients.gender'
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
                    'value' => $val
                ];
        
                $used_columns[] = $col;
            }
        }
        ?>
        
        <!-- Search Form -->
        <form method="GET" class="form-inline mb-3">
            <div class="input-group" style="max-width: 400px; width: 100%;">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search by patient name, service, code, status..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </div>
            
            <div class="all-filters">
                
            <?php
            $filterLabels = [
                'archive.status' => 'Status',
                'archive.service' => 'Operation',
                'archive.appointment_datetime' => 'Date Request',
                'archive.created_at' => 'Recorded On',
                'archive.amount_charged' => 'Amount Charged',
                'archive.amount_paid' => 'Amount Paid',
                'patients.gender' => 'Gender'
            ];
            ?>

    <?php foreach ($filters as $removeIndex => $filter): ?>
        <?php
        $newColumns = [];
        $newValues = [];

        foreach ($filters as $index => $existingFilter) {
            if ($index == $removeIndex) continue;

            $newColumns[] = $existingFilter['column'];
            $newValues[] = $existingFilter['value'];
        }

        $query = $_GET;
        $query['filter_column'] = $newColumns;
        $query['filter_value'] = $newValues;
        $query['page'] = 1;

        if (empty($newColumns)) {
            unset($query['filter_column']);
            unset($query['filter_value']);
        }

        $removeUrl = 'archive.php?' . http_build_query($query);
        ?>

        <a href="<?php echo $removeUrl; ?>" class="filter-plus-btn removeable-filter">
            <?php
            $label = $filterLabels[$filter['column']] ?? $filter['column'];
            echo htmlspecialchars($label . ': ' . $filter['value']);
            ?>
            <span>(x)</span>
        </a>
    <?php endforeach; ?>

    <button type="button" class="filter-plus-btn" id="openFilterBtn">
        Filter +
    </button>

    <?php if (!empty($search) || !empty($filters)): ?>
        <button type="button" class="clear" onclick="window.location.href='archive.php'">
            Clear All
        </button>
    <?php endif; ?>

    <?php foreach ($filters as $filter): ?>
        <input type="hidden" name="filter_column[]" value="<?php echo htmlspecialchars($filter['column']); ?>">
        <input type="hidden" name="filter_value[]" value="<?php echo htmlspecialchars($filter['value']); ?>">
    <?php endforeach; ?>

    <div class="filter-popups">
        <div class="filter-menu" id="filterMenu">
            <?php
            $filterOptions = [
                'patients.gender'               => 'Gender',
                'archive.status'                => 'Status',
                'archive.service'               => 'Operation',
                'archive.appointment_datetime'  => 'Date Request',
                'archive.created_at'            => 'Recorded On',
                'archive.amount_charged'        => 'Amount Charged',
                'archive.amount_paid'           => 'Amount Paid'
            ];
            
            foreach ($filterOptions as $key => $label) {
                if (!in_array($key, $used_columns)) {
                    echo '<button type="button" data-filter="' . $key . '">' . htmlspecialchars($label) . '</button>';
                }
            }
            ?>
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
                
                <div id="genderFilterContainer" style="display:none;">
                    <label style="margin-left:15px;">
                        <input type="radio" name="gender_choice" value="m">
                        Male
                    </label>
                
                    <label style="margin-left:15px;">
                        <input type="radio" name="gender_choice" value="f">
                        Female
                    </label>
                </div>
                
                <div id="statusFilterContainer" style="display:none;">
                    <label style="margin-left:15px;">
                        <input type="radio" name="status_choice" value="Completed">
                        Completed
                    </label>
                
                    <label style="margin-left:15px;">
                        <input type="radio" name="status_choice" value="No-show">
                        No-show
                    </label>
                
                    <label style="margin-left:15px;">
                        <input type="radio" name="status_choice" value="Declined">
                        Declined
                    </label>
                </div>
                
                <div id="serviceFilterContainer" style="display:none; max-height:250px; overflow-y:auto;">

                <?php
                $result = mysqli_query($conn, "
    SELECT service_name
    FROM services
    WHERE active = 'yes'
    ORDER BY service_name ASC
");

while ($row = mysqli_fetch_assoc($result)):
?>
    <label style="display:block; margin-left:15px;">
        <input
            type="radio"
            name="service_choice"
            value="<?php echo htmlspecialchars($row['service_name']); ?>">
        <?php echo htmlspecialchars($row['service_name']); ?>
    </label>
<?php endwhile; ?>
                
                </div>
        
                <div class="filter-actions">
                    <button type="button" class="btn btn-secondary" id="cancelFilter">Cancel</button>
                    <button type="submit" class="btn btn-primary">Apply Filter</button>
                </div>
        
            </div>
        </div>
    </div>
</div> <!-- end of all filters -->
            
<!-- Reset to page 1 when searching -->
<input type="hidden" name="page" value="1">
</form>

<div class="table-container">
<table class="main-table">
<tr>
    <th><?php echo sortLink('code', 'Code', $sort, $order); ?></th>
    <th><?php echo sortLink('patient', 'Patient Name', $sort, $order); ?></th>
    <th>contact</th>
    <th><?php echo sortLink('service', 'Operation', $sort, $order); ?></th>
    <th><?php echo sortLink('date', 'Date Request', $sort, $order); ?></th>
    <th>Time Request</th>
    <th><?php echo sortLink('status', 'Status', $sort, $order); ?></th>
    <th>Notes</th>
    <th><?php echo sortLink('amount', 'Amount Charged', $sort, $order); ?></th>
    <th><?php echo sortLink('amount', 'Amount Paid', $sort, $order); ?></th>
    <th><?php echo sortLink('recorded', 'Recorded On', $sort, $order); ?></th>
</tr>

<?php
// Make sure $conn is available (you probably include it somewhere)
if (!isset($conn)) {
    die("Database connection missing. Check includes/config.");
}

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$where_parts = [];
$search_params = [];

if ($search !== '') {
    $search_like = '%' . $search . '%';

    $where_parts[] = "(
        archive.patient_name LIKE ? OR
        archive.contact LIKE ? OR
        archive.email LIKE ? OR
        archive.appointment_code LIKE ?
    )";

    for ($i = 0; $i < 4; $i++) {
        $search_params[] = $search_like;
    }
}

foreach ($filters as $filter) {
    $where_parts[] = "{$filter['column']} LIKE ?";
    $search_params[] = '%' . $filter['value'] . '%';
}

$where_clause = '';

if (!empty($where_parts)) {
    $where_clause = " WHERE " . implode(" AND ", $where_parts);
}

// Main query
$sql = "
    SELECT 
        archive.*,
        patients.birthdate,
        patients.gender
    FROM archive
    LEFT JOIN patients
        ON archive.patient_name = patients.patient_name
        AND (
            archive.contact = patients.contact
            OR archive.contact = ''
            OR patients.contact = ''
        )
    $where_clause
    ORDER BY $sort_column $order
    LIMIT ?, ?
";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

if (!empty($search_params)) {
    $types = str_repeat('s', count($search_params)) . 'ii';
    $bind_params = array_merge([$types], $search_params, [$start, $limit]);
    call_user_func_array([$stmt, 'bind_param'], $bind_params);
} else {
    mysqli_stmt_bind_param($stmt, 'ii', $start, $limit);
}

if (!mysqli_stmt_execute($stmt)) {
    die("Execute failed: " . mysqli_stmt_error($stmt));
}

$res = mysqli_stmt_get_result($stmt);

// Total count query
$total_sql = "
    SELECT COUNT(*)
    FROM archive
    LEFT JOIN patients
        ON archive.patient_name = patients.patient_name
        AND (
            archive.contact = patients.contact
            OR archive.contact = ''
            OR patients.contact = ''
        )
    $where_clause
";
$total_stmt = mysqli_prepare($conn, $total_sql);

if (!empty($search_params)) {
    mysqli_stmt_bind_param($total_stmt, str_repeat('s', count($search_params)), ...$search_params);
} else {
    // No params needed
}

mysqli_stmt_execute($total_stmt);
$total_result = mysqli_stmt_get_result($total_stmt);
$total_row = mysqli_fetch_row($total_result);
$total_records = (int)$total_row[0];
$total_pages = ceil($total_records / $limit);
mysqli_stmt_close($total_stmt);
?>

<!-- Now the table body -->
<?php if (mysqli_num_rows($res) > 0): ?>
    <?php $sn = $start + 1; ?>
    <?php while ($rows = mysqli_fetch_assoc($res)): ?>
        <?php
        $id = $rows['id'];
        $patient_name = htmlspecialchars($rows['patient_name']);
        $appointment_code = htmlspecialchars($rows['appointment_code']);
        $birthdate = $rows['birthdate'] ?? null;
        $gender = $rows['gender'] ?? 'N/A';
        
        if (!empty($birthdate)) {
            $birthDateObj = new DateTime($birthdate);
            $todayObj = new DateTime();
            $age = $todayObj->diff($birthDateObj)->y;
        } else {
            $age = 'N/A';
        }
        $contact           = $rows['contact'];
        $email             = $rows['email'];
        $email_full = $rows['email'] ?? '';
        // Limit to 15 chars
        if (mb_strlen($email_full) > 15) {
            $email_short = mb_substr($email_full, 0, 15) . '...';
        } else {
            $email_short = $email_full;
        }
        // If appointment_datetime is not set, display blank
        if ($row['appointment_datetime'] == '0000-00-00 00:00:00' || empty($row['appointment_datetime'])) {
            $appointment_datetime = "";
            $date = "-";
            $time = "-";
        } else {
            $timestamp = strtotime($row['appointment_datetime']);
        
            // Separate
            $date = date('M d, Y', $timestamp);
            $time = date('g:i A', $timestamp);
            $appointment_datetime = date('F j, Y (D) @ g:i A', $timestamp);
        }
        $service = htmlspecialchars($rows['service']);
        // Seperate
        $timestamp2 = strtotime($rows['created_at']);
        $date2 = date('M d, Y', $timestamp2);
        $time2 = date('g:i A', $timestamp2);
        $reason = htmlspecialchars($rows['reason']);
        $status = htmlspecialchars($rows['status']);
        $amount_charged = $rows['amount_charged'] ?? 0;
        $amount_paid = $rows['amount_paid'] ?? 0;
        $note              = $rows['note'];
        ?>
        <tr>
            <td><?= htmlspecialchars($appointment_code) ?></td>
            <td><?= htmlspecialchars($patient_name) ?></td>
            <td>
                <?php echo htmlspecialchars($contact); ?><br>
            
                <span
                    class="note"
                    data-fullnote="<?php echo htmlspecialchars($email); ?>">
                    <?php echo htmlspecialchars(
                        strlen($email) > 15
                            ? substr($email, 0, 15) . '...'
                            : $email
                    ); ?>
                </span>
            </td>
            <td>
                <button class="btn-view" type="button"
                        data-toggle="modal"
                        data-target="#operationModal<?= $id ?>">
                    Summary
                </button>
                
                <div class="modal fade" id="operationModal<?= $id ?>" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                
                            <div class="modal-header">
                                <h4 class="modal-title">Operation Summary</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                
                            <div class="modal-body">
                                <?php
                                    $archive_id = $id;
                                    include './actions/operation-summary.php';
                                ?>
                            </div>
                
                        </div>
                    </div>
                </div>
            </td>
            <td><?= htmlspecialchars($date) ?></td>
            <td><?= htmlspecialchars($time) ?></td>
            <td>
                <span
                    style="min-width: 100px; cursor: pointer;"
                    class="status-pill status-<?php echo strtolower(str_replace(' ', '-', $status)); ?>"
                    onclick="showArchiveReason(<?php echo htmlspecialchars(json_encode($reason), ENT_QUOTES, 'UTF-8'); ?>)"
                    title="Click to view remarks"
                >
            
                    <?php if ($status === 'Completed'): ?>
                        ✓
                    <?php elseif ($status === 'No-show'): ?>
                        ⚠
                    <?php elseif ($status === 'Follow-up'): ?>
                        ↻
                    <?php else: ?>
                        ✕
                    <?php endif; ?>
            
                    <?php echo strtoupper($status); ?>
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <?php if (!empty(trim($note))): ?>
                        <button class="btn-view" type="button" 
                                data-toggle="modal" data-target="#view-note-<?= $id ?>">
                            View
                        </button>
                    <?php endif; ?>
                </div>
                <!-- View Note Modal -->
                <?php if (!empty($note)): ?>
                <div class="modal fade" id="view-note-<?= $id ?>" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Special Note</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p><?= htmlspecialchars($note) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </td>
            <td>Php <?= htmlspecialchars($amount_charged) ?></td>
            <td>Php <?= htmlspecialchars($amount_paid) ?></td>
            <td><?= htmlspecialchars($date2) ?><br><?= htmlspecialchars($time2) ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="11" style="text-align:center; padding: 30px 10px;">
            Archives is empty.
            <?= $search ? ' matching <strong>"' . htmlspecialchars($search) . '"</strong>' : '' ?>
        </td>
    </tr>
<?php endif; ?>
        </table>
        </div> <!-- table container -->
        
        <div class="text-center text-muted mb-3">
                Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?> 
                of <?= number_format($total_records) ?> appointments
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
    </div>
</div>

<!-- Reason -->
<script>
function showArchiveReason(reason) {
    if (reason && reason.trim() !== '') {
        alert("Reason:\n " + reason);
    } else {
        alert("No reason provided.");
    }
}
</script>

<!-- Filter -->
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
            'archive.status': 'Completed, No-show, Declined',
            'archive.service': 'Ex. Cleaning, Braces',
            'archive.appointment_datetime': 'YYYY-MM-DD',
            'archive.created_at': 'YYYY-MM-DD',
            'archive.amount_charged': 'Ex. 500',
            'archive.amount_paid': 'Ex. 500',
            'patients.gender': 'Male or Female'
        };

        filterColumn.value = column;
        filterTitle.textContent = 'Filter by ' + label;
        
        const textContainer = document.getElementById('textFilterContainer');
        const genderContainer = document.getElementById('genderFilterContainer');
        const statusContainer = document.getElementById('statusFilterContainer');
        const serviceContainer = document.getElementById('serviceFilterContainer');
        
        // Hide everything first
        textContainer.style.display = 'none';
        genderContainer.style.display = 'none';
        statusContainer.style.display = 'none';
        serviceContainer.style.display = 'none';
        
        // Reset previous selections
        document.querySelectorAll('#filterBox input[type="radio"]').forEach(radio => {
            radio.checked = false;
        });
        
        if (column === 'patients.gender') {
        
            genderContainer.style.display = 'block';
        
        } else if (column === 'archive.status') {
        
            statusContainer.style.display = 'block';
        
        } else if (column === 'archive.service') {

            serviceContainer.style.display = 'block';
        } else {
        
            textContainer.style.display = 'block';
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

<script>
document.querySelector('form.form-inline').addEventListener('submit', function () {

    if (filterColumn.value === 'patients.gender') {

        const selected = document.querySelector('input[name="gender_choice"]:checked');

        if (selected) {
            filterValue.value = selected.value;
        }

    } else if (filterColumn.value === 'archive.status') {

        const selected = document.querySelector('input[name="status_choice"]:checked');

        if (selected) {
            filterValue.value = selected.value;
        }

    } else if (filterColumn.value === 'archive.service') {

        const selected = document.querySelector('input[name="service_choice"]:checked');

        if (selected) {
            filterValue.value = selected.value;
        }

    }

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

<!-- Print CSV -->
<script>
document.getElementById('dateRange').addEventListener('change', function () {
    const customBox = document.getElementById('customDateBox');

    if (this.value === 'custom') {
        customBox.style.display = 'block';
    } else {
        customBox.style.display = 'none';
    }
});
</script>

<!-- Bootstrap 4 JS + dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Scrollbar on table -->
<script>
    const container = document.querySelector('.table-container');

    container.addEventListener('wheel', (e) => {
        e.preventDefault(); // stop vertical scroll
        container.scrollLeft += e.deltaY; // move horizontally
    });
</script>

<!-- Sidebar toggle script -->
<script>
document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('active');
});
</script>

</body>
</html>
