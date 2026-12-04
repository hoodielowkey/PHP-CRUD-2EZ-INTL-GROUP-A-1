<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Logout</title>
    <style>
        .modal {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .modal-content {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #fff;
        }
        .modal-content button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-yes {
            background-color: #00acc1;
            color: #fff;
        }
        .btn-no {
            background-color: #777;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="modal">
    <div class="modal-content">
        <h2>Are you sure you want to logout?</h2>
        <form method="post" action="process-logout.php">
            <button type="submit" name="confirm_logout" class="btn-yes">Yes</button>
            <button type="button" class="btn-no" onclick="window.location.href='patient-dashboard.php'">No</button>
        </form>
    </div>
</div>

</body>
</html>
