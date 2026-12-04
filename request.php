<!-- request.php -->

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

<?php
if (isset($_POST['submitDeny'])) {
    $id = (int)$_POST['id'];

    $check = mysqli_query($conn, "SELECT * FROM appointments WHERE id = $id");

    if (!$check || mysqli_num_rows($check) == 0) {
        echo "<script>alert('This request no longer exists.'); window.location='request.php';</script>";
        exit;
    }

    $row = mysqli_fetch_assoc($check);

    $patient_name = mysqli_real_escape_string($conn, $row['patient_name']);
    $email = mysqli_real_escape_string($conn, $row['email']);
    $contact = mysqli_real_escape_string($conn, $row['contact']);
    $appointment_datetime = mysqli_real_escape_string($conn, $row['appointment_datetime']);
    $service = mysqli_real_escape_string($conn, $row['service']);
    $note = mysqli_real_escape_string($conn, $row['note']);
    $appointment_code = mysqli_real_escape_string($conn, $row['appointment_code']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $status = "Declined";

    $checkArchive = mysqli_query($conn, "SELECT id FROM archive WHERE appointment_code='$appointment_code'");

    if (mysqli_num_rows($checkArchive) == 0) {
        $insert = "INSERT INTO archive 
            (patient_name, email, contact, appointment_datetime, service, note, appointment_code, status, reason)
            VALUES 
            ('$patient_name', '$email', '$contact', '$appointment_datetime', '$service', '$note', '$appointment_code', '$status', '$reason')";

        mysqli_query($conn, $insert);
    }

    $message = "Your appointment ($appointment_code) has been Declined!";

    $sql_notif = "INSERT INTO notifications (user_email, appointment_id, message) 
                  VALUES (?, ?, ?)";

    $stmt_notif = mysqli_prepare($conn, $sql_notif);
    mysqli_stmt_bind_param($stmt_notif, 'sis', $email, $id, $message);
    mysqli_stmt_execute($stmt_notif);

    mysqli_query($conn, "DELETE FROM appointments WHERE id = $id");

    echo "<script>alert('Request denied and moved to archive.'); window.location='request.php';</script>";
    exit;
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
        
        <div class="nav-btn active">
            <a href="request.php">
                REQUESTS
            </a>
        </div>
        
        <div class="nav-btn">
            <a href="archive.php">
                ARCHIVES
            </a>
        </div>
            
        <div class="nav-btn">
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
        <h2>Appointment Request</h2>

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
        
        $search = $_GET['search'] ?? '';
        $filter_columns = $_GET['filter_column'] ?? [];
        $filter_values  = $_GET['filter_value'] ?? [];
        
        $allowed_sort = [
            'code' => 'appointments.appointment_code',
            'patient' => 'appointments.patient_name',
            'contact' => 'appointments.contact',
            'email' => 'appointments.email',
            'service' => 'appointments.service',
            'date' => 'appointments.appointment_datetime',
            'recorded' => 'appointments.created_at'
        ];
        
        $sort = $_GET['sort'] ?? 'recorded';
        
        if (!array_key_exists($sort, $allowed_sort)) {
            $sort = 'recorded';
        }
        
        $order = $_GET['order'] ?? 'ASC';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        $sort_column = $allowed_sort[$sort];
        
        $allowed_filters = [
            'appointments.service' => 'appointments.service',
            'appointments.appointment_datetime' => 'appointments.appointment_datetime',
            'appointments.created_at' => 'appointments.created_at',
            'patients.gender' => 'patients.gender'
        ];
        
        $filters = [];
        $used_columns = [];
        
        foreach ($filter_columns as $i => $col) {
            $val = trim($filter_values[$i] ?? '');
        
            if (
                isset($allowed_filters[$col]) &&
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
        
        $whereParts = [];
        
        if (!empty($search)) {
            $safeSearch = mysqli_real_escape_string($conn, $search);
            $whereParts[] = "(
                appointments.appointment_code LIKE '%$safeSearch%' OR
                appointments.patient_name LIKE '%$safeSearch%' OR
                appointments.contact LIKE '%$safeSearch%' OR
                appointments.email LIKE '%$safeSearch%' OR
                appointments.service LIKE '%$safeSearch%'
            )";
        }
        
        // Filter SQL Loop
        foreach ($filters as $filter) {
            $column = $allowed_filters[$filter['column']];
            $safeValue = mysqli_real_escape_string($conn, $filter['value']);
        
            if (
                $filter['column'] === 'appointments.appointment_datetime' ||
                $filter['column'] === 'appointments.created_at'
            ) {
                $dateParts = explode('|', $safeValue);
        
                $year  = trim($dateParts[0] ?? '');
                $month = trim($dateParts[1] ?? '');
                $day   = trim($dateParts[2] ?? '');
                
                if ($year === 'YYYY') $year = '';
                if ($month === 'MM') $month = '';
                if ($day === 'DD') $day = '';
        
                if ($year !== '') {
                    $whereParts[] = "YEAR($column) = " . (int)$year;
                }
        
                if ($month !== '') {
                    $whereParts[] = "MONTH($column) = " . (int)$month;
                }
        
                if ($day !== '') {
                    $whereParts[] = "DAY($column) = " . (int)$day;
                }
            } else {
                $whereParts[] = "$column LIKE '%$safeValue%'";
            }
        }
        
        $where = '';
        
        if (!empty($whereParts)) {
            $where = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $queryString = $_GET;
        unset($queryString['page']);
        $baseQueryString = http_build_query($queryString);
        
        $limit = 10;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $start = ($page - 1) * $limit;
        
        $total_sql = "
            SELECT COUNT(*)
            FROM appointments
            LEFT JOIN patients 
                ON appointments.email = patients.email
            $where
        ";
        
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_array($total_result);
        $total_records = $total_row[0];
        $total_pages = ceil($total_records / $limit);
        
        $sql = "
            SELECT 
                appointments.*,
                patients.birthdate,
                patients.gender
            FROM appointments
            LEFT JOIN patients 
                ON appointments.email = patients.email
            $where
            ORDER BY $sort_column $order
            LIMIT $start, $limit
        ";
        
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        
        $appointments = [];
        
        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $appointments[] = $row;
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
                    'appointments.service' => 'Operation',
                    'appointments.appointment_datetime' => 'Date Request',
                    'appointments.created_at' => 'Date Submitted',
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
        
                    $removeUrl = 'request.php?' . http_build_query($query);
                    ?>
        
                    <a href="<?= $removeUrl ?>" class="filter-plus-btn removeable-filter">
                        <?= htmlspecialchars(($filterLabels[$filter['column']] ?? $filter['column']) . ': ' . $filter['value']) ?>
                        <span>(x)</span>
                    </a>
                <?php endforeach; ?>
        
                <button type="button" class="filter-plus-btn" id="openFilterBtn">
                    Filter +
                </button>
        
                <?php if (!empty($search) || !empty($filters)): ?>
                    <button type="button" class="clear" onclick="window.location.href='request.php'">
                        Clear All
                    </button>
                <?php endif; ?>
        
                <?php foreach ($filters as $filter): ?>
                    <input type="hidden" name="filter_column[]" value="<?= htmlspecialchars($filter['column']) ?>">
                    <input type="hidden" name="filter_value[]" value="<?= htmlspecialchars($filter['value']) ?>">
                <?php endforeach; ?>
        
                <div class="filter-popups">
                    <div class="filter-menu" id="filterMenu">
                        <?php if (!in_array('appointments.service', $used_columns)): ?>
                            <button type="button" data-filter="appointments.service">Operation</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('appointments.appointment_datetime', $used_columns)): ?>
                            <button type="button" data-filter="appointments.appointment_datetime">Date Request</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('appointments.created_at', $used_columns)): ?>
                            <button type="button" data-filter="appointments.created_at">Date Submitted</button>
                        <?php endif; ?>
                    
                        <?php if (!in_array('patients.gender', $used_columns)): ?>
                            <button type="button" data-filter="patients.gender">Gender</button>
                        <?php endif; ?>
                    </div>
        
                    <div class="filter-box" id="filterBox">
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
                        
                        <div id="serviceFilterContainer" style="display:none;">
                            <div id="serviceOptions"></div>
                        </div>
                        
                        <div id="dateFilterContainer" style="display:none;">
                            <label>Year</label>
                            <input type="number" id="yearFilter" class="form-control" placeholder="Ex. 2026">
                        
                            <label style="margin-top:10px;">Month</label>
                            <input type="number" id="monthFilter" class="form-control" placeholder="1-12" min="1" max="12">
                        
                            <label style="margin-top:10px;">Day</label>
                            <input type="number" id="dayFilter" class="form-control" placeholder="1-31" min="1" max="31">
                        </div>
        
                        <div class="filter-actions">
                            <button type="button" class="btn btn-secondary" id="cancelFilter">Cancel</button>
                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                        </div>
                    </div>
                </div>
            </div>
        
            <input type="hidden" name="page" value="1">
        </form>

        <div class="table-container">
            <table class="main-table">
                <tr>
                    <th><?= sortLink('code', 'Code', $sort, $order); ?></th>
                    <th><?= sortLink('patient', 'Patient Name', $sort, $order); ?></th>
                    <th>Contact</th>
                    <th>Email Address</th>
                    <th><?= sortLink('service', 'Operation', $sort, $order); ?></th>
                    <th><?= sortLink('date', 'Date Request', $sort, $order); ?></th>
                    <th>Time Request</th>
                    <th>Notes</th>
                    <th><?= sortLink('recorded', 'Date Submitted', $sort, $order); ?></th>
                    <th>Actions</th>
                </tr>

                <?php if (!empty($appointments)): ?>
                    <?php
                    foreach ($appointments as $rows):

                        $id = $rows['id'];
                        $patient_name = $rows['patient_name'];
                        $timestamp = strtotime($rows['appointment_datetime']);
                        $date = date('M d, Y', $timestamp);
                        $time = date('g:i A', $timestamp);

                        $service = $rows['service'];
                        $note = $rows['note'];
                        $appointment_code = $rows['appointment_code'];
                        $contact = $rows['contact'];
                        $email = $rows['email'];
                        $email_full = $rows['email'] ?? '';
                        // Limit to 15 chars
                        if (mb_strlen($email_full) > 15) {
                            $email_short = mb_substr($email_full, 0, 15) . '...';
                        } else {
                            $email_short = $email_full;
                        }
                        $status = $rows['status'];

                        $timestamp2 = strtotime($rows['created_at']);
                        $date2 = date('M d, Y', $timestamp2);
                        $time2 = date('g:i A', $timestamp2);
                    ?>

                    <tr>
                        <td><?= htmlspecialchars($appointment_code) ?></td>
                        <td><?= htmlspecialchars($patient_name) ?></td>
                        <td><?= htmlspecialchars($contact) ?></td>
                        <td>
                            <span class="note" data-fullnote="<?= htmlspecialchars($email_full) ?>">
                                <?= htmlspecialchars($email_short) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($service) ?></td>
                        <td><?= htmlspecialchars($date) ?></td>
                        <td><?= htmlspecialchars($time) ?></td>

                        <td>
                            <div class="action-buttons">
                                <?php if (!empty($note)): ?>
                                    <button class="btn-view" type="button"
                                            data-toggle="modal"
                                            data-target="#view-note-<?= $id ?>">
                                        View
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td>
                            <?= htmlspecialchars($date2) ?><br>
                            <?= htmlspecialchars($time2) ?>
                        </td>

                        <td>
                            <div class="action-buttons">
                                <button class="btn-walkin" type="button"
                                        data-toggle="modal"
                                        data-target="#approve-request<?= $id ?>">
                                    ✓ Approve
                                </button>

                                <button class="btn-close" type="button"
                                        data-toggle="modal"
                                        data-target="#deny-request<?= $id ?>">
                                    ✗
                                </button>
                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="10" style="text-align:center; padding: 30px 10px;">
                            Requests is empty.
                            <?= $search ? ' matching <strong>"' . htmlspecialchars($search) . '"</strong>' : '' ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
        
        <div class="text-center text-muted mb-3">
            Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?> 
            of <?= number_format($total_records) ?> patients
        </div>

        <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="?<?= $baseQueryString ?>&page=<?= $page - 1 ?>">« Prev</a>
        <?php endif; ?>
        
        <?php
        $max_links = 10;
        $start_page = max(1, $page - floor($max_links / 2));
        $end_page = min($total_pages, $start_page + $max_links - 1);
        
        if ($end_page - $start_page < $max_links - 1) {
            $start_page = max(1, $end_page - $max_links + 1);
        }
        ?>
        
        <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
            <a href="?<?= $baseQueryString ?>&page=<?= $i ?>"
               class="<?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
        
        <?php if ($end_page < $total_pages): ?>
            <span>…</span>
            <a href="?<?= $baseQueryString ?>&page=<?= $total_pages ?>">
                <?= $total_pages ?>
            </a>
        <?php endif; ?>
        
        <?php if ($page < $total_pages): ?>
            <a href="?<?= $baseQueryString ?>&page=<?= $page + 1 ?>">Next »</a>
        <?php endif; ?>
        
        </div>

    </div>
</div>

<!-- ================================================= -->
<!-- MODALS MUST BE OUTSIDE THE TABLE                  -->
<!-- ================================================= -->

<?php foreach ($appointments as $rows): ?>

    <?php
    $id = $rows['id'];
    $patient_name = $rows['patient_name'];
    $note = $rows['note'];
    ?>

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

    <div class="modal fade" id="approve-request<?= $id ?>" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">
                        Approve <?= htmlspecialchars($patient_name) ?>'s request?
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <?php include('./actions/approve-request.php'); ?>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="deny-request<?= $id ?>" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">
                        Deny <?= htmlspecialchars($patient_name) ?>'s request?
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <?php include('./actions/deny-request.php'); ?>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>

<?php endforeach; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
const container = document.querySelector('.table-container');

if (container) {
    container.addEventListener('wheel', (e) => {
        e.preventDefault();
        container.scrollLeft += e.deltaY;
    });
}
</script>

<script>
document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar')?.classList.toggle('active');
});
</script>

<!-- Filter Script -->
<script>
const openFilterBtn = document.getElementById('openFilterBtn');
const filterMenu = document.getElementById('filterMenu');
const filterBox = document.getElementById('filterBox');
const filterColumn = document.getElementById('filterColumn');
const filterTitle = document.getElementById('filterTitle');
const filterValue = document.getElementById('filterValue');
const cancelFilter = document.getElementById('cancelFilter');

if (openFilterBtn && filterMenu && filterBox) {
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
                'appointments.service': 'Ex. Cleaning, Braces',
                'appointments.appointment_datetime': 'YYYY-MM-DD',
                'appointments.created_at': 'YYYY-MM-DD',
                'patients.gender': 'm or f'
            };

            filterColumn.value = column;
            filterTitle.textContent = 'Filter by ' + label;
            
            const textContainer = document.getElementById('textFilterContainer');
            const genderContainer = document.getElementById('genderFilterContainer');
            const serviceContainer = document.getElementById('serviceFilterContainer');
            const dateContainer = document.getElementById('dateFilterContainer');
            
            if (column === 'patients.gender') {
                textContainer.style.display = 'none';
                genderContainer.style.display = 'block';
                dateContainer.style.display = 'none';
                serviceContainer.style.display = 'none';
            
            } else if (
                column === 'appointments.appointment_datetime' ||
                column === 'appointments.created_at'
            ) {
                textContainer.style.display = 'none';
                genderContainer.style.display = 'none';
                dateContainer.style.display = 'block';
                serviceContainer.style.display = 'none';
            
            } else if (column === 'appointments.service') {
                textContainer.style.display = 'none';
                genderContainer.style.display = 'none';
                dateContainer.style.display = 'none';
                serviceContainer.style.display = 'block';
            
            } else {
                textContainer.style.display = 'block';
                genderContainer.style.display = 'none';
                dateContainer.style.display = 'none';
                serviceContainer.style.display = 'none';
            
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
}
</script>

    <!-- Account Pane Dropdown -->
    <script src="js/admin-account-pane.js?v=<?php echo time(); ?>"></script>
    <!-- Notification Bell Dropdown -->
    <script src="js/admin-notification-bell.js?v=<?php echo time(); ?>"></script>
    <!-- Right Side Bar JS -->
    <script src="js/right-side-bar.js?v=<?php echo time(); ?>"></script>
    
<!-- Selectors and Date Submit Logic -->
<script>
document.querySelector('form.form-inline').addEventListener('submit', function () {
    if (filterColumn.value === 'patients.gender') {
        const selected = document.querySelector('input[name="gender_choice"]:checked');

        if (selected) {
            filterValue.value = selected.value;
        }
    }
    
    if (filterColumn.value === 'appointments.service') {
        const selected = document.querySelector('input[name="service_choice"]:checked');

        if (selected) {
            filterValue.value = selected.value;
        }
    }

    if (
        filterColumn.value === 'appointments.appointment_datetime' ||
        filterColumn.value === 'appointments.created_at'
    ) {
        const year = document.getElementById('yearFilter').value.trim();
        const month = document.getElementById('monthFilter').value.trim();
        const day = document.getElementById('dayFilter').value.trim();
        
        // Display YYYY / MM / DD instead of blank
        filterValue.value =
        (year || 'YYYY') + '/' +
        (month || 'MM') + '/' +
        (day || 'DD');
        }
});
</script>

    <!-- Fetch public services -->
    <script>
    async function loadServices() {
        try {
            const response = await fetch('actions/fetch-public-services.php');
            const services = await response.json();
    
            const container = document.getElementById('serviceOptions');
            container.innerHTML = '';
    
            services.forEach(service => {
                const label = document.createElement('label');
                label.style.marginLeft = '15px';
                label.style.display = 'block';
    
                label.innerHTML = `
                    <input type="radio"
                           name="service_choice"
                           value="${service.name}">
                    ${service.name}
                `;
    
                container.appendChild(label);
            });
        } catch (err) {
            console.error('Failed to load services:', err);
        }
    }
    
    document.addEventListener('DOMContentLoaded', loadServices);
    </script>

</body>
</html>