<?php
require_once "config/constant.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($password)) {
        echo "<script>alert('Both fields are required.'); window.location.href='index.php';</script>";
        exit();
    }

    // --- 1. Try admin/accounts table ---
    $stmt = $conn->prepare(
        "SELECT id, username, password, status, role, failed_attempts, locked_until
        FROM accounts
        WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows === 1) {

        $stmt->bind_result($id, $db_username, $db_password, $db_status, $db_role, $failed_attempts, $locked_until);
        $stmt->fetch();
        
        // Before checking
        if (!empty($locked_until) && strtotime($locked_until) > time()) {
            echo "<script>
                alert('Too many failed attempts. Try again later.');
                window.location.href='index.php';
            </script>";
            exit();
        }

        if (password_verify($password, $db_password)) {

            if ($db_status !== 'Active') {
                mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                                     VALUES ('$db_username', 'log in', 'disabled account', 'failed')");

                echo "<script>
                    alert('This account is disabled. Please contact the administrator.');
                    window.location.href='index.php';
                </script>";
                exit();
            }

            $_SESSION["user_id"] = $id;
            $_SESSION["user_name"] = $db_username;
            $_SESSION["user_role"] = $db_role;

            mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                                 VALUES ('$db_username', 'log in', 'none', 'success')");

            mysqli_query($conn, "
                UPDATE accounts 
                SET failed_attempts = 0, 
                    locked_until = NULL, 
                    login_time = CURRENT_TIMESTAMP 
                WHERE username = '$db_username'
            ");

            header("Location: dashboard.php");
            exit();

        } else {

            $new_attempts = $failed_attempts + 1;
        
            if ($new_attempts >= 5) {
        
                $update_stmt = $conn->prepare("
                    UPDATE accounts
                    SET failed_attempts = ?, 
                        locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                    WHERE username = ?
                ");
        
            } else {
        
                $update_stmt = $conn->prepare("
                    UPDATE accounts
                    SET failed_attempts = ?
                    WHERE username = ?
                ");
            }
        
            $update_stmt->bind_param("is", $new_attempts, $db_username);
            $update_stmt->execute();
            $update_stmt->close();
        
            mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status)
                                 VALUES ('$db_username', 'log in', 'wrong password', 'failed')");
        
            echo "<script>
                alert('Wrong password. Attempt {$new_attempts} of 5.');
                window.location.href='index.php';
            </script>";
            exit();
        }
    }

    $stmt->close();

    // --- 2. Try patient table ---
    $stmt = $conn->prepare(
        "SELECT id, email, patient_name, contact, password 
         FROM patients 
         WHERE email = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($id, $db_email, $db_patient_name, $db_contact, $db_password);
        $stmt->fetch();

        if (password_verify($password, $db_password)) {

            $_SESSION["user_id"]       = $id;
            $_SESSION["user_email"]    = $db_email;
            $_SESSION["user_name"]     = $db_patient_name;
            $_SESSION["user_contact"]  = $db_contact ?? '';

            $log_stmt = $conn->prepare(
                "INSERT INTO logs (username, action, affected_data, status) 
                 VALUES (?, 'log in', 'none', 'success')"
            );
            $log_stmt->bind_param("s", $db_email);
            $log_stmt->execute();
            $log_stmt->close();

            $update_stmt = $conn->prepare(
                "UPDATE patients SET login_time = CURRENT_TIMESTAMP WHERE email = ?"
            );
            $update_stmt->bind_param("s", $db_email);
            $update_stmt->execute();
            $update_stmt->close();

            header("Location: mob-dashboard.php");
            exit();

        } else {
            $log_stmt = $conn->prepare(
                "INSERT INTO logs (username, action, affected_data, status) 
                 VALUES (?, 'log in', 'wrong password', 'failed')"
            );
            $log_stmt->bind_param("s", $db_email);
            $log_stmt->execute();
            $log_stmt->close();

            echo "<script>
                alert('Login credentials don\\'t match. Please try again.');
                window.location.href='index.php';
            </script>";
            exit();
        }
    }

    $stmt->close();

    echo "<script>
        alert('No such account exists.');
        window.location.href='index.php';
    </script>";
    exit();

} else {
    echo "<script>
        alert('Invalid request.');
        window.location.href='index.php';
    </script>";
    exit();
}
?>