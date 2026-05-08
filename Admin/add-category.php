<?php include "../server/databaseconn.php"; 
include "../language.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ADMIN</title>
  <link rel="shortcut icon" href="./img/admin.ico" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="./css/bootstrap.min.css" />
</head>
<body style="background-color: #fdf6f0; font-size:large;">

  <!-- Navbar -->
  <nav class="navbar navbar-light">
    <div class="container-fluid justify-content-center">
      <span class="navbar-brand mb-0 h1 fs-2 pt-4"><?php echo $lang['add-cat']; ?></span>
    </div>
  </nav>

  <!-- Form Section -->
  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg p-4">
          <form method="POST">
            <div class="mb-3">
              <label for="pname" class="form-label"><?php echo $lang['cat-name']; ?></label>
              <input type="text" class="form-control" id="name" name="pname" required />
            </div>

            <div class="mb-3">
              <label for="img" class="form-label"><?php echo $lang['img']; ?></label>
              <input type="text" class="form-control" id="image" name="img" required />
            </div> 

            <button type="submit" class="btn btn-success w-100">
              <i class="fas fa-plus me-2"></i> <?php echo $lang['add-cat']; ?>
            </button>

            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                  <div class="alert alert-success mt-3 d-flex justify-content-between align-items-center" role="alert" style="background-color:rgb(199, 230, 199); color:rgb(25, 26, 25)">
                  <?php echo $lang['addcat-success']; ?>
                  <a href="./categories.php" class="btn btn-link btn-sm" style="text-decoration: underline;"><?php echo $lang['go-back']; ?></a>
                  </div>
            <?php endif; ?>

          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['pname']);
    $image = mysqli_real_escape_string($conn, $_POST['img']);


    $query = "INSERT INTO categories (name, img) 
              VALUES ('$name', '$image')";

    if (mysqli_query($conn, $query)) {
        header("Location: add-category.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
