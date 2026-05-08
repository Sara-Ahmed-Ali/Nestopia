<?php include "../server/databaseconn.php";
include "../language.php";

$result = $conn->query("SELECT id, name FROM categories"); ?>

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
      <span class="navbar-brand mb-0 h1 fs-2 pt-4"> <?php echo $lang['add-product']; ?></span>
    </div>
  </nav> 

  <!-- Form Section -->
  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg p-4">
          <form method="POST">
            <div class="mb-3">
              <label for="pname" class="form-label"><?php echo $lang['pro-name']; ?></label>
              <input type="text" class="form-control" id="name" name="pname" required />
            </div>

            <div class="mb-3">
              <label for="description" class="form-label"><?php echo $lang['desc']; ?></label>
              <textarea class="form-control" style=" resize:none; overflow:auto;" id="description" name="description" rows="3" required></textarea>
            </div>

            <div class="mb-3">
              <label for="price" class="form-label"><?php echo $lang['price']; ?></label>
              <input type="number" class="form-control" id="price" name="price" step="0.01" required />
            </div>

            <div class="mb-3">
              <label for="image" class="form-label"><?php echo $lang['pro-img']; ?></label>
              <input type="text" class="form-control" id="image" name="image" required />
            </div> 

            <div class="mb-3">
            <label for="cat_id" class="form-label"><?php echo $lang['pro-cat']; ?></label>
            <select name="cat_id" class="form-control" required>
                <option value="" disabled selected><?php echo $lang['select-cat']; ?></option>
                <?php while($row = $result->fetch_assoc()){?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']);?></option>
                <?php } ?>
            </select>
        </div>

            <button type="submit" class="btn btn-success w-100">
              <i class="fas fa-plus me-2"></i> <?php echo $lang['add-pro']; ?>
            </button>

            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                  <div class="alert alert-success mt-3 d-flex justify-content-between align-items-center" role="alert" style="background-color:rgb(199, 230, 199); color:rgb(25, 26, 25)">
                  <?php echo $lang['addpro-success']; ?>
                  <a href="./products.php" class="btn btn-link btn-sm" style="text-decoration: underline;"><?php echo $lang['go-back']; ?></a>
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
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $cat_id = mysqli_real_escape_string($conn, $_POST['cat_id']);

    $query = "INSERT INTO products (name, description, price, image, category_id) 
              VALUES ('$name', '$description', '$price', '$image', '$cat_id')";

    if (mysqli_query($conn, $query)) {
        header("Location: add.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
