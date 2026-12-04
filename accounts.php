<!-- accounts.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartSmile Accounts</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
</head>

<body>
    <!-- Hamburger / toggle button – only visible on mobile -->
    <button class="sidebar-toggle" aria-label="Toggle sidebar">
        ☰
    </button>
    
    <?php include "sidebar.php"; ?>
    <?php include 'right-side-bar.php'; ?>
    
    <?php
    if (!$isAdmin && !$isDentist && !$isReceptionist) {
        echo "<script>window.location.href='dashboard.php';</script>";
        exit();
    }
    ?>
    
    <!-- Pass session to currently logged -->
    <?php
    $currentlyLogged = $_SESSION['user_name'] ?? '';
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
                <a href="accounts.php">
                    ACCOUNTS
                </a>
            </div>
            
            <div class="nav-btn">
                <a href="services.php">
                    OPERATIONS
                </a>
            </div>
            
            <div class="nav-btn">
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
            
            <button class="add-btn" data-toggle="modal" data-target="#add-user-modal">
                + add account
            </button>
            
        <!-- Statistics -->
        <?php
        $stats_sql = "
        SELECT
            COUNT(*) AS totalAccounts,
            SUM(role = 'admin') AS totalAdmins,
            SUM(role = 'dentist') AS totalDentists,
            SUM(status = 'Active') AS activeAccounts
        FROM accounts
        ";
        
        $stats_res = mysqli_query($conn, $stats_sql) or die(mysqli_error($conn));
        $stats = mysqli_fetch_assoc($stats_res);
        
        $totalAccounts = $stats['totalAccounts'];
        $totalAdmins = $stats['totalAdmins'];
        $totalDentists = $stats['totalDentists'];
        $activeAccounts = $stats['activeAccounts'];
        ?>
        
        <div class="patients-stats">
            <div class="stat-box">
                <span>Users</span>
                <strong><?= $totalAccounts ?></strong>
            </div>
        
            <div class="stat-box">
                <span>Admins</span>
                <strong><?= $totalAdmins ?></strong>
            </div>
        
            <div class="stat-box">
                <span>Active</span>
                <strong><?= $activeAccounts ?></strong>
            </div>
        </div>
            
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="add-user-modal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">New Account</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        
                    </div>
                    <div class="modal-body">
                        <?php include "./actions/add-account.php"; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="panel">
            <h2>Account Management</h2>
            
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
                'role',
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
                           placeholder="Search by id, full name, or username ..." 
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
                    
                        $removeUrl = 'accounts.php?' . http_build_query($query);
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
                        <button type="button" class="clear" onclick="window.location.href='accounts.php'">
                            Clear All
                        </button>
                    <?php endif; ?>
                    
                    <?php foreach ($filters as $filter): ?>
                        <input type="hidden"
                               name="filter_column[]"
                               value="<?php echo htmlspecialchars($filter['column']); ?>">
                    
                        <input type="hidden"
                               name="filter_value[]"
                               value="<?php echo htmlspecialchars($filter['value']); ?>">
                    <?php endforeach; ?>
                    
                    <div class="filter-popups">
                        <!-- First pop up -->
                        <div class="filter-menu" id="filterMenu">

                            <?php if (!in_array('role', $used_columns)): ?>
                                <button type="button" data-filter="role">Role</button>
                            <?php endif; ?>
                        
                            <?php if (!in_array('status', $used_columns)): ?>
                                <button type="button" data-filter="status">Status</button>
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
                                
                                <div id="roleFilterContainer" style="display:none;">
                                    <label>
                                        <input type="radio" name="role_choice" value="dentist">
                                        Dentist
                                    </label>
                                
                                    <label>
                                        <input type="radio" name="role_choice" value="receptionist">
                                        Receptionist
                                    </label>
                                
                                    <label>
                                        <input type="radio" name="role_choice" value="assistant">
                                        Assistant
                                    </label>
                                </div>
                                
                                <div id="statusFilterContainer" style="display:none;">
                                    <label>
                                        <input type="radio" name="status_choice" value="Active">
                                        Active
                                    </label>
                                
                                    <label>
                                        <input type="radio" name="status_choice" value="Inactive">
                                        Inactive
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
                'full_name',
                'id',
                'username',
                'role',
                'status',
                'login_time'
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
                <th><?= sortLink('full_name','Full Name',$sort,$order); ?></th>
                <th><?= sortLink('username','Username',$sort,$order); ?></th>
                <th><?= sortLink('role','Role',$sort,$order); ?></th>
                <th><?= sortLink('status','Status',$sort,$order); ?></th>
                <th><?= sortLink('login_time','Last Login',$sort,$order); ?></th>
                <th>Actions</th>
            </tr>

            <?php
            $limit = 10;
            $page = isset($_GET["page"]) ? max(1, (int) $_GET["page"]) : 1;
            $start = ($page - 1) * $limit;

            // Count total records
            $total_sql = "SELECT COUNT(*) FROM accounts WHERE 1=1";
            
            if ($search !== '') {
                $total_sql .= " AND (
                    id LIKE '%$search%' OR
                    full_name LIKE '%$search%' OR
                    username LIKE '%$search%' OR
                    role LIKE '%$search%'
                )";
            }
            
            foreach ($filters as $filter) {
                $total_sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%'";
            }
            
            ($total_result = mysqli_query($conn, $total_sql)) or
                die(mysqli_error($conn));
            $total_row = mysqli_fetch_row($total_result);
            $total_records = $total_row[0];
            $total_pages = ceil($total_records / $limit);

            // Main query
            $sql = "SELECT * FROM accounts WHERE 1=1";
            
            // Search
            if ($search !== '') {
                $sql .= " AND (
                    id LIKE '%$search%' OR
                    full_name LIKE '%$search%' OR
                    username LIKE '%$search%' OR
                    role LIKE '%$search%' OR
                    status LIKE '%$search%'
                )";
            }
            
            // Filters
            foreach ($filters as $filter) {
                $sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%'";
            }
            
            // Sorting + Pagination
            $sql .= " ORDER BY $sort $order LIMIT $start, $limit";
            
            $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            
            $modals = '';
            
            if (mysqli_num_rows($res) > 0) {
                while ($rows = mysqli_fetch_assoc($res)) {

                    $id = $rows["id"];
                    $full_name = $rows["full_name"];
                    $username = $rows["username"];
                    $role = $rows["role"];
                    $status = $rows["status"];
                    $login_time = $rows["login_time"];
                    ?>
        <tr>
            <td><?= htmlspecialchars($full_name) ?></td>
            <td><?= htmlspecialchars($username) ?></td>
            <td><?= htmlspecialchars($role) ?></td>

            <td>
                <span class="status-pill <?= strtolower($status) === 'active' ? 'status-approved' : 'status-declined' ?>">
                    <?= htmlspecialchars($status) ?>
                </span>
            </td>
            <td><?= humanReadableTime($login_time) ?></td>
            <td>
                <div class="action-buttons">
                <?php if ($currentlyLogged === 'admin' || $username === $currentlyLogged): ?>
                    <!-- Edit button -->
                    <button class="btn-edit" type="button" data-toggle="modal" data-target="#edit-account<?= $id ?>">
                        Edit
                    </button>
                    
                    <!-- Change Password button -->
                    <button class="btn-walkin" type="button" data-toggle="modal" data-target="#change-password<?= $id ?>">
                        Password
                    </button>

                    <!-- Delete button (conditional) -->
                    <?php if ($username !== 'admin'): ?>
                        <button class="btn-close"
                                type="button"
                                data-toggle="modal"
                                data-target="#deleteAccount<?= $id ?>">
                            ✗
                        </button>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <span style="color: gray;">No actions</span>
                <?php endif; ?>
                </div>
            </td>
            
            <?php
            ob_start();
            $currentId = $id;
            ?>
            <!-- Edit account modal -->
            <div class="modal fade" id="edit-account<?php echo $id;?>" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal Content -->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Modify Account information</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            
                        </div>

                        <div class="modal-body">
                            <?php $currentId = $id; include('./actions/edit-account.php'); ?>
                        </div>

                    </div>

                </div>
            </div>
            
            <!-- Change password modal -->
            <div class="modal fade" id="change-password<?php echo $id;?>" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal Content -->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Change Account Password</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            
                        </div>

                        <div class="modal-body">
                            <?php $currentId = $id; include('./actions/change-password.php'); ?>
                        </div>

                    </div>

                </div>
            </div>
            
            <!-- Modal for deleteing account details -->
            <div class="modal fade" id="deleteAccount<?php echo $id;?>" role="dialog">
                    <div class="modal-dialog">
    
                        <!-- Modal Content -->
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Account name: <?php echo $username; ?></h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                
                            </div>
    
                            <div class="modal-body">
                        
                                <div style="color:red;">
                                  <p><strong>WARNING:</strong></p>
                                </div>
                                <p>You're about to delete <?php echo $username; ?></p>
                                
                                <form id="deleteForm<?php echo $id; ?>" action="actions/delete-account.php" method="POST">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                
                                    <div class="modal-body">
                                        <label style="color:white;">Enter admin password to confirm:</label>
                                        <input 
                                            type="password" 
                                            name="password" 
                                            id="delete_password_<?php echo $id; ?>" 
                                            class="form-control" 
                                            required
                                        >
                                    </div>
                                
                                    <div style="margin-top:10px;">
                                        <input type="checkbox" onclick="toggleDeletePassword('<?php echo $id; ?>')"> Show Password
                                    </div>
                                    
                                </form>
                                
                            </div>
                            
                            <div class="modal-footer">
                                <a href="#"
                                   class="btn btn-danger"
                                   onclick="document.getElementById('deleteForm<?php echo $id; ?>').submit(); return false;">
                                    Confirm
                                </a>
                            </div>
                        </div>
    
                    </div>
            </div>
            
            <?php
            $modals .= ob_get_clean();
            ?>
        </tr>
<?php
    } // end while
} else {
?>
    <tr>
        <td colspan="6" style="text-align:center; padding:20px;">No accounts found</td>
    </tr>
<?php
}
?>
            </table>
            
            <?= $modals ?>
            </div> <!-- table-container -->
            
            <div class="text-center text-muted mb-3">
                Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?> 
                of <?= number_format($total_records) ?> accounts
            </div>
            
            <!-- Pagination -->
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
        </div> <!-- end of panel -->
        
    </div> <!-- end of main content -->
    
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
    
    <!-- Sidebar toggle script -->
    <script>
    document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    </script>
    
    <!-- Bootstrap 4 JS + dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
    function toggleDeletePassword(id) {
        const input = document.getElementById('delete_password_' + id);
        if (input) {
            input.type = input.type === "password" ? "text" : "password";
        }
    }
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
                role: 'Dentist, Receptionist, or Assistant',
                status: 'Active or Inactive'
            };
    
            filterColumn.value = column;
            filterTitle.textContent = 'Filter by ' + label;
            
            const textContainer = document.getElementById('textFilterContainer');
            const roleContainer = document.getElementById('roleFilterContainer');
            const statusContainer = document.getElementById('statusFilterContainer');
            
            if (column === 'role') {
                textContainer.style.display = 'none';
                roleContainer.style.display = 'block';
                statusContainer.style.display = 'none';
            } else if (column === 'status') {
                textContainer.style.display = 'none';
                roleContainer.style.display = 'none';
                statusContainer.style.display = 'block';
            } else {
                textContainer.style.display = 'block';
                roleContainer.style.display = 'none';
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
    
    <!-- Role and Status selector -->
    <script>
    document.querySelector('form.form-inline').addEventListener('submit', function () {
        if (filterColumn.value === 'role') {
            const selected = document.querySelector('input[name="role_choice"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
        }
        
        if (filterColumn.value === 'status') {
            const selected = document.querySelector('input[name="status_choice"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
        }
    });
    </script>
    
</body>
</html>