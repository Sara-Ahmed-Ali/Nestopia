<?php
include "../../language.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../databaseconn.php'); 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'php-mailer/Exception.php';
require 'php-mailer/PHPMailer.php';
require 'php-mailer/SMTP.php';

function sendResetEmail($to, $message) {
    $mail = new PHPMailer(true);
    try {

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sa0570040@gmail.com'; 
        $mail->Password = 'zics gqef tmwq kvia';    
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('sa0570040@gmail.com', 'Nestopia');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset OTP';
        $mail->Body = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $otp = rand(100000, 999999); 
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_expiry'] = time() + 300; 
    $_SESSION['reset_email'] = $email;
    $message = "Your OTP code is: <b>$otp</b>";

    if (sendResetEmail($email, $message)) {
        $_SESSION['message'] = $lang['sent-otp-success'];
        $_SESSION['otp'] = $otp;
        header("Location: ../../verify_otp.php");
    } else {
        $_SESSION['message'] = $lang['sent-otp-error'];
        header("Location: ../../forgot_password.php");
    }

}
?>
