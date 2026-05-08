<?php
include "../server/databaseconn.php";
include "../language.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = intval($_GET['id']);

$product_result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
if (mysqli_num_rows($product_result) == 0) {
    die("Product Not Found.");
}
 
$product = mysqli_fetch_assoc($product_result);

$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    

    $update_query = "UPDATE products SET name = '$name', description = '$description', price = $price, category_id = $category_id
                     WHERE id = $id";

    if (mysqli_query($conn, $update_query)) {
        header("Location: edit.php?id=$id&success=1");
        exit();
    } else {
        $error = "Error updating product: " . mysqli_error($conn);
    }
}

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ADMIN</title>
    <link rel="shortcut icon" href="./img/admin.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
 
<body style="background-color: #fdf6f0; font-size:large;">

<div class="container py-5" style="max-width: 700px;">
    <h1 class="mb-4" style="text-align: center; margin-top: 1px;"><?php echo $lang['edit-pro']; ?></h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo $lang['editpro-success']; ?>
        <a href="./products.php" class="btn btn-link btn-sm" style="text-decoration: underline;"><?php echo $lang['go-back']; ?></a>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label for="name" class="form-label"><?php echo $lang['pro-name']; ?></label>
            <input required type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" />
        </div>

        <div class="mb-3">
            <label for="description" class="form-label"><?php echo $lang['desc']; ?></label>
            <textarea required name="description" id="description" rows="4" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label"><?php echo $lang['price']; ?></label>
            <input required type="number" step="0.01" name="price" id="price" class="form-control" value="<?= htmlspecialchars($product['price']) ?>" />
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label"><?php echo $lang['cat']; ?></label>
            <select required name="category_id" id="category_id" class="form-select">
                <option value="">-- <?php echo $lang['select-cat']; ?> --</option>
                <?php while ($cat = mysqli_fetch_assoc($categories_result)) : ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100"><?php echo $lang['update-pro']; ?></button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
