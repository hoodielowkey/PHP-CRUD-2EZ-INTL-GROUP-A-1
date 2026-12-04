<?php
require_once "config/constant.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($password)) {
        echo json_encode([
            "status" => "error",
            "message" => "Both fields are required."
        ]);
        exit();
    }

    // --- 1. Try accounts table ---
    $stmt = $conn->prepare(
        "SELECT id, username, password FROM accounts WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $db_username, $db_password);
        $stmt->fetch();

        if (md5($password) === $db_password) {
            $_SESSION["user_id"] = $id;
            $_SESSION["user_name"] = $db_username;

            mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                                 VALUES ('$db_username', 'log in', 'none', 'success')");
            mysqli_query($conn, "UPDATE accounts SET login_time = CURRENT_TIMESTAMP WHERE username = '$db_username'");

            header("Location: dashboard.php");
            exit();
        } else {
            mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                                 VALUES ('$db_username', 'log in', 'wrong password', 'failed')");
            echo "<script>alert('Login credentials don\\'t match. Please try again.'); window.location.href = 'login.php';</script>";
            exit();
        }
    }

    $stmt->close();

    // --- 2. Try patients table ---
    $stmt = $conn->prepare(
        "SELECT id, email, password FROM patients WHERE email = ? AND verified = 'yes'"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $db_email, $db_password);
        $stmt->fetch();

        if (md5($password) === $db_password) {
            $_SESSION["user_id"] = $id;
            $_SESSION["user_email"] = $db_email;

            mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                                 VALUES ('$db_email', 'log in', 'none', 'success')");

            mysqli_query($conn, "UPDATE patients SET login_time = CURRENT_TIMESTAMP WHERE email = '$db_email'");

            header("Location: patient-dashboard.php");
            exit();
        } else {
            mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                                 VALUES ('$db_email', 'log in', 'wrong password', 'failed')");
            echo "<script>alert('Login credentials don\\'t match. Please try again.'); window.location.href = 'login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Account not verified! Please go to your mailbox.'); window.location.href = 'login.php';</script>";
            exit();
    }

    $stmt->close();

    // --- 3. Neither accounts nor patients match ---
    mysqli_query($conn, "INSERT INTO logs (username, action, affected_data, status) 
                         VALUES ('$username', 'log in', 'username does not exist', 'failed')");
    echo "<script>alert('No such account exists.'); window.location.href = 'login.php';</script>";
    exit();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>
