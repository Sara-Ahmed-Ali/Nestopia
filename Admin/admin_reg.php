<?php
// Connection File to DB
include('../server/databaseconn.php');
include "../language.php";
$error = '';
$old = ['username' => '', 'email' => ''];

// Check request method
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Input sanitization
    $user_name = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_SPECIAL_CHARS);
        // Changed filter_input to trim for stability and preventing errors
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    $old['username'] = $user_name;
    $old['email'] = $email;

    //Check password match
    if($password !== $confirm_password){
        $error = $lang['not-match'];
    }
    else {
        // Create hash
        $hash = password_hash($password, PASSWORD_DEFAULT);
        // Create statement
        $stmt = $conn->prepare("INSERT INTO admin (Name, Email, Pwd) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $user_name, $email, $hash);
        try {
            $stmt->execute();
            //To Display an admin-friendly notification
            $_SESSION["message"] = $lang['adminregist-success'];
            $_SESSION["message_type"] = "success";
            header("Location: index.php");
            exit();
        } catch (mysqli_sql_exception) {
            //To Display a user-friendly notification
            $error = $lang['name-taken'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin</title>
    <link rel="shortcut icon" href="./img/admin.ico" type="image/x-icon">
    <link rel="stylesheet" href="./css/bootstrap.min.css" />
</head>
<body>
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
    </div>
 
    <div style="max-width: 300px; margin: 20px auto;">
        <h2 class="mb-4"><?php echo $lang['admin-reg']; ?></h2>

        <form method="POST" action="admin_reg.php">
            <div class="mb-3">
                <label for="username" class="form-label"><?php echo $lang['name']; ?></label>
                <input class="form-control" type="text" id="username" name="username"
                value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                pattern="[A-Za-z0-9\s\-\_\@\#]{3,50}" 
                title="<?php echo $lang['validate-name']; ?>" required />
            </div>
            <div class="mb-3">
                <label for="email" class="form-label"><?php echo $lang['email']; ?></label>
                <input class="form-control" type="email" id="email" name="email" required
                value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                oninvalid="this.setCustomValidity('<?php echo $lang['validate-email']; ?>')" 
                oninput="this.setCustomValidity('')" />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label"><?php echo $lang['pass']; ?></label>
                <input class="form-control" type="password" id="password" name="password"
                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}" 
                title="Password must be at least 8 characters long and include an uppercase letter, a lowercase letter, and a number."
                required />
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label"><?php echo $lang['confirm-pass']; ?></label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password" required />
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <div class="form-check mb-4 mt-4">
       <input class="form-check-input" type="checkbox" value="" id="showPasswordCheckbox" onclick="togglePasswords()">
       <label class="form-check-label" for="showPasswordCheckbox">
        <?php echo $lang['show-pass']; ?>
       </label>
    </div>
            <button class="btn btn-primary" type="submit"><?php echo $lang['register']; ?></button>
        </form>
        <br>
        <button class="btn btn-secondary" onclick="window.location.href='index.php'"><?php echo $lang['already-reg']; ?></button>
    </div>

<script src="./js/bootstrap.bundle.min.js"></script>

<script>
function togglePasswords() {
    const newPass = document.getElementById('password');
    const confirmPass = document.getElementById('confirm_password');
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
<?php $conn->close(); ?>
