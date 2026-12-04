<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/admin-page.css">
</head>

<!-- Hamburger / toggle button – only visible on mobile -->
<button class="sidebar-toggle" aria-label="Toggle sidebar">
    ☰
</button>

<?php

include 'sidebar.php';
include 'right-side-bar.php';
    if (!$isAdmin) {
        echo "<script>window.location.href='dashboard.php';</script>";
        exit();
    }

$CRON_DIR = __DIR__ . '/cron/';  // adjust path if cron folder is elsewhere
$status_messages = [];

// Handle toggle request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle'])) {
    $file = basename($_POST['toggle']);
    $script_path = $CRON_DIR . $file;
    $disable_flag = $script_path . '.disabled';

    if (!file_exists($script_path) || !is_file($script_path)) {
        $status_messages[] = "File not found: $file";
    } elseif (isset($_POST['action']) && $_POST['action'] === 'disable') {
        if (touch($disable_flag)) {
            $status_messages[] = "<strong>$file</strong> → <span style='color: #e74c3c;'>DISABLED</span>";
        } else {
            $status_messages[] = "Failed to disable $file";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'enable') {
        if (file_exists($disable_flag) && unlink($disable_flag)) {
            $status_messages[] = "<strong>$file</strong> → <span style='color: #27ae60;'>ENABLED</span>";
        } else {
            $status_messages[] = "Failed to enable $file";
        }
    }
}

// Get all .php files in cron folder
$cron_files = glob($CRON_DIR . '*.php');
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
        
        <div class="nav-btn active">
            <a href="cron-jobs.php">
                AUTOMATION
            </a>
        </div>
    </div>
    
    <h1>Clinic Automation</h1>

    <?php if (!empty($status_messages)): ?>
        <div style="background:#f0f8ff; border-left:5px solid #3498db; padding:15px; margin:15px 0; border-radius:4px;">
            <ul style="margin:0; padding-left:20px;">
                <?php foreach ($status_messages as $msg): ?>
                    <li><?= $msg ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <h2 style="margin-left: 10px;">Automated Tasks</h2>
        <p style="color:#7f8c8d; margin-bottom:25px; margin-left: 10px;">
            Enable or disable background tasks that run automatically (reminders, cleanup, reports, etc.).
        </p>

        <?php if (empty($cron_files)): ?>
            <p style="text-align:center; color:#95a5a6; padding:40px 0;">
                No automation scripts found in <code>/cron/</code> folder.
            </p>
        <?php else: ?>
            <table class="main-table">
                <thead>
                    <tr style="background:#ecf0f1;">
                        <th style="padding:12px; text-align:left;">Script</th>
                        <th style="padding:12px; text-align:center;">Status</th>
                        <th style="padding:12px; text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cron_files as $script): 
                        $filename = basename($script);
                        $disable_flag = $script . '.disabled';
                        $is_disabled = file_exists($disable_flag);
                    ?>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:14px; font-family:monospace;"><?= htmlspecialchars($filename) ?></td>
                        <td style="padding:14px; text-align:center; font-weight:bold;">
                            <?php if ($is_disabled): ?>
                                <span style="color:#e74c3c;">DISABLED</span>
                            <?php else: ?>
                                <span style="color:#27ae60;">ENABLED</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:14px; text-align:center;">
                            <form method="post" style="margin:0;">
                                <input type="hidden" name="toggle" value="<?= htmlspecialchars($filename) ?>">
                                <?php if ($is_disabled): ?>
                                    <input type="hidden" name="action" value="enable">
                                    <button type="submit" style="background:#27ae60; color:white; border:none; padding:8px 16px; border-radius:4px; cursor:pointer;">
                                        Enable
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="action" value="disable">
                                    <button type="submit" style="background:#e74c3c; color:white; border:none; padding:8px 16px; border-radius:4px; cursor:pointer;">
                                        Disable
                                    </button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="table-container">
        <h4 style="margin-left: 10px;"><strong>Note:</strong> Disabled scripts are skipped by your scheduler (e.g. cron tab entry should check for .disabled file before running).</h4>
        <br><br>
        <h4 style="margin-left: 10px;">Example cron entry (recommended):</h4>
        <pre style="background:#eee; padding:10px; border-radius:4px; overflow:auto;">
* * * * * [ -f /path/to/cron/cleanup-pending.php.disabled ] || php /path/to/cron/cleanup-pending.php >> /path/to/logfile.log 2>&1
        </pre>
    </div>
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