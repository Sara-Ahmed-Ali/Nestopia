<?php
include "language.php";

if (isset($_SESSION['show_modal']) && $_SESSION['show_modal'] === true) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            let myModal = new bootstrap.Modal(document.getElementById('myModal'));
            myModal.show();

            document.getElementById('myModal').addEventListener('hidden.bs.modal', function () {
                window.location.href = 'home.php';
            });
        });
    </script>";
    unset($_SESSION['show_modal']);
}

$msg = '';
if (isset($_SESSION['message_error'])) {
    $msg = '<div class="alert alert-danger custom-alert" role="alert">'
         . $_SESSION['message_error'] .
         '</div>';
    unset($_SESSION['message_error']);}

include "./server/databaseconn.php"; 
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); 
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT username, email FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$username = $user['username'];
$email = $user['email'];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Nestopia</title>
    <link rel="shortcut icon" href="./imgs/sofa.favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    <link rel="stylesheet" href="./Css/all.min.css">
    <link rel="stylesheet" href="./Css/all.min.css">
    <link rel="stylesheet" href="./Css/bootstrap.min.css">
    <link rel="stylesheet" href="./Css/style.css">
</head>
<body>
    <header>

        <!-- navbar -->
       <div class="nav">
        <nav class="navbar navbar-expand-lg me-0" style="background-color: rgb(250, 188, 113); width: 100%;">
             <div class="container-fluid">
                 <a class="navbar-brand" href="./home.php"><h2 class="logo mt-1 pe-5 fs-2" style="margin-left: 9px;"> NESTOPIA </h2> </a>
                 <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
             <div class="collapse navbar-collapse" style="margin-left: 160px;" id="navbarSupportedContent">
                 <ul class="navbar-nav mb-lg-0">
                     <li class="nav-item">
                     <a class="nav-link active" aria-current="page" href="./home.php"> <?php echo $lang['home']; ?></a>
                      </li>
                     <li class="nav-item">
                      <a class="nav-link" href="home.php#about"> <?php echo $lang['about']; ?></a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="./products.php"> <?php echo $lang['products']; ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./contact us.php"> <?php echo $lang['contact']; ?></a>
                            </li>
                         <li class="nav-item">
                            <a class="nav-link" href="server/server.php"><?php echo $lang['logout']; ?></a>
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

  <?php echo $msg; ?>
  
    <!-- Contact Us Form -->

    <div class="container">
        <div class="row">
            <form id="contact" class="row g-3 py-3" method="POST" action="server/messages.php">
                <div class="col-md-12">
                    <label for="username" class="form-label"><?php echo $lang['name']; ?></label>
                    <input type="text" class="form-control" id="username" name="username" 
                    pattern="[A-Za-z0-9\s\-\_\@\#]{3,50}"  
                    title="<?php echo $lang['validate-name']; ?>"
                    required value="<?php echo htmlspecialchars($username); ?>" >
                </div>
                <div class="col-md-12">
                    <label for="email" class="form-label pt-3"><?php echo $lang['email']; ?></label>
                    <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>"
                    oninvalid="this.setCustomValidity('<?php echo $lang['validate-email']; ?>')" 
                    oninput="this.setCustomValidity('')" >
                </div>
                <div class="col-md-12">
                    <label for="message" class="form-label pt-3"><?php echo $lang['comment']; ?></label>
                    <textarea class="form-control" name="message" id="comment" style="resize: none;" rows="3" required></textarea>
                </div>

                <div class="col-12 text-center">
                    <button type="submit" name="button_submit" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-3 mt-4"><?php echo $lang['submit']; ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><?php echo $lang['success-sub']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><?php echo $lang['message-success']; ?></p>
                </div>
            </div>
        </div>
    </div>

    </header>

    <!-- Footer -->
<footer id="footer" class="bg-dark text-white pt-5 pb-1">
    <div class="container text-center text-center">
      <div class="row">
        <div class="col-md-4 col-lg-4 mx-auto mb-1 pb-3">
          <a href="./contact us.php" class="text-decoration-none fw-bold text-uppercase text-white fs-4 my-2"> <?php echo $lang['contact_footer']; ?> </a>       
          <p><i class="fas fa-home me-2 pt-4"></i> <?php echo $lang['address-footer']; ?></p>
          <p><i class="fas fa-envelope me-2"></i> Nestopia@gmail.com</p>
          <p><i class="fas fa-phone me-2"></i> +123 456 7890</p> 
        </div> 
        
        <div class="d-flex justify-content-between my-1">
          <p>&copy; <?php echo $lang['inc-company']; ?></p>
          <ul class="custom-icon list-unstyled d-flex">
            <a href="https://www.facebook.com/?locale=ar_AR" target="_blank" class="text-white mx-2"><i class="fab fa-facebook-f fa-2x"></i></a>
              <a href="https://x.com/?lang=ar" target="_blank" class="text-white mx-2"><i class="fab fa-twitter fa-2x"></i></a>
              <a href="https://www.instagram.com/" target="_blank" class="text-white mx-2"><i class="fab fa-instagram fa-2x"></i></a>
          </ul>
        </div>
      </div>
    </div>
    </footer>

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
</body>
</html>
