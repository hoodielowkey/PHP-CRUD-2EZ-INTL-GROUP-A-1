<?php
// Show errors for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB connection
include './config/connOnly.php';

if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid request — token missing.");
}

$token = trim($_GET['token']);

// 1. Find token in DB
$stmt = $conn->prepare("
    SELECT vt.patient_id, vt.expires_at, vt.used, p.verified
    FROM verification_tokens vt
    JOIN patients p ON vt.patient_id = p.id
    WHERE vt.token = ?
    LIMIT 1
");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid token.");
}

$row = $result->fetch_assoc();

// 2. Check expiry & usage
if ($row['used'] == 1) {
    die("This verification link has already been used.");
}

if (strtotime($row['expires_at']) < time()) {
    die("This verification link has expired.");
}

// 3. Mark patient as verified
$conn->begin_transaction();
try {
    // Update patient record
    $stmt = $conn->prepare("UPDATE patients SET verified = 'yes' WHERE id = ?");
    $stmt->bind_param("i", $row['patient_id']);
    $stmt->execute();
    $stmt->close();

    // Mark token as used
    $stmt = $conn->prepare("UPDATE verification_tokens SET used = 1 WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    echo "<h2>✅ Your account has been verified successfully!</h2>";
    echo "<p>You can now <a href='https://bradedentalclinic.com/login.php'>log in</a> and book appointments.</p>";

} catch (Exception $e) {
    $conn->rollback();
    echo "Error verifying account: " . $e->getMessage();
}

$conn->close();
?>
