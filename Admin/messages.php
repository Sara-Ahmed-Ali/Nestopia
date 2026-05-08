<?php include "../server/databaseconn.php";
include "../language.php";
$msg = '';
if (isset($_SESSION['message'])) {
    $msg = "<div class='alert alert-info'>".$_SESSION['message']."</div>";
    unset($_SESSION['message']);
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

    <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    .navbar {
      margin-bottom: 0;
    }

    .navbar-brand {
      margin: 0 auto;
      font-weight: bold;
      font-size: 28px;
    }

    .container {
      margin-top: 3px;
      margin-right: 2px;
    }

    .btn-edit {
      background-color: #28a745;
      color: white;
    }

    .btn-edit:hover {
      background-color: #218838;
    }

    .btn-delete {
      background-color: #dc3545;
      color: white;
    }

    .btn-delete:hover {
      background-color: #c82333;
    }

    .btn-add {
      margin-bottom: 20px;
    }

    table img {
      max-width: 80px;
      height: auto;
    }

  </style>
</head>

<body style="background-color: #fdf6f0;">
<!-- navbar -->
    <div class="nav">
        <nav class="navbar navbar-expand-lg me-0" style="background-color: rgb(243, 219, 190); width: 100%;">
             <div class="container-fluid justify-content-center">
                 <h2 class="logo mt-1 pe-4 fs-1"> <?php echo $lang['msg']; ?> </h2> 
                 <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
             </div>
             <div class="collapse navbar-collapse" style="padding-right:7%;" id="navbarSupportedContent">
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
         </nav>
         <a href="dashboard.php" style="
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

 <?php echo $msg; ?>

<!-- Messages Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-success">
    <tr>
        <th> ID </th>
        <th> <?php echo $lang['pname']; ?> </th> 
        <th> <?php echo $lang['email']; ?> </th>      
        <th> <?php echo $lang['msg2']; ?> </th>
        <th> <?php echo $lang['user-id']; ?> </th>
        <th> <?php echo $lang['respond']; ?> </th>
    </tr>
    </thead>
    <tbody>

<?php 
    $result = mysqli_query($conn, "SELECT * FROM messages");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td> {$row['id']} </td>
                <td> {$row['name']} </td>
                <td> {$row['email']} </td>
                <td> {$row['message']} </td>
                <td> {$row['user_id']} </td>
                <td>";
                  if ($row['replied'] == 1) {
                    echo "<span class='btn btn-success disabled'>{$lang['done']}</span>";
                  } 
                  else {
                    echo "<a href='respond_message.php?id={$row['id']}' class='btn btn-primary'>{$lang['respond']}</a>";
                  }
                    echo 
                "</td>
              </tr>";
     }
?>

</tbody>
</table>
  </div>
<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>
