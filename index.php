<?php 
include "language.php";
$msg = '';
if (isset($_SESSION['signup_success'])) {
    $msg = '<div class="alert alert-success custom-alert" role="alert">'
         . $_SESSION['signup_success'] .
         '</div>';
    unset($_SESSION['signup_success']);}

if (isset($_SESSION['message'])) {
    $old = $_SESSION['login_old_data'] ?? [];
    unset($_SESSION['login_old_data']);
    echo '<div class="custom-alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);} 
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
    <link rel="stylesheet" href="./Css/all.min.css">
    <link rel="stylesheet" href="./Css/bootstrap.min.css">
    <link rel="stylesheet" href="./Css/style.css">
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
             <div class="collapse navbar-collapse" style="padding-left: 50%;" id="navbarSupportedContent">
                 <ul class="navbar-nav mb-lg-0">
                         <li class="nav-item">
                             <a class="nav-link" href="signup.php"> <?php echo $lang['signup']; ?></a>
                         </li>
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

  <?php echo $msg; ?>

    <header >

    <!-- Log In -->
    <div class="container border border-3 mt-4 mb-4">
        <h3 class="mt-3 text-center"> <?php echo $lang['login']; ?> </h3>

        <div class="row">
         <form class="row g-3" method="POST" action="server/server.php">
            <div class="col-md-12">
                <label for="username" class="form-label"><?php echo $lang['name']; ?></label>
                <input type="text" class="form-control" id="username" name="username" 
                value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                required>
              </div> 

            <div class="col-md-12">
              <label for="inputPassword4" class="form-label"><?php echo $lang['pass']; ?></label>
              <input type="password" class="form-control" id="inputPassword4" name="password" required oninput="validatePassword()">
              <small id="passwordHelp" style="color: red;"></small>
            </div>

            <div class="form-check my-2 mx-2">
             <input class="form-check-input" type="checkbox" value="" id="showPasswordCheckbox" onclick="togglePasswords()">
             <label class="form-check-label" for="showPasswordCheckbox">
             <?php echo $lang['show-pass']; ?>
             </label>
            </div>

            <div class="mb-3">
              <a href="forgot_password.php" class="text-decoration-none"><?php echo $lang['forgot-pass']; ?></a>
            </div>

            <div class="col-12 text-center"> 
                <button type="submit" name="button_login" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-3 mt-2"><?php echo $lang['submit']; ?></button>

                 <br>
                <div class="mb-3">
                <a href="signup.php" class="text-decoration-none"> <?php echo $lang['if-not']; ?></a>
                </div>

            </div>
          </form>
        </div>
    </div>


    </header>



    <script src="./Js/bootstrap.bundle.min.js"> </script>
    <script>
    setTimeout(function () {
        const alert = document.querySelector('.custom-alert');
        if (alert) {
            alert.classList.add('fade-out');
            setTimeout(() => {
                alert.remove();
            }, 1000);
        }
    }, 7000);
</script>

<script>
function togglePasswords() {
    const Password = document.getElementById('inputPassword4');
    const checkbox = document.getElementById('showPasswordCheckbox');

    if (checkbox.checked) {
        Password.type = 'text';
    } 
    else {
        Password.type = 'password';
    }
}
</script>

</body>
</html>