<!-- services.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Operations</title>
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
    // Total services
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services");
    $totalServices = mysqli_fetch_assoc($result)['total'];
    
    // Active services
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services WHERE active='yes'");
    $activeServices = mysqli_fetch_assoc($result)['total'];
    
    // Inactive services
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services WHERE active='no'");
    $inactiveServices = mysqli_fetch_assoc($result)['total'];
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
            
            <div class="nav-btn active">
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
            
            <button class="add-btn" data-toggle="modal" data-target="#add-service-modal">
                + add operation
            </button>
    
            <!-- Add Service Modal -->
            <div class="modal fade" id="add-service-modal" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            
                            <h4 class="modal-title">New Service</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <?php include "./actions/add-service.php"; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="patients-stats">
                <div class="stat-box">
                    <span>Total</span>
                    <strong><?= $totalServices ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Active</span>
                    <strong><?= $activeServices ?></strong>
                </div>
            
                <div class="stat-box">
                    <span>Inactive</span>
                    <strong><?= $inactiveServices ?></strong>
                </div>
            </div>
        </div>
        
        <div class="panel">
            <h2>Operations Offered</h2>
            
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
                'service_name',
                'active'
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
                           placeholder="Search by operation name, costs, or description ..." 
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
                    
                        $removeUrl = 'services.php?' . http_build_query($query);
                        ?>
                    
                        <a href="<?php echo $removeUrl; ?>" class="filter-plus-btn removeable-filter">
                            <?php echo htmlspecialchars($filter['column'] . ': ' . $filter['value']); ?>
                            <span>(x)</span>
                        </a>
                    
                    <?php endforeach; ?>
                    
                    <?php
                    $min_cost = $_GET['min_cost'] ?? '';
                    $max_cost = $_GET['max_cost'] ?? '';
                    ?>
                    <?php if ($min_cost !== '' || $max_cost !== ''): ?>

                    <?php
                    $query = $_GET;
                    unset($query['min_cost'], $query['max_cost']);
                    $query['page'] = 1;
                    ?>
                    
                    <a href="services.php?<?= http_build_query($query); ?>"
                       class="filter-plus-btn removeable-filter">
                        Cost:
                        <?= $min_cost !== '' ? $min_cost : '0' ?>
                        -
                        <?= $max_cost !== '' ? $max_cost : '∞' ?>
                        <span>(x)</span>
                    </a>
                    
                    <?php endif; ?>
                    
                    <!-- Separate filter button -->
                    <button type="button" class="filter-plus-btn" id="openFilterBtn">
                        Filter +
                    </button>
                    
                    <?php if (
                        !empty($search) ||
                        !empty($filters) ||
                        $min_cost !== '' ||
                        $max_cost !== ''
                    ): ?>
                        <button type="button" class="clear" onclick="window.location.href='services.php'">
                            Clear All
                        </button>
                    <?php endif; ?>
                    
                    <?php foreach ($filters as $filter): ?>
                        <input type="hidden" name="filter_column[]" value="<?php echo htmlspecialchars($filter['column']); ?>">
                    <?php endforeach; ?>
                    
                    <div class="filter-popups">
                        <?php
                        $usedFilters = array_column($filters, 'column');
                        
                        if ($min_cost !== '' || $max_cost !== '') {
                            $usedFilters[] = 'cost';
                        }
                        ?>
                        
                        <div class="filter-menu" id="filterMenu">

                            <?php if (!in_array('cost', $usedFilters)): ?>
                                <button type="button" data-filter="cost">Cost</button>
                            <?php endif; ?>
                        
                            <?php if (!in_array('active', $usedFilters)): ?>
                                <button type="button" data-filter="active">Active</button>
                            <?php endif; ?>
                        
                            <?php if (
                                in_array('cost', $usedFilters) &&
                                in_array('active', $usedFilters)
                            ): ?>
                                <div class="filter-empty">
                                    No filter available.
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
                                
                                <div id="costFilterContainer" style="display:none;">
                                    <label>Minimum Cost</label>
                                    <input
                                        type="number"
                                        name="min_cost"
                                        class="form-control"
                                        value="<?= htmlspecialchars($min_cost) ?>"
                                        min="0"
                                        step="0.01">
                                    
                                    <label style="margin-top:10px;">Maximum Cost</label>
                                    <input
                                        type="number"
                                        name="max_cost"
                                        class="form-control"
                                        value="<?= htmlspecialchars($max_cost) ?>"
                                        min="0"
                                        step="0.01">
                                </div>
                                
                                <div id="activeFilterContainer" style="display:none;">
                                    <label>
                                        <input type="radio" name="active" value="yes">
                                        Active
                                    </label>
                                
                                    <label>
                                        <input type="radio" name="active" value="no">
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
                'service_name',
                'cost',
                'active'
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
                <th><?= sortLink('service_name','Operation Name',$sort,$order); ?></th>
                <th> Description </th>
                <th><?= sortLink('cost','Cost',$sort,$order); ?></th>
                <th><?= sortLink('active','Active',$sort,$order); ?></th>
                <th> Actions </th>
            </tr>

            <?php
            $limit = 10;
            $page = isset($_GET["page"]) ? max(1, (int) $_GET["page"]) : 1;
            $start = ($page - 1) * $limit;

            // Count total records
            $total_sql = "SELECT COUNT(*) FROM services WHERE 1=1";
            
            if ($search !== '') {
                $total_sql .= " AND (
                    id LIKE '%$search%' OR
                    service_name LIKE '%$search%' OR
                    description LIKE '%$search%' OR
                    cost LIKE '%$search%'
                )";
            }
            
            foreach ($filters as $filter) {
                $total_sql .= " AND {$filter['column']} LIKE '%{$filter['value']}%'";
            }
            
            if ($min_cost !== '' && $max_cost !== '') {
                $total_sql .= " AND cost BETWEEN " . (float)$min_cost . " AND " . (float)$max_cost;
            }
            elseif ($min_cost !== '') {
                $total_sql .= " AND cost >= " . (float)$min_cost;
            }
            elseif ($max_cost !== '') {
                $total_sql .= " AND cost <= " . (float)$max_cost;
            }
            
            ($total_result = mysqli_query($conn, $total_sql)) or
                die(mysqli_error($conn));
            $total_row = mysqli_fetch_row($total_result);
            $total_records = $total_row[0];
            $total_pages = ceil($total_records / $limit);

            // Main query
            $sql = "SELECT * FROM services WHERE 1=1";
            
            // Search
            if ($search !== '') {
                $sql .= " AND (
                    id LIKE '%$search%' OR
                    service_name LIKE '%$search%' OR
                    description LIKE '%$search%' OR
                    cost LIKE '%$search%'
                )";
            }
            
            if ($min_cost !== '' && $max_cost !== '') {
                $sql .= " AND cost BETWEEN " . (float)$min_cost . " AND " . (float)$max_cost;
            }
            elseif ($min_cost !== '') {
                $sql .= " AND cost >= " . (float)$min_cost;
            }
            elseif ($max_cost !== '') {
                $sql .= " AND cost <= " . (float)$max_cost;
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
                        $id = $rows['id'];
                        $service_name = $rows['service_name'];
                        $description = $rows['description'];
                        $cost = $rows['cost'];
                        $active = $rows['active'];

                ?>

                <tr>
                    <td> <?php echo $service_name; ?> </td>
                    <td> <?php echo $description; ?> </td>
                    <td> <?php echo $cost ?> </td>
                    <td> <?php echo $active; ?> </td>

                    <td>
                    <div class="action-buttons">
                        <!-- Edit Button -->
                        <button class="btn-edit" type="button" data-toggle="modal" data-target="#edit-service<?php echo $id;?>">
                            Edit
                        </button>

                        <!-- Button to trigger modal -->
                        <button class="btn-close" type="button" data-toggle="modal" data-target="#deleteService<?php echo $id; ?>">
                            ✗
                        </button>
                        
                    </div>
                    </td>
                    
                    <?php
                    ob_start();
                    $currentId = $id;
                    ?>
                    <!-- Edit Modal -->
                    <div class="modal fade" id="edit-service<?php echo $id;?>" role="dialog">
                        <div class="modal-dialog">
                            
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title">Modify <?php echo $service_name; ?>?</h1>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    
                                </div>
                                
                                <div class="modal-body">
                                    <?php $currentId = $id; include('./actions/edit-service.php'); ?>
                                </div>
                                
                            </div>
                            
                        </div>
                    </div>
                    
                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteService<?php echo $id; ?>" role="dialog">
                      <div class="modal-dialog">
                         
                        <!-- Modal content -->
                        <div class="modal-content">

                          <form method="POST" action="actions/delete-service.php">
                            <div class="modal-header">
                                <h4 class="modal-title">Deleting <?php echo $service_name; ?></h4>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                              
                            </div>

                            <div class="modal-body">
                            <div style="color:red;">
                              <p><strong>WARNING:</strong></p>
                            </div>
                            
                            <div style="color:white;">
                              <p>This will no longer be offered in your clinic.</p>
                            </div>
                              <input type="hidden" name="id" value="<?php echo $id; ?>">
                            </div>

                            <div class="modal-footer">
                              <button type="submit" class="btn btn-danger">Confirm Delete</button>
                             
                            </div>
                          </form>

                        </div>
                      </div>
                    </div>
                
                <?php
                $modals .= ob_get_clean();
                ?>
                </tr>

                <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No services available.</td></tr>";
                }
                ?>
            </table>
            
            <?= $modals ?>
            </div> <!-- Table Container -->
            <div class="text-center text-muted mb-3">
                Showing <?= $start + 1 ?>–<?= min($start + $limit, $total_records) ?>
                of <?= number_format($total_records) ?> services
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
            </div> <!-- end of pagination -->
            </div> <!-- end of panel -->
            
    </div> <!-- end of main content -->
        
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
                cost: 'Minimum > 0',
                active: 'Yes or No'
            };
    
            filterColumn.value = column;
            filterTitle.textContent = 'Filter by ' + label;
            
            const textContainer = document.getElementById('textFilterContainer');
            const costContainer = document.getElementById('costFilterContainer');
            const activeContainer = document.getElementById('activeFilterContainer');
            
            if (column === 'cost') {
                textContainer.style.display = 'none';
                costContainer.style.display = 'block';
                activeContainer.style.display = 'none';
            } else if (column === 'active') {
                textContainer.style.display = 'none';
                costContainer.style.display = 'none';
                activeContainer.style.display = 'block';
            } else {
                textContainer.style.display = 'block';
                costContainer.style.display = 'none';
                activeContainer.style.display = 'none';
            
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
    
    <!-- Cost and Active selector -->
    <script>
    document.querySelector('form.form-inline').addEventListener('submit', function () {
        if (filterColumn.value === 'cost') {
            const selected = document.querySelector('input[name="cost"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
        }
        
        if (filterColumn.value === 'active') {
            const selected = document.querySelector('input[name="active"]:checked');
    
            if (selected) {
                filterValue.value = selected.value;
            }
        }
    });
    </script>

</body>
</html>