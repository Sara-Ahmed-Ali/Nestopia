<?php
include "../databaseconn.php";
include "../../language.php"; 

if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    $_SESSION['message'] = $lang['verify-otp-first'];
    header("Location: ../../verify_otp.php");
    exit();
}

if (isset($_POST['reset_password'])) {
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $email = $_SESSION['reset_email']; 

    if ($new_password !== $confirm_password) {
        $_SESSION['message'] = $lang['not-match'];
        header("Location: reset_pass.php");
        exit();
    } 
    else {

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = mysqli_query($conn, "UPDATE users SET password='$hashed_password' WHERE email='$email'");

        if ($update) {
            $_SESSION['message'] = $lang['reset-pass-success'];

            unset($_SESSION['otp']);
            unset($_SESSION['otp_verified']);
            unset($_SESSION['reset_email']);
            header("Location: ../../index.php");
            exit();
        } 
        else {
            $_SESSION['message'] = $lang['reset-pass-error'];
            header("Location: reset_pass.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Nestopia</title>
    <link rel="shortcut icon" href="./imgs/sofa.favicon.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../Css/all.min.css">
    <link rel="stylesheet" href="../../Css/bootstrap.min.css">
    <link rel="stylesheet" href="../../Css/style.css">
</head>
<body>

<!-- navbar -->
    <div class="nav">
        <nav class="navbar navbar-expand-lg me-0" style="background-color: rgb(250, 188, 113); width: 100%;">
             <div class="container-fluid">
                 <a class="navbar-brand" href=""><h2 class="logo mt-1 pe-5 fs-2"> NESTOPIA </h2> </a>
                 <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
             <div class="collapse navbar-collapse" style="padding-left: 65%;" id="navbarSupportedContent">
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
    </div>

<div class="container mt-5" style="max-width: 500px;">
    <?php if(isset($_SESSION['message'])) { 
        echo "<div class='alert alert-info'>".$_SESSION['message']."</div>"; 
        unset($_SESSION['message']); 
    } ?>

    <h3 class="mb-3 text-center"><?php echo $lang['reset-pass']; ?></h3>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="newPassword" class="form-label"><?php echo $lang['new-pass']; ?></label>
            <input type="password" name="new_password" id="newPassword" class="form-control"
            pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}" 
            title="Password must be at least 8 characters long and include an uppercase letter, a lowercase letter, and a number."
            required>
        </div>

        <div class="mb-3">
            <label for="confirmPassword" class="form-label"><?php echo $lang['confirm-pass']; ?></label>
            <input type="password" name="confirm_password" id="confirmPassword" class="form-control" required>
        </div>

    <div class="form-check mb-4 mt-4">
       <input class="form-check-input" type="checkbox" value="" id="showPasswordCheckbox" onclick="togglePasswords()">
       <label class="form-check-label" for="showPasswordCheckbox">
        <?php echo $lang['show-pass']; ?>
       </label>
    </div>

        <button type="submit" name="reset_password" class="btn btn-primary w-100"> <?php echo $lang['save-pass']; ?> </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePasswords() {
    const newPass = document.getElementById('newPassword');
    const confirmPass = document.getElementById('confirmPassword');
    const checkbox = document.getElementById('showPasswordCheckbox');

    if (checkbox.checked) {
        newPass.type = 'text';
        confirmPass.type = 'text';
    } 
    else {
        newPass.type = 'password';
        confirmPass.type = 'password';
    }
}
</script>

</body>
</html>
