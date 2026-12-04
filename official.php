<!-- official.php -->
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
</head>

<body>
    <!-- Hamburger / toggle button – only visible on mobile -->
    <button class="sidebar-toggle" aria-label="Toggle sidebar">
        ☰
    </button>
    <?php include 'sidebar.php' ?>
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
            <div class="nav-btn active">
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
            <h2>Official Appointments</h2>
            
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
            
            $sort = $_GET['sort'] ?? 'appointment_datetime';
            $order = $_GET['order'] ?? 'ASC';
            
            $allowed_sort = [
                'code' => 'official.appointment_code',
                'patient' => 'official.patient_name',
                'contact' => 'official.contact',
                'email' => 'official.email',
                'service' => 'official.service',
                'date' => 'official.appointment_datetime',
                'recorded' => 'official.created_at'
            ];
            
            $sort = $_GET['sort'] ?? 'date';
            
            if (!array_key_exists($sort, $allowed_sort)) {
                $sort = 'date';
            }
            
            $order = $_GET['order'] ?? 'ASC';
            $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
            
            $sort_column = $allowed_sort[$sort];
            
            $allowed_filters = [
                'official.service' => 'official.service',
                'official.appointment_datetime' => 'official.appointment_datetime',
                'official.created_at' => 'official.created_at',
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
            
            $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
            $sort_column = $allowed_sort[$sort] ?? 'official.appointment_datetime';
            
            $whereParts = [];
            
            if (!empty($search)) {
                $safeSearch = mysqli_real_escape_string($conn, $search);
                $whereParts[] = "(
                    official.appointment_code LIKE '%$safeSearch%' OR
                    official.patient_name LIKE '%$safeSearch%' OR
                    official.contact LIKE '%$safeSearch%' OR
                    official.email LIKE '%$safeSearch%' OR
                    official.service LIKE '%$safeSearch%'
                )";
            }
            
            foreach ($filter_columns as $index => $column) {
                $value = $filter_values[$index] ?? '';
            
                if (!empty($column) && $value !== '' && isset($allowed_filters[$column])) {
                    $safeValue = mysqli_real_escape_string($conn, $value);
                    $whereParts[] = $allowed_filters[$column] . " LIKE '%$safeValue%'";
                }
            }
            
            $where = '';
            if (!empty($whereParts)) {
                $where = 'WHERE ' . implode(' AND ', $whereParts);
            }
            
            $queryString = $_GET;
            unset($queryString['page']);
            $baseQueryString = http_build_query($queryString);
            ?>
            
            <!-- Search -->
            <form method="GET" class="form-inline mb-3">
                <div class="input-group" style="max-width: 400px; width: 100%;">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Search by patient name, service, code, appointment date..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
                
                <div class="all-filters">
            
                <?php
                $filterLabels = [
                    'official.service' => 'Operation',
                    'official.appointment_datetime' => 'Date Request',
                    'official.created_at' => 'Recorded On',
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
        
                $removeUrl = 'official.php?' . http_build_query($query);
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
                    <button type="button" class="clear" onclick="window.location.href='official.php'">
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
                            'official.service' => 'Operation',
                            'official.appointment_datetime' => 'Date Request',
                            'official.created_at' => 'Date Submitted',
                            'patients.gender' => 'Gender'
                        ];
                    
                        foreach ($filterOptions as $column => $label):
                            if (in_array($column, $used_columns)) {
                                continue; // Already applied, don't show it again
                            }
                        ?>
                            <button type="button" data-filter="<?= htmlspecialchars($column) ?>">
                                <?= htmlspecialchars($label) ?>
                            </button>
                        <?php endforeach; ?>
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
            
                        <div class="filter-actions">
                            <button type="button" class="btn btn-secondary" id="cancelFilter">Cancel</button>
                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                        </div>
                    </div>
                </div>
                </div>
                <!-- Reset to page 1 when searching -->
                <input type="hidden" name="page" value="1">
                
            </form>

            <div class="table-container">
                <table class="main-table">
                    <thead>
                        <tr>
                            <th><?= sortLink('code', 'Code', $sort, $order); ?></th>
                            <th><?php echo sortLink('patient', 'Patient Name', $sort, $order); ?></th>
                            <th>Contact</th>
                            <th>Email Address</th>
                            <th><?php echo sortLink('service', 'Operation', $sort, $order); ?></th>
                            <th><?php echo sortLink('date', 'Date Request', $sort, $order); ?></th>
                            <th>Time Request</th>
                            <th>Notes</th>
                            <th><?php echo sortLink('recorded', 'Date Submitted', $sort, $order); ?></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $limit = 10;
                    $page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
                    $start = ($page - 1) * $limit;

                    $sql = "
                        SELECT 
                            official.*,
                            patients.birthdate,
                            patients.gender
                        FROM official
                        LEFT JOIN patients 
                            ON official.email = patients.email
                        $where
                        ORDER BY $sort_column $order
                        LIMIT $start, $limit
                    ";
                    
                    $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

                    $total_sql = "
                        SELECT COUNT(*)
                        FROM official
                        LEFT JOIN patients 
                            ON official.email = patients.email
                        $where
                    ";
                    
                    $total_result = mysqli_query($conn, $total_sql);
                    $total_row = mysqli_fetch_row($total_result);
                    $total_records = $total_row[0];
                    $total_pages = ceil($total_records / $limit);

                    $sn = $start + 1;

                    if (mysqli_num_rows($res) > 0) {
                        while ($row = mysqli_fetch_assoc($res)) {
                            $id                = $row['id'];
                            $patient_name      = $row['patient_name'];
                            
                            $timestamp = strtotime($row['appointment_datetime']);
                            // Separate
                            $date = date('M d, Y', $timestamp);
                            $time = date('g:i A', $timestamp);
                            $service           = $row['service'];
                            $note              = $row['note'];
                            $appointment_code  = $row['appointment_code'];
                            $contact           = $row['contact'];
                            $email             = $row['email'];
                            $email_full = $row['email'] ?? '';
                            // Limit to 15 chars
                            if (mb_strlen($email_full) > 15) {
                                $email_short = mb_substr($email_full, 0, 15) . '...';
                            } else {
                                $email_short = $email_full;
                            }
                            $status            = $row['status'];
                            // Seperate
                            $timestamp2 = strtotime($row['created_at']);
                            $date2 = date('M d, Y', $timestamp2);
                            $time2 = date('g:i A', $timestamp2);

                            // Patient already exists check
                            $checkQuery = "SELECT 1 FROM patients 
                                           WHERE patient_name = '" . mysqli_real_escape_string($conn, $patient_name) . "'
                                              OR contact = '" . mysqli_real_escape_string($conn, $row['contact']) . "'
                                              OR email = '" . mysqli_real_escape_string($conn, $row['email']) . "'
                                           LIMIT 1";
                            $checkResult = mysqli_query($conn, $checkQuery);
                            $patientExists = mysqli_num_rows($checkResult) > 0;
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
                            <?php
                            $apptDate = date('Y-m-d', strtotime($row['appointment_datetime']));
                            $today = date('Y-m-d');
                            ?>
                            
                            <td>
                                
                            
                                <?php if ($apptDate === $today): ?>
                                    <span class="today-pill">TODAY</span>
                            
                                <?php else: ?>

                                <?= htmlspecialchars($date) ?>
                                
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($time) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if (!empty($note)): ?>
                                    <button class="btn-view" type="button" 
                                            data-toggle="modal" data-target="#view-note-<?= $id ?>">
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
                                        data-target="#complete-appointment-<?= $id ?>">
                                    ✓ Done
                                </button>
                                </div>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="10" style="text-align:center; padding: 30px 10px;">
                                Appointments is empty.
                                <?= $search ? ' matching <strong>"' . htmlspecialchars($search) . '"</strong>' : '' ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div><!-- table-container -->

            <div class="text-center text-muted mb-3">
                Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?> 
                of <?= number_format($total_records) ?> patients
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?<?= $baseQueryString ?>&page=<?= $page - 1 ?>">« Prev</a>
                <?php endif; ?>

                <?php
                $max_links = 10;
                $start_link = max(1, $page - floor($max_links / 2));
                $end_link   = min($total_pages, $start_link + $max_links - 1);

                if ($end_link - $start_link < $max_links - 1) {
                    $start_link = max(1, $end_link - $max_links + 1);
                }

                for ($i = $start_link; $i <= $end_link; $i++): ?>
                    <a href="?<?= $baseQueryString ?>&page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($end_link < $total_pages): ?>
                    <span>…</span>
                    <a href="?<?= $baseQueryString ?>&page=<?= $total_pages ?>"><?= $total_pages ?></a>
                <?php endif; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?<?= $baseQueryString ?>&page=<?= $page + 1 ?>">Next »</a>
                <?php endif; ?>
            </div>

        </div><!-- .panel -->
    </div><!-- .main-content -->

    <!-- ================================================= -->
    <!--               ALL MODALS – AFTER TABLE           -->
    <!-- ================================================= -->

    <?php
    // Reset result pointer and re-loop to output modals
    if (mysqli_num_rows($res) > 0) {
        mysqli_data_seek($res, 0);

        while ($row = mysqli_fetch_assoc($res)) {
            $id           = $row['id'];
            $patient_name = $row['patient_name'];
            $note         = $row['note'];

            // Re-run exists check (you can optimize this later if needed)
            $checkQuery = "SELECT 1 FROM patients 
                           WHERE patient_name = '" . mysqli_real_escape_string($conn, $patient_name) . "'
                              OR contact = '" . mysqli_real_escape_string($conn, $row['contact']) . "'
                              OR email = '" . mysqli_real_escape_string($conn, $row['email']) . "'
                           LIMIT 1";
            $patientExists = mysqli_num_rows(mysqli_query($conn, $checkQuery)) > 0;
    ?>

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

        <!-- Complete Appointment Modal -->
        <div class="modal fade" id="complete-appointment-<?= $id ?>" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Did <?= htmlspecialchars($patient_name) ?> attend the appointment?</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <?php
                        $appointmentId = $id;
                        include './actions/complete-appointment.php';
                        ?>
                    </div>
                </div>
            </div>
        </div>

    <?php
        } // end while
    } // end if has rows
    ?>

    <!-- Bootstrap JS + dependencies -->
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
    
    <!-- Account Pane Dropdown -->
    <script src="js/admin-account-pane.js?v=<?php echo time(); ?>"></script>
    <!-- Notification Bell Dropdown -->
    <script src="js/admin-notification-bell.js?v=<?php echo time(); ?>"></script>
    <!-- Right Side Bar JS -->
    <script src="js/right-side-bar.js?v=<?php echo time(); ?>"></script>
    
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
                'official.service': 'Ex. Cleaning, Braces',
                'official.appointment_datetime': 'YYYY-MM-DD',
                'official.created_at': 'YYYY-MM-DD',
                'patients.gender': 'm or f'
            };
    
            filterColumn.value = column;
            filterTitle.textContent = 'Filter by ' + label;
            
            const textContainer = document.getElementById('textFilterContainer');
            const genderContainer = document.getElementById('genderFilterContainer');
            const serviceContainer = document.getElementById('serviceFilterContainer');
            
            if (column === 'patients.gender') {
                textContainer.style.display = 'none';
                genderContainer.style.display = 'block';
                serviceContainer.style.display = 'none';
            
            } else if (column === 'official.service') {
                textContainer.style.display = 'none';
                genderContainer.style.display = 'none';
                serviceContainer.style.display = 'block';
            
            } else {
                textContainer.style.display = 'block';
                genderContainer.style.display = 'none';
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
    </script>
    
    <!-- Selectors -->
    <script>
    document.querySelector('form.form-inline').addEventListener('submit', function () {
        if (filterColumn.value === 'patients.gender') {
            const selected = document.querySelector('input[name="gender_choice"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
        }
    });
    
    document.querySelector('form.form-inline').addEventListener('submit', function () {
        if (filterColumn.value === 'official.service') {
            const selected = document.querySelector('input[name="service_choice"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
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