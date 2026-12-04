<?php
session_start();

// If already not logged in → go to login
if (!isset($_SESSION['user_name']) && !isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Optional: detect if this is admin (you can use your own logic)
$is_admin = isset($_SESSION['user_name']); // adjust based on how you set admin session
$dashboard_page = $is_admin ? 'dashboard.php' : 'mob-dashboard.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Logout - SmartSmile</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .modal {
            background: rgba(0,0,0,0.6);
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 420px;
            width: 90%;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        h2 {
            margin-bottom: 24px;
            color: #f1f5f9;
        }
        .buttons {
            display: flex;
            justify-content: center;
            gap: 16px;
        }
        button {
            padding: 12px 28px;
            font-size: 1.05rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-yes {
            background: #0ea5e9;
            color: white;
        }
        .btn-yes:hover {
            background: #0284c7;
        }
        .btn-no {
            background: #475569;
            color: white;
        }
        .btn-no:hover {
            background: #64748b;
        }
    </style>
</head>
<body>
<div class="modal">
    <div class="modal-content">
        <h2>Are you sure you want to log out?</h2>
        <form method="post" action="process-logout.php">
            <div class="buttons">
                <button type="submit" name="confirm_logout" class="btn-yes">Yes, log out</button>
                <button type="button" class="btn-no" 
                        onclick="window.location.href='<?php echo $dashboard_page; ?>'">
                    No, cancel
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>