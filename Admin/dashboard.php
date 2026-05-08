<?php
include "../language.php";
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
        <nav class="navbar navbar-expand-lg me-0" style="width: 100%;">
             <div class="container-fluid">
                 <a class="navbar-brand" href=""><h2 class="logo pe-5 fs-1"> NESTOPIA </h2> </a>
                 <button class="btn btn-warning ms-auto me-2 mt-2" style="padding: 1px;">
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
                  </button>
            <!-- Logout -->     
                 <div class="d-flex">
                    <button class="btn btn-danger ms-auto mt-2" onclick="window.location.href='admin_logout.php'"><?php echo $lang['logout']; ?></button>
                 </div>
             </div>
         </nav>

    <div class="content-page">
        <div class="content-header">
        <div class="nav-h1">
            <h1><?php echo $lang['dashboard']; ?></h1>
        </div>
    <div class="container">
        <div class="row">
            <div class="d-flex">
                <div class="users" id="box"  onclick="location.href='./users.php';">
                    <i class="fas fa-users"></i>
                    <h1><?php echo $lang['users']; ?></h1>
                </div>
                <div class="experts" id="box" onclick="location.href='./products.php';">
                    <i class="fas fa-box"></i>
                    <h1> <?php echo $lang['admin-products']; ?></h1>
                </div>
            </div>
            <div class="d-flex">
                <div class="experts" id="box" onclick="location.href='./categories.php';">
                    <i class="fas fa-folder"></i>
                    <h1><?php echo $lang['categories']; ?></h1>
                </div>
                <div class="experts" id="box" onclick="location.href='./orders.php';">
                    <i class="fas fa-shopping-cart"></i>
                    <h1><?php echo $lang['orders']; ?></h1>
                </div>
            </div>
            <div class="d-flex justify-content-center" style="width: 100%;">
                <div class="experts" id="box" onclick="location.href='./messages.php';">
                    <i class="fas fa-envelope"></i>
                    <h1><?php echo $lang['messages']; ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
    <script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>