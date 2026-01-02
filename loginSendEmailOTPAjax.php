<?php
require_once("conection.php");
session_start();
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once "PHPMailer/PHPMailer.php";
require_once "PHPMailer/SMTP.php";
require_once "PHPMailer/Exception.php";
require_once "PHPMailer/OAuthCredential.php";


$currentTime = $_POST['currentTime'] ?? time();
$emailId =$_POST['emailId'];


$otpCode = rand(11111, 99999);
unset($_SESSION['loginOTP']);
$_SESSION['loginOTP'] = md5($otpCode); // For security, you could store plain OTP for testing if needed

$mailSubject = "Zanthium Technosoft OTP Verification";
$newMsg = '
<html>
<head><title>Zanthium Technosoft OTP Verification</title></head>
<body style="background-color:#ffffff; color:#222222; font-family:Arial, Helvetica, sans-serif; font-size:14px;">
    <p>Dear Zanthium Technosoft User,</p>
    <p>We have received a request to register/login to your Zanthium Technosoft account.</p>
    <p><strong style="font-size:18px; color:#4b2996;">OTP Code: ' . htmlspecialchars($otpCode) . '</strong></p>
    <p>This OTP is valid for a limited time. Please do not share it.</p>
    <br>
    <p>Best regards,<br><strong>Zanthium Technosoft Team</strong></p>
</body>
</html>';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = smtpServer;
    $mail->SMTPAuth = true;
    $mail->Username = EmailCode;
    $mail->Password = addCode;
    $mail->Port = smtpPort;
    $mail->SMTPSecure = "tls";

    $mail->smtpConnect([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $mail->isHTML(true);
    $mail->setFrom(EmailCode, mailerName);
    $mail->addAddress($emailId);
    $mail->Subject = $mailSubject;
    $mail->Body = $newMsg;

    $mail->send();
echo "OTP sent to your Email ID";
} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>