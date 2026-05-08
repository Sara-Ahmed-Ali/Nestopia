<?php
include "../server/databaseconn.php";
include "../language.php";

if (!isset($_GET['id'])) {
    header("Location: messages.php");
    exit();
}

$id = $_GET['id']; 

$result = mysqli_query($conn, "SELECT * FROM messages WHERE id='$id'");
$message = mysqli_fetch_assoc($result);

if (!$message) {
    $_SESSION['message'] = $lang['msg-notfound'];
    header("Location: messages.php");
    exit();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../server/forget_pass/php-mailer/Exception.php';
require '../server/forget_pass/php-mailer/PHPMailer.php';
require '../server/forget_pass/php-mailer/SMTP.php';

if (isset($_POST['send_reply'])) {
    $reply = $_POST['reply'];
    $to = $message['email'];
    $subject = "Reply from Nestopia";

    $mail = new PHPMailer(true);

    try { 
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sa0570040@gmail.com';  
        $mail->Password   = 'zics gqef tmwq kvia';   
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('sa0570040@gmail.com', 'Nestopia');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $reply;

        $mail->send();
        mysqli_query($conn, "UPDATE messages SET replied=1 WHERE id='$id'");
        $_SESSION['message'] = $lang['reply-success'];
        header("Location: messages.php");
        exit();

    } catch (Exception $e) {
        $_SESSION['message'] = $lang['reply-error'] . $mail->ErrorInfo;
        header("Location: respond_message.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>ADMIN</title>
    <link rel="shortcut icon" href="./img/admin.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body style="background-color: #fdf6f0;">
<!-- navbar -->
    <div class="nav">
        <nav class="navbar navbar-expand-lg me-0" style="background-color: rgb(243, 219, 190); width: 100%;">
             <div class="container-fluid justify-content-center">
                 <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
                 <div class="collapse navbar-collapse" style="padding-left: 88%;" id="navbarSupportedContent">
                 <ul class="navbar-nav mb-lg-0">
                         <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <?php echo $lang['language']; ?>
                                        </a>
                                     <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                                         <li><a class="dropdown-item" href="?lang=en">English</a></li>
                                         <li><a class="dropdown-item" href="?lang=ar">العربية</a></li>
                                      </ul>
                                          </li>
                  </ul>
             </div>
             </div>
         </nav>

         <a href="messages.php" style="
            top: 20px;
            left: 20px;
            font-size: 20px;
            text-decoration: none;
            color: #333;
            background: #f0f0f0;
            margin-top: 10px;
            margin-bottom: 20px;
            padding: 5px 9px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
            &#8592; <?php echo $lang['go-back']; ?>
         </a>
    </div>

<div class="container mt-2" style="max-width: 700px;">
    <h3>:<?php echo $lang['respond-to']; ?> <?php echo htmlspecialchars($message['name']); ?></h3> <br>
    <p><strong>:<?php echo $lang['msg2']; ?></strong> <?php echo htmlspecialchars($message['message']); ?></p>

    <?php if(isset($_SESSION['message'])) { 
        echo "<div class='alert alert-info'>".$_SESSION['message']."</div>"; 
        unset($_SESSION['message']); 
    } ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label"><?php echo $lang['your-reply']; ?></label>
            <textarea name="reply" class="form-control" style=" resize:none; overflow:auto;" rows="7" required></textarea>
        </div>
        <div class="mt-4">
        <button type="submit" name="send_reply" class="btn btn-success"><?php echo $lang['send-reply']; ?></button>
        <a href="messages.php" class="btn btn-secondary"><?php echo $lang['cancel']; ?></a>
        </div>
    </form>
</div>
<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>
