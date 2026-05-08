<?php include "../server/databaseconn.php"; 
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
                 <h2 class="logo mt-1 pe-4 fs-1"> <?php echo $lang['all-products']; ?> </h2> 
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
         margin-top: 15px;
            top: 20px;
            left: 20px;
            font-size: 20px;
            text-decoration: none;
            color: #333;
            background: #f0f0f0;
            padding: 5px 9px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
            &#8592; <?php echo $lang['go-back']; ?>
         </a>
    </div>

<!-- Add Product Button -->
         <div class="container">
           <div class="d-flex justify-content-end" style="margin-top: 5px;">
           <a href="add.php" class="btn btn-primary btn-add">
            <?php echo $lang['add-product']; ?>
           </a> </div>
        </div>

<!-- Products Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-success">
    <tr>
        <th> ID </th>
        <th> <?php echo $lang['pname']; ?> </th>
        <th><?php echo $lang['desc']; ?> </th>
        <th> <?php echo $lang['price']; ?> </th>
        <th> <?php echo $lang['img']; ?> </th>       
        <th> <?php echo $lang['action']; ?> </th>
    </tr>
    </thead>
    <tbody>

<?php 
    $result = mysqli_query($conn, "SELECT * FROM products");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td> {$row['id']} </td>
                <td> {$row['name']} </td>
                <td> {$row['description']} </td>
                <td> {$row['price']} </td>
                <td> <img src='../imgs/{$row['image']}' alt='Product Image'> </td>
                <td> 
                  <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-edit me-1'> {$lang['edit']} </a> 
                  <button type='button' class='btn btn-sm btn-danger' data-bs-toggle='modal' data-bs-target='#deleteModal{$row['id']}'>
                {$lang['delete']}
            </button> 

            <!-- Modal -->
            <div class='modal fade' id='deleteModal{$row['id']}' tabindex='-1' aria-labelledby='deleteModalLabel{$row['id']}' aria-hidden='true'>
                <div class='modal-dialog modal-dialog-centered'>
                    <div class='modal-content'>
                        <div class='modal-header'>
                            <h5 class='modal-title' id='deleteModalLabel{$row['id']}'>{$lang['confirm-title']}</h5>
                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                        </div>
                        <div class='modal-body'>
                            {$lang['delete-notiproduct']}
                        </div>
                        <div class='modal-footer'>
                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>{$lang['cancel']}</button>
                            <a href='delete.php?id={$row['id']}' class='btn btn-danger'>{$lang['delete']}</a>
                        </div>
                    </div>
                </div>
            </div>
                </td>
        </tr>";
    }
?>
</tbody>
</table>
  </div>
<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>
