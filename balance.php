<!-- balance.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartSmile Patients</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
</head>

<!-- Hamburger / toggle button – only visible on mobile -->
<button class="sidebar-toggle" aria-label="Toggle sidebar">
    ☰
</button>

<body>
    <?php include 'sidebar.php'; ?>
    <?php include 'right-side-bar.php'; ?>
    
    <?php
    if (!$isAdmin && !$isDentist && !$isReceptionist) {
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
            <a href="patients.php">
                PATIENTS
            </a>
        </div>
        
        <div class="nav-btn active">
            <a href="unpaid.php">
                BALANCE
            </a>
        </div>
        
        <!-- Statistics -->
        <?php
        // ===============================
        // Unpaid Patients
        // ===============================
        $unpaidQuery = mysqli_query($conn, "
            SELECT COUNT(*) AS total
            FROM (
                SELECT patient_name
                FROM archive
                WHERE status = 'Completed'
                GROUP BY patient_name
                HAVING SUM(amount_charged) - SUM(amount_paid) > 0
            ) AS balances
        ");
        
        $unpaidPatients = mysqli_fetch_assoc($unpaidQuery)['total'];
        
        // ===============================
        // Total Outstanding Balance
        // ===============================
        $outstandingQuery = mysqli_query($conn, "
            SELECT
                COALESCE(SUM(balance),0) AS total
            FROM (
                SELECT
                    SUM(amount_charged) - SUM(amount_paid) AS balance
                FROM archive
                WHERE status = 'Completed'
                GROUP BY patient_name
            ) AS balances
        ");
        
        $totalOutstanding = mysqli_fetch_assoc($outstandingQuery)['total'];
        
        // ===============================
        // Collected This Month
        // ===============================
        $collectedQuery = mysqli_query($conn, "
            SELECT
                COALESCE(SUM(amount_paid),0) AS total
            FROM archive
            WHERE status = 'Completed'
            AND MONTH(appointment_datetime) = MONTH(CURDATE())
            AND YEAR(appointment_datetime) = YEAR(CURDATE())
        ");
        
        $collectedThisMonth = mysqli_fetch_assoc($collectedQuery)['total'];
        ?>
        
        <div class="patients-stats">
            <div class="stat-box">
                <span>Unpaid Patients</span>
                <strong><?php echo number_format($unpaidPatients); ?></strong>
            </div>
        
            <div class="stat-box">
                <span>Outstanding</span>
                <strong>₱<?php echo number_format($totalOutstanding, 2); ?></strong>
            </div>
        
            <div class="stat-box">
                <span>Collected (<?php echo date('M'); ?>)</span>
                <strong>₱<?php echo number_format($collectedThisMonth, 2); ?></strong>
            </div>
        </div>
    
    </div>
    
    <!-- Process Payment -->
    <?php
    if (isset($_POST['receive_payment'])) {

    $patient = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $payment = (float)$_POST['amount_paid'];

    if ($payment > 0) {

        mysqli_begin_transaction($conn);

        try {

            $balances = mysqli_query($conn, "
                SELECT id,
                       amount_charged,
                       amount_paid
                FROM archive
                WHERE patient_name='$patient'
                  AND amount_charged > amount_paid
                ORDER BY appointment_datetime ASC
            ");

            while ($row = mysqli_fetch_assoc($balances)) {

                if ($payment <= 0) {
                    break;
                }

                $remaining =
                    $row['amount_charged'] -
                    $row['amount_paid'];

                if ($payment >= $remaining) {

                    $newPaid = $row['amount_charged'];
                    $payment -= $remaining;

                } else {

                    $newPaid =
                        $row['amount_paid'] + $payment;

                    $payment = 0;
                }

                mysqli_query($conn,"
                    UPDATE archive
                    SET amount_paid='$newPaid'
                    WHERE id='{$row['id']}'
                ");
            }

            mysqli_commit($conn);

            echo "<script>
                    alert('Payment recorded successfully.');
                    window.location='balance.php';
                  </script>";

            exit;

        } catch(Exception $e){

            mysqli_rollback($conn);

            echo "<script>
                    alert('Payment failed.');
                  </script>";
        }
    }
}
    ?>

    <div class="panel">
        <h2>Outstanding Balances</h2>
        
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
                       placeholder="Search by id, name, contact, or email ..." 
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
                
                    $removeUrl = 'patients.php?' . http_build_query($query);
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
                    <button type="button" class="clear" onclick="window.location.href='patients.php'">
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
                            
                            <div id="verifiedFilterContainer" style="display:none;">
                                <label style="margin-left:15px;">
                                    <input type="radio" name="verified_choice" value="yes">
                                    Verified
                                </label>
                            
                                <label style="margin-left:15px;">
                                    <input type="radio" name="verified_choice" value="no">
                                    Unverified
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
            'patient_name',
            'id',
            'gender',
            'verified',
            'age',
        ];
        
        // Get sort column
        $sort = $_GET['sort'] ?? 'id';
        
        // Prevent invalid column injection
        if (!in_array($sort, $allowed_sort)) {
            $sort = 'id';
        }
        
        // Toggle ASC / DESC
        $order = $_GET['order'] ?? 'ASC';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        // SQL
        $sql = "SELECT * FROM patients ORDER BY $sort $order";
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
                <thead>
                <tr>
                    <th><?php echo sortLink('id', 'ID', $sort, $order); ?></th>
                    <th><?php echo sortLink('patient_name', 'Patient Name', $sort, $order); ?></th>
                    <th><?php echo sortLink('gender', 'Gender / Age', $sort, $order); ?></th>
                    <th>Contact</th>
                    <th><?php echo sortLink('outstanding', 'Outstanding', $sort, $order); ?></th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
    <?php
    // Pagination settings
    $limit = 10; // rows per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $start = ($page - 1) * $limit;

    // Main query with limit
    $sql = "
            SELECT
        p.*,
    
        COALESCE(SUM(a.amount_charged),0) AS total_charged,
        COALESCE(SUM(a.amount_paid),0) AS total_paid,
        COALESCE(SUM(a.amount_charged),0) -
        COALESCE(SUM(a.amount_paid),0) AS outstanding
    
    FROM patients p
    
    LEFT JOIN archive a
        ON a.patient_name = p.patient_name
        AND a.status = 'Completed'
    
    GROUP BY p.id
    
    HAVING outstanding > 0
    ";
    
    if ($search !== '') {
        $sql .= " AND (
            id LIKE '%$search%' OR
            patient_name LIKE '%$search%' OR
            contact LIKE '%$search%' OR
            email LIKE '%$search%'
        ) ";
    }
    
    foreach ($filters as $filter) {
        $sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%' ";
    }
        
    $sql .= " ORDER BY $sort $order LIMIT $start, $limit";
    
    $res = mysqli_query($conn, $sql);

    // Count total records
    $total_sql = "SELECT COUNT(*) FROM patients WHERE 1=1 ";
    if ($search !== '') {
        $total_sql .= " AND (
            id LIKE '%$search%' OR
            patient_name LIKE '%$search%' OR
            contact LIKE '%$search%' OR
            email LIKE '%$search%'
        ) ";
    }
    
    foreach ($filters as $filter) {
        $total_sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%' ";
    }

    $total_result = mysqli_query($conn, $total_sql);
    $total_row = mysqli_fetch_array($total_result);
    $total_records = $total_row[0];
    $total_pages = ceil($total_records / $limit);

    if ($res && mysqli_num_rows($res) > 0) {
        //$sn = $start + 1; // numbering starts from the offset
        while ($row = mysqli_fetch_assoc($res)) {
            $id = $row['id'];
            $patient_name = htmlspecialchars($row['patient_name']);
            $medical_history_image = $row['medical_history_image'];
            $birthdate = htmlspecialchars($row['birthdate']);
            $gender = htmlspecialchars($row['gender']);
            
            // ✅ Calculate Age
            $dob = new DateTime($row['birthdate']);
            $today = new DateTime();
            $age = $today->diff($dob)->y;
            
            $contact = htmlspecialchars($row['contact']);
            $email = htmlspecialchars($row['email']);
            $address = htmlspecialchars($row['address']);
            $created_at = htmlspecialchars($row['created_at']);
            

    ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td>
                <?php echo $patient_name; ?>
                
                <div class="patient-appointments">
                    <?php echo $appointment_count; ?>
                    appointment<?php echo $appointment_count == 1 ? '' : 's'; ?>
                </div>
            </td>
            <td>
            <?php
                if($gender == "m") {
                echo 'Male, '.$age;
                } else {
                echo 'Female, '.$age;
                }
            ?>
            </td>
            <td>
                <?php
                if (htmlspecialchars($contact) == "1") {
                    echo "No contact";
                } else {
                    echo htmlspecialchars($contact);
                }
                
                ?><br>
            
                <span
                    class="note"
                    data-fullnote="<?php echo htmlspecialchars($email); ?>">
                    <?php
                    if (htmlspecialchars($email) == "1@1") {
                        echo "No email";
                    } else {
                        echo htmlspecialchars(
                        strlen($email) > 15
                            ? substr($email, 0, 15) . '...'
                            : $email
                    );
                    }
                    ?>
                </span>
            </td>
            
            <td>
                ₱<?php echo number_format($row['outstanding'], 2); ?>
            </td>
            
            <td>
            <div class="action-buttons">
            
            <!-- Button to settle patients balance -->
            <button class="btn-walkin" type="button"
                    data-toggle="modal"
                    data-target="#receivePayment<?php echo $id; ?>">
                Receive Payment
            </button>
            
             
            </div>
            </td>
        </tr>

    <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="12" style="text-align:center; padding:20px;">No patients with balance found.</td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>

    
        </div>
        
    <div class="text-center text-muted mb-3">
        Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?>
        of <?= number_format($total_records) ?> patients
    
        <?php if (!empty($search)): ?>
            | You searched for "<strong><?= htmlspecialchars($search) ?></strong>"
        <?php endif; ?>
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
</div> <!-- End of main-content -->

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
        
        
        <!-- Modal for settling patient balance -->
        <div class="modal fade" id="receivePayment<?php echo $id; ?>" role="dialog">
        <div class="modal-dialog">
            
            <form method="POST">
            <!-- Modal Content -->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><?php echo $patient_name; ?></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    
                </div>

                <div class="modal-body">

                    <div class="alert alert-warning">
                        <strong>Total Outstanding:</strong>
                        ₱<?= number_format($row['outstanding'], 2) ?>
                    </div>
                
                    <table class="modal-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount Charged</th>
                                <th>Amount Paid</th>
                                <th>Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                
                        <?php
                        $balanceQuery = mysqli_query($conn, "
                            SELECT
                                appointment_datetime,
                                amount_charged,
                                amount_paid
                            FROM archive
                            WHERE patient_name = '".mysqli_real_escape_string($conn, $patient_name)."'
                            AND amount_charged > amount_paid
                            ORDER BY appointment_datetime ASC
                        ");
                        
                        while ($balance = mysqli_fetch_assoc($balanceQuery)) {
                        
                            $charged   = (float)$balance['amount_charged'];
                            $paid      = (float)$balance['amount_paid'];
                            $remaining = $charged - $paid;
                        ?>
                        <tr>
                            <td><?= date("M d, Y", strtotime($balance['appointment_datetime'])) ?></td>
                        
                            <td>₱<?= number_format($charged, 2) ?></td>
                        
                            <td>₱<?= number_format($paid, 2) ?></td>
                        
                            <td><strong>₱<?= number_format($remaining, 2) ?></strong></td>
                        </tr>
                        <?php } ?>
                
                        </tbody>
                    </table>
                
                    <hr>
                
                    <label>Amount Received</label>
                    <input
                        type="number"
                        class="form-control"
                        name="amount_paid"
                        min="0"
                        step="0.01"
                        placeholder="0.00">
                
                    <small class="text-muted">
                        Payment will automatically be applied to the oldest unpaid balance first.
                    </small>
                    
                    <input type="hidden" name="patient_name" value="<?php echo htmlspecialchars($patient_name); ?>">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                
                </div>

                <div class="modal-footer">
                    <button type="submit"
                        name="receive_payment"
                        class="btn btn-primary">
                    Confirm
                </button>
                </div>
            </form>                               
            </div>

        </div>
        </div>
        <!-- End of modal -->

    <?php
        } // end while
    } // end if has rows
    ?>

<div id="imageModal" class="image-modal">
    <span class="image-close">&times;</span>

    <img id="modalImage" class="image-modal-content">

</div>

<!-- Bootstrap 4 JS + dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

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
            gender: 'Male or Female',
            birthdate: 'YYYY-MM-DD',
            religion: 'Ex. Catholic',
            address: 'Ex. Pangasinan',
            verified: 'Yes or No',
            created_at: 'YYYY-MM-DD',
            login_time: 'YYYY-MM-DD'
        };

        filterColumn.value = column;
        filterTitle.textContent = 'Filter by ' + label;
        
        const textContainer = document.getElementById('textFilterContainer');
        const genderContainer = document.getElementById('genderFilterContainer');
        const verifiedContainer = document.getElementById('verifiedFilterContainer');
        
        if (column === 'gender') {
            textContainer.style.display = 'none';
            genderContainer.style.display = 'block';
        } else {
            textContainer.style.display = 'block';
            genderContainer.style.display = 'none';
        
            filterValue.placeholder = placeholders[column] || 'Enter value...';
            filterValue.value = '';
        }
        
        if (column === 'verified') {
            textContainer.style.display = 'none';
            verifiedContainer.style.display = 'block';
        } else {
            textContainer.style.display = 'block';
            verifiedContainer.style.display = 'none';
        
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

<!-- Patient Profile Scripts -->
<script>
document.addEventListener('click', function(e) {
    const button = e.target.closest('.history-toggle');

    if (!button) return;

    const box = button.nextElementSibling;
    box.classList.toggle('active');
});
</script>

</body>
</html>
