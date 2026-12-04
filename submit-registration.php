<?php
// Show errors while debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include DB connection (defines $conn as mysqli)
include './config/connOnly.php';

// Check required POST fields
if (!isset($_POST['patient_name'], $_POST['birthdate'], $_POST['email'], $_POST['contact'])) {
    die("Missing required form data.");
}

$patient_name = trim($_POST['patient_name']);
$birthdate    = $_POST['birthdate']; // YYYY-MM-DD format
$email        = trim($_POST['email']);
$contact      = trim($_POST['contact']);
$password     = md5('1234');

// 1. Insert patient
$stmt = $conn->prepare(
    "INSERT INTO patients (patient_name, birthdate, email, verified, password, contact) 
     VALUES (?, ?, ?, 'no', ?, ?)"
);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param('sssss', $patient_name, $birthdate, $email, $password, $contact);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$patient_id = $stmt->insert_id;

// 2. Generate secure token & expiry
$token  = bin2hex(random_bytes(16));
$expiry = date("Y-m-d H:i:s", time() + 300); // 5 minutes

// 3. Insert into verification_tokens table (mysqli)
$stmt = $conn->prepare("
    INSERT INTO verification_tokens (patient_id, token, request_ip, created_at, expires_at, used)
    VALUES (?, ?, ?, NOW(), ?, 0)
");
if (!$stmt) {
    die("Prepare failed (token insert): " . $conn->error);
}
$ip = $_SERVER['REMOTE_ADDR'];
$stmt->bind_param('isss', $patient_id, $token, $ip, $expiry);
$stmt->execute();

// 4. Create verification link
$verification_link = "https://bradedentalclinic.com/verify.php?token=" . urlencode($token);

// 5. Send email using PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

$mail = new PHPMailer(true);

try {
    // SMTP Settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = '2152630@gmail.com';
    $mail->Password = 'zrvp snah qcjd mwtv'; // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender & Recipient
    $mail->setFrom('bradedentalclinic@gmail.com', 'SmartSmile Dental');
    $mail->addAddress($email, $patient_name);

    // Email Content
    $mail->isHTML(true);
    $mail->Subject = 'Verify Your SmartSmile Dental Account';
    $mail->Body  = "Dear $patient_name,<br><br>";
    $mail->Body .= "Thank you for registering.<br>";
    $mail->Body .= "Please click <a href='$verification_link'>this link</a> to verify your account.<br>";
    $mail->Body .= "Password: 1234<br>";
    $mail->Body .= "This link will expire in 5 minutes.<br><br>";
    $mail->Body .= "Best regards,<br>SmartSmile Dental";

    $mail->send();

    // JavaScript popup + redirect back to form
    echo "<script>alert('✅ Registration successful! Please check your email to verify your account.'); window.location.href='login.php';</script>";

} catch (Exception $e) {
    echo "<script>alert('❌ Email could not be sent. Error: " . addslashes($mail->ErrorInfo) . "'); window.history.back();</script>";
}
?>
