<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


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
    $mail->Username = '2152630@gmail.com'; // your Gmail
    $mail->Password = 'zrvp snah qcjd mwtv';    // 16-char App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender and Recipient
    $mail->setFrom('bradedentalclinic@gmail.com', 'SmartSmile Dental');
    $mail->addAddress('2152630@example.com', 'Robinhood Erfe'); // recipient

    // Email Content
    $mail->isHTML(true);
    $mail->Subject = 'Appointment Reminder';
    $mail->Body    = 'Dear Robin, this is a reminder for your appointment tomorrow at 10:00 AM.';

    $mail->send();
    echo '✅ Email sent successfully!';
} catch (Exception $e) {
    echo '❌ Email could not be sent. Error: ', $mail->ErrorInfo;
}
?>
