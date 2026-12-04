<?php
include('config/constant.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect all pages using sidebar
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Set timezone for correct local time (Philippines)
date_default_timezone_set('Asia/Manila');
?>

<div class="sidebar">
    <h2>🦷 SmartSmile</h2>

    <!-- Date & Time -->
    <div class="datetime">
        <div id="datetime"></div>

    </div>

    <!-- Unordered List -->
    <ul>
        <li><a href="patient-dashboard.php"><img src="icon/performance.png"><span>Dashboard</span></a></li>
        <li><a href="patient-appointment-creation.php"><img src="icon/schedule.png"><span>Schedule</span></a></li>
        <li><a href="patient-account.php"><img src="icon/settings.png"><span>Settings</span></a></li>
        <li><a href="patient-confirm-logout.php"><img src="icon/logout.png"><span>Logout</span></a></li>
    </ul>
</div>

<script>
function updateClock() {
    const now = new Date();
    const options = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true,
        weekday: 'short'
    };

    const formatted = now.toLocaleString('en-US', options);
    document.getElementById('datetime').innerText = formatted;
}

setInterval(updateClock, 1000); // update every second
updateClock(); // initial call
</script>
