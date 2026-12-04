<!-- admin-notification.php -->
<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSmile Dashboard</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css?v=<?php echo time(); ?>">
</head>

<!-- Hamburger / toggle button – only visible on mobile -->
<button class="sidebar-toggle" aria-label="Toggle sidebar">
    ☰
</button>

<body>
    <?php include "sidebar.php"; ?>
    
    <?php
    // Count total patients
    $patient_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total_patients FROM patients"
    );
    $patient_data = mysqli_fetch_assoc($patient_result);
    $total_patients = $patient_data["total_patients"] ?? 0;

    // Count total appointments
    $appt_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total_appointments FROM official"
    );
    $appt_data = mysqli_fetch_assoc($appt_result);
    $total_appointments = $appt_data["total_appointments"] ?? 0;

    // Count today's appointments
    $today = date("Y-m-d");
    $today_count_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS today_appt FROM official WHERE DATE(appointment_datetime) = '$today'"
    );
    $today_data = mysqli_fetch_assoc($today_count_result);
    $today_appointments = $today_data["today_appt"] ?? 0;

    // Fetch today's appointments
    $today_list_result = mysqli_query(
        $conn,
        "SELECT * FROM official WHERE DATE(appointment_datetime) = '$today' ORDER BY appointment_datetime ASC"
    );

    // Count today's requests
    $today2 = date("Y-m-d");
    $today_count_result2 = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS today_req FROM appointments"
    );
    $today_data2 = mysqli_fetch_assoc($today_count_result2);
    $today_requests = $today_data2["today_req"] ?? 0;

    // Fetch today's requests
    $today_list_result2 = mysqli_query(
        $conn,
        "SELECT * FROM appointments ORDER BY appointment_datetime ASC"
    );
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

    <div class="panel">
        <div class="notif-page-header">
            <div>
                <h2>Notifications</h2>
            </div>

            <form action="actions/mark-all-notifications-read.php" method="POST">
                <button type="submit" class="add-btn">
                    <span>Mark all as read</span>
                </button>
            </form>
        </div>

        <?php
        $filter = $_GET['filter'] ?? 'all';
        
        $user_email = $_SESSION['user_name'];
        
        $sql = "
            SELECT *
            FROM notifications
            WHERE user_email = ?
        ";
        
        if ($filter === 'unread') {
            $sql .= " AND status = 'unread'";
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        
        $notif_res = $stmt->get_result();
        ?>
        
        <div class="nav-btns" style="margin-bottom:15px;">
        
            <div class="nav-btn <?= $filter === 'all' ? 'active' : '' ?>">
                <a href="admin-notifications.php?filter=all">
                    All
                </a>
            </div>
        
            <div class="nav-btn <?= $filter === 'unread' ? 'active' : '' ?>">
                <a href="admin-notifications.php?filter=unread">
                    Unread
                </a>
            </div>
        
        </div>

        <div class="table-container">
            <table class="main-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($notif_res) > 0): ?>
                        <?php while ($notif = mysqli_fetch_assoc($notif_res)): ?>

                            <?php
                            $status = $notif['status'];
                            $statusClass = $status === 'unread'
                                ? 'status-pending'
                                : 'status-completed';

                            $appointmentCode = $notif['appointment_code'] ?? '';
                            ?>

                            <tr class="<?php echo $status === 'unread' ? 'notif-row-unread' : ''; ?>">
                                <td>
                                    <span class="status-pill <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($status); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($notif['message']); ?>
                                </td>

                                <td>
                                    <?php echo date("M d, Y g:i A", strtotime($notif['created_at'])); ?>
                                </td>
                                
                                <!-- Action Buttons -->
                                <td>
                                    <form action="actions/delete-notification.php" method="POST"
                                          onsubmit="return confirm('Delete this notification?');">
                                
                                        <input type="hidden"
                                               name="notification_id"
                                               value="<?= $notif['id']; ?>">
                                
                                        <button type="submit" class="btn-close">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:30px;">
                                No notifications found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Account Pane Dropdown -->
    <script>
    const accountDropdown = document.querySelector('.account-dropdown');
    const accountButton = document.querySelector('.account-btn');
    
    accountButton.addEventListener('click', function (e) {
        e.stopPropagation();
    
        // Close notification dropdown
        notifDropdown.style.display = 'none';
    
        accountDropdown.classList.toggle('active');
    });
    
    document.addEventListener('click', function () {
        accountDropdown.classList.remove('active');
    });
    </script>
    
    <!-- Notification bell dropdown script -->
    <script>
    const notifBell = document.getElementById('notificationBell');
    const notifDropdown = document.getElementById('notificationDropdown');
    const countBadge = document.getElementById('notifCount');
    const notifList = document.getElementById('notifList');
    const markAllRead = document.getElementById('markAllRead');

    if (markAllRead) {
        markAllRead.addEventListener('click', function(e) {
            e.stopPropagation();
    
            fetch('actions/mark-all-notifications-read.php', {
                method: 'POST'
            }).then(() => {
                loadNotifications();
            });
        });
    }
    
    function loadNotifications() {
        fetch('actions/fetch-admin-notifications.php')
            .then(r => r.json())
            .then(data => {
                const unread = data.filter(n => n.status === 'unread').length;
    
                countBadge.textContent = unread;
                countBadge.style.display = unread > 0 ? 'flex' : 'none';
    
                notifList.innerHTML = '';
    
                if (data.length === 0) {
                    notifList.innerHTML = '<p style="text-align:center; padding:20px;">No notifications</p>';
                    return;
                }
    
                data.forEach(notif => {
                    const item = document.createElement('div');
                    item.className = `notif-item ${notif.status}`;
    
                    item.innerHTML = `
                        <p>${notif.message}</p>
                        <small>${new Date(notif.created_at).toLocaleString()}</small>
                    `;
    
                    item.onclick = () => {
                        fetch('actions/mark-notification-read.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `id=${notif.id}`
                        }).then(() => {
                            if (notif.appointment_code) {
                                window.location.href =
                                    `request.php?search=${encodeURIComponent(notif.appointment_code)}&page=1`;
                            } else {
                                window.location.href = 'request.php?page=1';
                            }
                        });
                    };
    
                    notifList.appendChild(item);
                });
            })
            .catch(err => console.error('Failed to load notifications:', err));
    }
    
    notifBell.addEventListener('click', function(e) {
        e.stopPropagation();
    
        // Close account menu
        accountDropdown.classList.remove('active');
    
        notifDropdown.style.display =
            notifDropdown.style.display === 'block'
                ? 'none'
                : 'block';
    
        if (notifDropdown.style.display === 'block') {
            loadNotifications();
        }
    });
    
    document.addEventListener('click', function(e) {
        if (!notifBell.contains(e.target) && !notifDropdown.contains(e.target)) {
            notifDropdown.style.display = 'none';
        }
    });
    
    loadNotifications();
    setInterval(loadNotifications, 10000);
    </script>

</body>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</html>