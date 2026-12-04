<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once 'config/constant.php';

// Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// Handle AJAX profile update
if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    header('Content-Type: application/json');

    $field = $_POST['field'] ?? '';
    $value = trim($_POST['value'] ?? '');

    $allowed = ['patient_name', 'birthdate', 'contact', 'address'];
    if (!in_array($field, $allowed) || empty($value)) {
        echo json_encode(['success' => false, 'error' => 'Invalid field or value']);
        exit;
    }

    // Validate birthdate format
    if ($field === 'birthdate' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        echo json_encode(['success' => false, 'error' => 'Invalid date format']);
        exit;
    }

    $sql = "UPDATE patients SET `$field` = ? WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $value, $user_email);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    mysqli_stmt_close($stmt);
    exit;
}

// Handle password change
if (isset($_POST['action']) && $_POST['action'] === 'change_password') {
    header('Content-Type: application/json');

    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($current) || empty($new) || empty($confirm)) {
        echo json_encode(['success' => false, 'error' => 'All fields required']);
        exit;
    }

    if ($new !== $confirm) {
        echo json_encode(['success' => false, 'error' => 'Passwords do not match']);
        exit;
    }

    $sql = "SELECT password FROM patients WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $user_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if (!$row || !password_verify($current, $row['password'])) {
        echo json_encode(['success' => false, 'error' => 'Current password incorrect']);
        exit;
    }

    $new_hash = password_hash($new, PASSWORD_DEFAULT);
    $update_sql = "UPDATE patients SET password = ? WHERE email = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, 'ss', $new_hash, $user_email);

    if (mysqli_stmt_execute($update_stmt)) {
        echo json_encode(['success' => true, 'message' => 'Password updated']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Update failed']);
    }
    exit;
}

// Fetch current user data
$sql = "SELECT patient_name, birthdate, email, contact, address, created_at, login_time 
        FROM patients 
        WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $user_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result) ?: [];
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <title>Account Settings</title>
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
            <div class="plain-heading">Account Information</div>
            
            <div class="info-row">
                <label>Patient Name</label>
                <input type="text" id="patient_name" value="<?= htmlspecialchars($patient['patient_name'] ?? '') ?>" disabled>
                <button class="edit-btn" data-target="patient_name">Edit</button>
                <button class="save-btn" data-target="patient_name" style="display:none;">Save</button>
                <button class="cancel-btn" data-target="patient_name" style="display:none;">Cancel</button>
            </div>

            <div class="info-row">
                <label>Email Address</label>
                <input type="email" id="email" value="<?= htmlspecialchars($patient['email'] ?? $_SESSION['user_email'] ?? '') ?>" disabled>
            </div>

            <div class="info-row">
                <label>Contact Number</label>
                <input type="tel" id="contact" value="<?= htmlspecialchars($patient['contact'] ?? '') ?>" disabled>
                <button class="edit-btn" data-target="contact">Edit</button>
                <button class="save-btn" data-target="contact" style="display:none;">Save</button>
                <button class="cancel-btn" data-target="contact" style="display:none;">Cancel</button>
            </div>

            <div class="info-row">
                <label>Address</label>
                <textarea id="address" disabled style="flex:1; padding:8px; border:1px solid #ccc; border-radius:4px;"><?= htmlspecialchars($patient['address'] ?? '') ?></textarea>
                <button class="edit-btn" data-target="address">Edit</button>
                <button class="save-btn" data-target="address" style="display:none;">Save</button>
                <button class="cancel-btn" data-target="address" style="display:none;">Cancel</button>
            </div>

            <div class="info-row">
                <label>Birthdate</label>
                <input type="date" id="birthdate" value="<?= htmlspecialchars($patient['birthdate'] ?? '') ?>" disabled>
                <button class="edit-btn" data-target="birthdate">Edit</button>
                <button class="save-btn" data-target="birthdate" style="display:none;">Save</button>
                <button class="cancel-btn" data-target="birthdate" style="display:none;">Cancel</button>
            </div>

            <div class="info-row">
                <label>Account Created</label>
                <input type="text" value="<?= $patient['created_at'] ? date('F j, Y g:i A', strtotime($patient['created_at'])) : 'N/A' ?>" disabled>
            </div>

            <div class="info-row">
                <label>Last Login</label>
                <input type="text" value="<?= !empty($patient['login_time']) ? humanReadableTime($patient['login_time']) : 'Never' ?>" disabled>
            </div>
        </div>

        <div class="half-box">
            <div class="plain-heading">Change Password</div>
            <form id="password-form">
                <div class="info-row">
                    <label>Current Password</label>
                    <input type="password" id="current_password" required>
                </div>
                <div class="info-row">
                    <label>New Password</label>
                    <input type="password" id="new_password" required>
                </div>
                <div class="info-row">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirm_password" required>
                </div>
                <button type="submit" class="edit-btn">Update Password</button>
            </form>
            <div id="password-message" class="message"></div>
        </div>
    </main>

    <?php include 'menu-footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Edit/Save/Cancel for profile fields
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const field = btn.dataset.target;
                const input = document.getElementById(field);
                const editBtn = btn;
                const saveBtn = document.querySelector(`.save-btn[data-target="${field}"]`);
                const cancelBtn = document.querySelector(`.cancel-btn[data-target="${field}"]`);

                input.disabled = false;
                input.focus();
                editBtn.style.display = 'none';
                saveBtn.style.display = 'inline-block';
                cancelBtn.style.display = 'inline-block';
            });
        });

        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const field = btn.dataset.target;
                const input = document.getElementById(field);
                const editBtn = document.querySelector(`.edit-btn[data-target="${field}"]`);
                const saveBtn = document.querySelector(`.save-btn[data-target="${field}"]`);

                input.disabled = true;
                editBtn.style.display = 'inline-block';
                saveBtn.style.display = 'none';
                btn.style.display = 'none';
            });
        });

        document.querySelectorAll('.save-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const field = btn.dataset.target;
                const input = document.getElementById(field);
                const value = input.value.trim();

                if (!value) {
                    alert('Field cannot be empty');
                    return;
                }

                fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=update_profile&field=${field}&value=${encodeURIComponent(value)}`
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        input.disabled = true;
                        alert('Updated successfully!');
                    } else {
                        alert('Error: ' + (data.error || 'Unknown'));
                    }
                })
                .catch(err => alert('Request failed: ' + err));
            });
        });

        // Password change form
        document.getElementById('password-form').addEventListener('submit', e => {
            e.preventDefault();
            const current = document.getElementById('current_password').value;
            const newPw = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            const msg = document.getElementById('password-message');

            if (newPw !== confirm) {
                msg.textContent = 'Passwords do not match';
                msg.className = 'error';
                return;
            }

            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=change_password&current_password=${encodeURIComponent(current)}&new_password=${encodeURIComponent(newPw)}&confirm_password=${encodeURIComponent(confirm)}`
            })
            .then(r => r.json())
            .then(data => {
                msg.textContent = data.message || data.error;
                msg.className = data.success ? 'success' : 'error';
                if (data.success) document.getElementById('password-form').reset();
            })
            .catch(err => {
                msg.textContent = 'Request failed: ' + err;
                msg.className = 'error';
            });
        });
    });
    </script>
</body>

<?php include 'home-footer.php'; ?>
</html>