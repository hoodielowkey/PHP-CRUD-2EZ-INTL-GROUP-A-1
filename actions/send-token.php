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
    $mail->Password = 'zrvp snah qcjd mwtv'; // 16-char App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender and Recipient
    $mail->setFrom('bradedentalclinic@gmail.com', 'SmartSmile Dental');
    $mail->addAddress($email, $patient_name); // recipient

    // Email Content
    $mail->isHTML(true);
    $mail->Subject = 'Appointment Request';
    $mail->Body  = "Dear $patient_name, your appointment code is <strong>$appointment_code</strong>.<br><br>";
    $mail->Body .= "Please go to <a href='https://bradedentalclinic.com/appointment-creation.php'>this page</a> to check your appointment status.";


    $mail->send();
    echo '✅ Email sent successfully!';
} catch (Exception $e) {
    echo '❌ Email could not be sent. Error: ', $mail->ErrorInfo;
}
?>
