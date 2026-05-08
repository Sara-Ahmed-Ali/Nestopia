<?php
include "../../language.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['otp'])) {
    $enteredOtp = $_POST['otp'];

    if (isset($_SESSION['otp']) && isset($_SESSION['otp_expiry'])) {
        if (time() > $_SESSION['otp_expiry']) {
            $_SESSION['message'] = $lang['otp-expired'];
            header("Location: ../../forgot_password.php");
            exit();
        }

        if ($enteredOtp == $_SESSION['otp']) {
            $_SESSION['otp_verified'] = true;       
            $_SESSION['reset_email'] = $_SESSION['reset_email'];
            $_SESSION['message'] = $lang['otp-verified'];
            header("Location: reset_pass.php");
            exit();
        } else {
            $_SESSION['message'] = $lang['invalid-otp'];
            header("Location: ../../verify_otp.php");
            exit();
        }
    } else {
        $_SESSION['message'] = $lang['no-otp'];
        header("Location: ../../forgot_password.php");
        exit();
    }
}
