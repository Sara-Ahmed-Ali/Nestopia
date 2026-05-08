<?php
include "databaseconn.php";
include "../language.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['button_submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    if ($user_id) {
         $sql = "INSERT INTO messages (name, email, message, user_id) 
               VALUES('$name','$email', '$message','$user_id')";

         $result = mysqli_query($conn, $sql);

         if ($result) {
            $_SESSION['show_modal'] = true;
            header("Location: ../contact us.php");
            exit();
        } 
        else {

            $_SESSION['message_error'] = $lang['msg-error'];
            header("Location: ../contact us.php");
            exit();  
                }
    } 
    else {
           $_SESSION['message_error'] = $lang['msg-error'];
            header("Location: ../index.php");
            exit();  
                }    
}

?>