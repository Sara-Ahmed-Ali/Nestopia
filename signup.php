<?php 
include "language.php";

$old = $_SESSION['signup_old_data'] ?? [];
unset($_SESSION['signup_old_data']);

$msg = '';
if (isset($_SESSION['signup_error'])) {
    $msg = '<div class="alert alert-danger custom-alert" role="alert">'
         . $_SESSION['signup_error'] .
         '</div>';
    unset($_SESSION['signup_error']);}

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

  <?php echo $msg; ?>

    <header>  

    <!-- Sign Up -->
    <div class="container border border-3 my-5" style="margin-left: 9%; margin-top: 5%;">
        <h3 class="mt-3 text-center"> <?php echo $lang['signup']; ?> </h3>
        <div class="row">
         <form class="row g-3" method="POST" action="server/server.php">
            <div class="col-md-6">
                <label for="username" class="form-label"><?php echo $lang['name']; ?></label>
                <input type="text" class="form-control" id="username" name="username"
                value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                pattern="[A-Za-z0-9\s\-\_\@\#]{3,50}" 
                title="<?php echo $lang['validate-name']; ?>" required>
              </div> 
           <div class="col-md-6">
                <label for="age" class="form-label"><?php echo $lang['age']; ?></label>
                <input type="number" class="form-control" id="age" name="age"
                value="<?php echo htmlspecialchars($old['age'] ?? ''); ?>"
                min="16" max="90" required
                oninvalid="this.setCustomValidity('<?php echo $lang['validate-age']; ?>')" 
                oninput="this.setCustomValidity('')">
              </div>
            <div class="col-md-12">
              <label for="inputEmail4" class="form-label"><?php echo $lang['email']; ?></label>
              <input type="email" class="form-control" id="inputEmail4" name="email"
              value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" 
              required
              oninvalid="this.setCustomValidity('<?php echo $lang['validate-email']; ?>')" 
              oninput="this.setCustomValidity('')">
            </div>
            <div class="col-md-12">
              <label for="inputPassword4" class="form-label"><?php echo $lang['pass']; ?></label>
              <input type="password" class="form-control" id="inputPassword4" name="password"
              pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}" 
              title="Password must be at least 8 characters long and include an uppercase letter, a lowercase letter, and a number."
              required>
            </div>
            <div class="col-md-6">
              <label for="inputCity" class="form-label"><?php echo $lang['city']; ?></label>
              <input type="text" class="form-control" id="inputCity" name="city" 
              value="<?php echo htmlspecialchars($old['city'] ?? ''); ?>"
              required>
            </div>  
            <div class="col-md-4">
              <label for="inputState" class="form-label"><?php echo $lang['state']; ?></label>
              <select id="inputState" class="form-select" name="state" required>
              <option value="<?php echo $lang['egypt']; ?>" <?php if (($old['state'] ?? '') == $lang['egypt']) echo 'selected'; ?>><?php echo $lang['egypt']; ?></option>
              <option value="<?php echo $lang['saudi arabia']; ?>" <?php if (($old['state'] ?? '') == $lang['saudi arabia']) echo 'selected'; ?>><?php echo $lang['saudi arabia']; ?></option>
              <option value="<?php echo $lang['south korea']; ?>" <?php if (($old['state'] ?? '') == $lang['south korea']) echo 'selected'; ?>><?php echo $lang['south korea']; ?></option>
              <option value="<?php echo $lang['japan']; ?>" <?php if (($old['state'] ?? '') == $lang['japan']) echo 'selected'; ?>><?php echo $lang['japan']; ?></option>
              <option value="<?php echo $lang['united states']; ?>" <?php if (($old['state'] ?? '') == $lang['united states']) echo 'selected'; ?>><?php echo $lang['united states']; ?></option>
              </select>
            </div>
            <div class="col-md-2">
              <label for="inputZip" class="form-label"><?php echo $lang['zip']; ?></label>
              <input type="text" class="form-control" id="inputZip" name="zip" 
              value="<?php echo htmlspecialchars($old['zip'] ?? ''); ?>"
              required>
            </div>
            <div class="form-check mt-4 mb-2 mx-2">
             <input class="form-check-input" type="checkbox" value="" id="showPasswordCheckbox" onclick="togglePasswords()">
             <label class="form-check-label" for="showPasswordCheckbox">
             <?php echo $lang['show-pass']; ?>
             </label>
            </div>
            <div class="col-12 text-center">
                <button type="submit" name="button_submit" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-4 mt-3"><?php echo $lang['submit']; ?></button>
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
