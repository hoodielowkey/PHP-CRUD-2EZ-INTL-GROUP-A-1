<!-- sidebar.php -->
<?php
include('config/constant.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin max idle time: 6 hours
$max_idle = 21600;

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $max_idle)) {
    session_unset();
    session_destroy();
    header("Location: index.php?expired=1");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time();

// Redirect patient users immediately
if (isset($_SESSION['user_email'])) {
    header("Location: mob-dashboard.php");
    exit();
}

// Protect admin pages only
if (!isset($_SESSION['user_name'])) {
    header("Location: dashboard.php");
    exit();
}

// User roles, block pages
$user_role = $_SESSION['user_role'] ?? 'Assistant';

$isAdmin = $user_role === 'Admin';
$isDentist = $user_role === 'Dentist';
$isReceptionist = $user_role === 'Receptionist';
$isAssistant = $user_role === 'Assistant';

// Get full name
$full_name = $_SESSION['user_name'] ?? 'Admin';

if (isset($_SESSION['user_name'])) {

    $username = mysqli_real_escape_string($conn, $_SESSION['user_name']);

    $sqlUser = "SELECT `full_name`
                FROM accounts
                WHERE username = '$username'
                LIMIT 1";

    $resUser = mysqli_query($conn, $sqlUser);

    if ($resUser && mysqli_num_rows($resUser) > 0) {
        $rowUser = mysqli_fetch_assoc($resUser);

        $full_name = trim($rowUser['full_name']);
    }
}

// Redirect patient users to mob-dashboard.php
if (isset($_SESSION['user_email'])) {
    header("Location: mob-dashboard.php");
    exit();
}
?>

<div class="sidebar">
    <ul>
        <li>
            <img src="icon/logo.png" style="width: 100px; height: 100px; display: block; margin: auto;">
        </li>
        <?php if ($isAdmin || $isDentist || $isReceptionist || $isAssistant): ?>
        <li><a href="dashboard.php" data-tooltip="Dashboard">
            <img src="icon/home.png"><span>Home</span>
        </a></li>
        <?php endif; ?>
        <?php if ($isAdmin || $isDentist || $isReceptionist): ?>
        <li><a href="patients.php" data-tooltip="Patients">
            <img src="icon/patient.png"><span>Patients</span>
        </a></li>
        <?php endif; ?>
        <?php if ($isAdmin || $isDentist || $isReceptionist || $isAssistant): ?>
        <li><a href="official.php" data-tooltip="Schedule">
            <img src="icon/schedule.png"><span>Schedule</span>
        </a></li>
        <?php endif; ?>
        <?php if ($isAdmin || $isDentist): ?>
        <li><a href="metrics.php" data-tooltip="Analytics">
            <img src="icon/performance2.png"><span>Analytics</span>
        </a></li>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
        <li><a href="accounts.php" data-tooltip="Settings">
            <img src="icon/settings.png"><span>Settings</span>
        </a></li>
        <?php endif; ?>
        <li><a href="confirm-logout.php" data-tooltip="Logout">
            <img src="icon/logout.png"><span>Logout</span>
        </a></li>
    </ul>
</div>

<script>
    function resetSidebarOnResize() {
        const sidebar = document.querySelector('.sidebar');
        const body = document.body;
    
        if (!sidebar) return;
    
        if (window.innerWidth > 992) {
            sidebar.classList.remove('active');
            sidebar.classList.remove('minimized');
            body.classList.remove('sidebar-minimized');
        }
    }
    
    window.addEventListener('resize', resetSidebarOnResize);
    window.addEventListener('load', resetSidebarOnResize);
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.querySelector('.sidebar-toggle');
        
        const links = document.querySelectorAll('.sidebar a');
        const current = window.location.pathname.split("/").pop();
        
        links.forEach(link => {
            const href = link.getAttribute('href');
        
            // Normal exact match
            if (href === current) {
                link.classList.add('active');
            }
        
            // Schedule pages group
            const schedulePages = [
                'official.php',
                'request.php',
                'archive.php',
                'block-dates.php'
            ];
        
            if (schedulePages.includes(current) && href === 'official.php') {
                link.classList.add('active');
            }
            // Account pages group
            const settingsPages = [
                'accounts.php',
                'services.php',
                'logs.php'
            ];
            
            if (settingsPages.includes(current) && href === 'accounts.php') {
                link.classList.add('active');
            }
        });
        
        // Optional: start expanded on desktop, minimized on mobile
        if (window.innerWidth <= 992) {
            sidebar.classList.add('minimized');
        }
    
        toggleBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('minimized');
            document.body.classList.toggle('sidebar-minimized');
        });
    
        // Optional: persist state in localStorage
        // ...
    });
</script>