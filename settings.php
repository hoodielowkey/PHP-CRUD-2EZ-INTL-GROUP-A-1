<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config/connOnly.php';

// Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// Fetch current user data
$sql = "SELECT patient_name, birthdate, email, contact, address, created_at, login_time, 
        email_reminders, email_notifications, announcements, reminder_timing
        FROM patients 
        WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $user_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result) ?: [];
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <title>General Settings</title>
    <style>
        .info-row { display: flex; align-items: center; margin-bottom: 15px; }
        .info-row label { width: 180px; font-weight: 500; }
        .info-row input, .info-row textarea { flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px; max-width: 350px; }
        .info-row input:disabled, .info-row textarea:disabled { background: #f9f9f9; }
        .edit-btn, .save-btn, .cancel-btn { margin-left: 10px; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        .edit-btn { background: #007bff; color: white; }
        .save-btn { background: #28a745; color: white; }
        .cancel-btn { background: #dc3545; color: white; }
        .message { margin: 15px 0; padding: 10px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; }
        .error   { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <?php include 'menu-header.php'; ?>

    <main class="main-content">
        <div class="half-box">
            <div class="plain-heading">General Settings</div>
            <form method="POST" action="actions/update-settings.php">

            <div class="info-row">
                <label>Email Reminders</label>
                <input type="checkbox" name="email_reminders" value="yes"
                    <?= ($user['email_reminders'] ?? '') === 'yes' ? 'checked' : '' ?>>
            </div>
            
            <div class="info-row">
                <label>Email Notifications</label>
                <input type="checkbox" name="email_notifications" value="yes"
                    <?= ($user['email_notifications'] ?? '') === 'yes' ? 'checked' : '' ?>>
            </div>
            
            <div class="info-row">
                <label>Clinic Announcements</label>
                <input type="checkbox" name="announcements" value="yes"
                    <?= ($user['announcements'] ?? '') === 'yes' ? 'checked' : '' ?>>
            </div>
            
            <div class="info-row">
                <label>Reminder Timing</label>
                <select name="reminder_timing">
                    <option value="same_day" <?= ($user['reminder_timing'] ?? '') === 'same_day' ? 'selected' : '' ?>>Same Day</option>
                    <option value="1_day" <?= ($user['reminder_timing'] ?? '') === '1_day' ? 'selected' : '' ?>>1 Day Before</option>
                    <option value="1_week" <?= ($user['reminder_timing'] ?? '') === '1_week' ? 'selected' : '' ?>>1 Week Before</option>
                </select>
            </div>
            
            <button type="submit" class="save-btn">Save Settings</button>
            
            </form>
        </div>
    </main>

    <?php include 'menu-footer.php'; ?>

    
</body>

<?php include 'home-footer.php'; ?>
</html>