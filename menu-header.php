<?php
include('config/constant.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect patient pages only
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

// Patient max idle time
$max_idle = 1800; // 30 minutes

if (
    isset($_SESSION['LAST_ACTIVITY_PATIENT']) &&
    (time() - $_SESSION['LAST_ACTIVITY_PATIENT'] > $max_idle)
) {
    session_unset();
    session_destroy();
    header("Location: index.php?expired=1");
    exit();
}

$_SESSION['LAST_ACTIVITY_PATIENT'] = time();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/menu-header.css?v=<?php echo time(); ?>">
    <link rel="stylesheet"
    
    href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
</head>
    
<header class="menu-header">
    <div class="left">
        <button id="hamburger" class="hamburger">&#9776;</button>
        <h1>SmartSmile</h1>
    </div>
    <div class="right">
        <div class="user-profile-wrapper">
            <button class="profile-btn" id="profileBtn">
                <span class="email-text">
                    <?php
                    $email = $_SESSION['user_email'] ?? '';
                    
                    // If email is longer than 15 chars, show first 15 + "...", otherwise show full
                    $display = (strlen($email) > 15) 
                        ? htmlspecialchars(substr($email, 0, 15)) . '...' 
                        : htmlspecialchars($email);
                    
                    echo $display;
                    ?>
                </span>
                <span class="arrow">▼</span>
            </button>
            <div class="profile-dropdown" id="profileDropdown">
                <a href="switch-account.php" class="dropdown-item">Switch account</a>
                <a href="confirm-logout.php" class="dropdown-item logout">Logout</a>
            </div>
        </div>
        
        <button id="notificationBell" class="notification-bell">
            🔔
            <span id="notifCount" class="badge" style="display:none;">0</span>
        </button>
        
        <!-- Notification Dropdown -->
        <div id="notificationDropdown" class="notification-dropdown" style="display:none;">
            <div class="notif-header">
                <h4 style="color:gray;">Notifications</h4>
                <button id="markAllRead" class="small-btn">Mark all as read</button>
            </div>
            <div id="notifList" class="notif-list">
                <!-- Notifications will be loaded here via JS -->
            </div>
            <div class="notif-footer">
                <a href="notifications.php">View All</a>
            </div>
        </div>
    
        <button id="darkModeToggle" class="dark-toggle">🌙</button>
    </div>


</header>

<!-- Sidebar / Popup Menu -->
<aside id="sidebar" class="sidebar">
    <button id="closeSidebar" class="close-btn">&times;</button>
    
    <ul>
        <li style="font-size: 10px">MAIN MENU</li>
        <li style="margin-left: 30px;"><a href="mob-dashboard.php">Home</a></li>
        <li style="margin-left: 30px;"><a href="appointments.php">Appointments</a></li>
        <li style="margin-left: 30px;"><a href="notifications.php">Notifications</a></li>
        <li>OTHER MENU</li>
        <li style="margin-left: 30px;"><a href="payment.php">Payment Options</a></li>
        <li>SETTINGS</li>
        <li style="margin-left: 30px;"><a href="account-settings.php">Account</a></li>
        <li style="margin-left: 30px;"><a href="settings.php">Settings</a></li>
        <li style="margin-left: 30px;"><a href="report.php">Report</a></li>
        <li style="margin-left: 30px;"><a href="confirm-logout.php">Logout</a></li>
    </ul>
</aside>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburger");
    const closeSidebar = document.getElementById("closeSidebar");
    const darkToggle = document.getElementById("darkModeToggle");

    // Sidebar toggle
    hamburger.addEventListener("click", () => {
        sidebar.style.left = "0";
    });
    closeSidebar.addEventListener("click", () => {
        sidebar.style.left = "-250px";
    });

    // Dark mode persistence
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
    } else {
        document.body.classList.add("light");
    }

    darkToggle.addEventListener("click", () => {
        document.body.classList.toggle("dark");
        document.body.classList.toggle("light");
        if (document.body.classList.contains("dark")) {
            localStorage.setItem("theme", "dark");
        } else {
            localStorage.setItem("theme", "light");
        }
    });
});

// Profile dropdown toggle
const profileBtn = document.getElementById('profileBtn');
const profileDropdown = document.getElementById('profileDropdown');

if (profileBtn && profileDropdown) {
    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        profileDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking anywhere else
    document.addEventListener('click', (e) => {
        if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
            profileDropdown.classList.remove('active');
        }
    });
}
</script>

<script>
// Load notifications when bell is clicked
const bell = document.getElementById('notificationBell');
const dropdown = document.getElementById('notificationDropdown');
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
    fetch('actions/fetch-notifications.php')  // ← create this next
        .then(r => r.json())
        .then(data => {
            // Update badge count
            const unread = data.filter(n => n.status === 'unread').length;
            countBadge.textContent = unread;
            countBadge.style.display = unread > 0 ? 'block' : 'none';

            // Build list
            notifList.innerHTML = '';
            if (data.length === 0) {
                notifList.innerHTML = '<p style="color: black; text-align:center; padding:20px;">No notifications</p>';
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
                    // Optional: mark as read
                    fetch('actions/mark-notification-read.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${notif.id}`
                    }).then(() => loadNotifications());

                    // Optional: go to appointment details
                    // window.location.href = `appointment-details.php?id=${notif.appointment_id}`;
                };
                notifList.appendChild(item);
            });
        })
        .catch(err => console.error('Failed to load notifications:', err));
}

// Toggle dropdown
bell.addEventListener('click', (e) => {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    if (dropdown.style.display === 'block') loadNotifications();
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});

// Optional: live update every 10 seconds
setInterval(loadNotifications, 10000);

// Load immediately when page loads
loadNotifications();
</script>
