<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config/constant.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body>
<?php
if (!isset($_SESSION['user_name']) && !isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
include 'menu-header.php';
?>

<style>
    /* ---- Notifications Page ---- */

.main-content {
    padding: 20px;
    color: #fff;
}

/* Title */
.main-content h2 {
    margin-bottom: 20px;
    color: #00acc1;
}

/* Container */
#full-notif-list {
    width: 100%;
}

/* List reset */
#full-notif-list ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

/* Each notification */
#full-notif-list li {
    background: #1e1e1e;
    border-left: 5px solid #00acc1;
    padding: 15px;
    margin-bottom: 12px;
    border-radius: 10px;
    transition: 0.2s ease;
}

/* Hover effect */
#full-notif-list li:hover {
    background: #2a2a2a;
    transform: translateY(-2px);
}

/* Message */
#full-notif-list li strong {
    font-size: 15px;
    display: block;
    margin-bottom: 5px;
}

/* Date */
#full-notif-list li small {
    color: #aaa;
    font-size: 12px;
}

/* ---- Status Styles ---- */

/* Unread */
#full-notif-list li.unread {
    border-left: 5px solid #ff9800;
    background: #2a1f00;
}

/* Read */
#full-notif-list li.read {
    opacity: 0.7;
}

/* Optional: success / info / warning */
#full-notif-list li.success {
    border-left-color: #4caf50;
}

#full-notif-list li.warning {
    border-left-color: #ff9800;
}

#full-notif-list li.error {
    border-left-color: #f44336;
}

/* Empty state */
#full-notif-list p {
    text-align: center;
    color: #aaa;
    margin-top: 20px;
}
</style>

<main class="main-content">
    <h2>Your Notifications</h2>
    <div id="full-notif-list">Loading...</div>
</main>

<script>
fetch('actions/fetch-notifications.php')
    .then(r => r.json())
    .then(data => {
        const list = document.getElementById('full-notif-list');
        if (data.length === 0) {
            list.innerHTML = '<p>No notifications yet.</p>';
            return;
        }
        let html = '<ul>';
        data.forEach(n => {
            html += `<li class="${n.status}">
                <strong>${n.message}</strong><br>
                <small>${new Date(n.created_at).toLocaleString()}</small>
            </li>`;
        });
        html += '</ul>';
        list.innerHTML = html;
    });
</script>
<?php include 'menu-footer.php'; ?>