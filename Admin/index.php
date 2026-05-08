<?php
// Connection File to DB
include('../server/databaseconn.php');
include "../language.php";
$error = '';
$old = ['username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Santize input
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    // Changed to trim , more stable and secure
    $password = trim($_POST['password']);
    // Create statement
    // WHERE BINARY means the exact case
    $stmt = $conn->prepare("SELECT Name, Pwd, Admin_ID FROM admin WHERE BINARY Name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    $old['username'] = $username;

    if(mysqli_num_rows($result) > 0){
            while($assoc = mysqli_fetch_assoc($result)){
                $stored_hash = $assoc['Pwd'];
                if(password_verify($password, $stored_hash)){
                    $_SESSION["admin_logged_in"] = true;
                    $_SESSION["admin_id"] = $assoc['Admin_ID'];
                    header("location: dashboard.php");
                }
                else{
                    //To Display an admin-friendly notification
                    $error = $lang['incorrect-pass'];
                }
            }
    }
    else{
        //To Display an admin-friendly notification
            $error = $lang['no-admin'];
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

    <div style="max-width: 300px; margin: 80px auto;">
        <h2><?php echo $lang['admin-login']; ?></h2>
        <form method="POST" action="">
            <div class="mb-3 mt-4">
                <label for="username" class="form-label"><?php echo $lang['name']; ?></label>
                <input class="form-control" type="text" id="username" name="username" 
                value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                required />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label"><?php echo $lang['pass']; ?></label>
                <input class="form-control" type="password" id="password" name="password" required />
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php elseif (!empty($_SESSION["message"]) && !empty($_SESSION["message_type"])): ?>
                <div class="alert alert-<?php echo $_SESSION["message_type"]; ?>">
                    <?php echo $_SESSION["message"]; ?>
                </div>
            <?php endif; ?>
            <div class="form-check my-2 mx-2">
             <input class="form-check-input" type="checkbox" value="" id="showPasswordCheckbox" onclick="togglePasswords()">
             <label class="form-check-label" for="showPasswordCheckbox">
             <?php echo $lang['show-pass']; ?>
             </label>
            </div>
            <button class="btn btn-primary mt-4" type="submit"><?php echo $lang['login']; ?></button>
        </form>
        <br>
            <!--Add onclick direct to admin_reg.php -->
        <button class="btn btn-secondary" onclick="window.location.href='admin_reg.php'"><?php echo $lang['add-admin']; ?></button>
    </div>

<script src="./js/bootstrap.bundle.min.js"></script>

<script>
function togglePasswords() {
    const Password = document.getElementById('password');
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

<?php
if (!empty($_SESSION["message"])) {
    unset($_SESSION["message"]);
    unset($_SESSION["message_type"]);
}
?>
<?php $conn->close(); ?>
