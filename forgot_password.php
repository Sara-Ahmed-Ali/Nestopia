<?php 
include "language.php"; ?>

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
    </div>

<div class="container">
  <?php if(isset($_SESSION['message'])) { echo "<div class='alert alert-info'>".$_SESSION['message']."</div>"; unset($_SESSION['message']); } ?>
  
  <form class="col-md-6 border border-3 my-5 py-5 px-5" style="margin-left: 25%;" method="POST" action="server/forget_pass/forgot_password_server.php">
    <div class="mb-3">
      <label class="form-label fs-3"><?php echo $lang['email-otp']; ?></label>
      <input type="email" name="email" class="form-control mb-4" required>
    </div>
    <button type="submit" class="btn btn-primary w-100"><?php echo $lang['send-otp']; ?></button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
