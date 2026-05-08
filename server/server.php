<?php
include "databaseconn.php";
include "../language.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}?>

<?php

// Sign Up
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['button_submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($check) > 0) { 
        $_SESSION['signup_error'] = $lang['user-exist'];
    
        $_SESSION['signup_old_data'] = [
            'username' => $_POST['username'],
            'age' => $_POST['age'],
            'email' => $_POST['email'],
            'city' => $_POST['city'],
            'state' => $_POST['state'],
            'zip' => $_POST['zip'],
        ];
    
        header("Location: ../signup.php");
        exit();
    }
    

     $sql = "INSERT INTO users (username, age, email, password, city, state, zip) 
               VALUES('$username','$age','$email', '$password', '$city', '$state', '$zip')";

     $result = mysqli_query($conn, $sql);
 
    if ($result) {
        $_SESSION['signup_success'] = $lang['signup-success'];
        header("Location: ../index.php");
        exit();
    } 
        else{
            $_SESSION['signup_error'] = $lang['signup-error'];
            header("Location: ../signup.php");
            exit();  
        }
}


//Login
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['button_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    $checkuser = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if ($row = mysqli_fetch_assoc($checkuser)) {

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user'] = $row['username']; 
            $_SESSION['email'] = $row['email']; 
            $_SESSION['message'] = $lang['login-success'];
            header("Location: ../home.php");
            exit();
        } 
        else {
            $_SESSION['message'] = $lang['login-error'];
            $_SESSION['login_old_data'] = [
                'username' => $_POST['username']
            ];
            header("Location: ../index.php");
            exit();
        }
        
    } 
    else {
        $_SESSION['message'] = $lang['no-user'];
        $_SESSION['login_old_data'] = [
            'username' => $_POST['username']
        ];
        header("Location: ../index.php");
        exit();
    }
    
} 

// Logout
session_start();
session_unset(); 
session_destroy(); 

header("Location: ../index.php");
exit();


?>





