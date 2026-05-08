<?php
    // Check if admin is logged in, else redirect to login page
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: index.php');
    }
    // Destroy the session
    session_destroy();
    //To Display an admin-friendly notification
    $_SESSION["message"] = "Logged Out Successfully";
    $_SESSION["message_type"] = "success";
    header("location: index.php");