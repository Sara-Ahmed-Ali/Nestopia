<?php
include "../server/databaseconn.php";
include "../language.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Category ID.");
}

$id = intval($_GET['id']); 

$category_result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id");
if (mysqli_num_rows($category_result) == 0) {
    die("Category Not Found.");
}
 
$category = mysqli_fetch_assoc($category_result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $update_query = "UPDATE categories SET name = '$name' WHERE id = $id";

    if (mysqli_query($conn, $update_query)) {
        header("Location: edit-cat.php?id=$id&success=1");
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
    <h1 class="mb-4" style="text-align: center; margin-top: 1px;"><?php echo $lang['edit-cat']; ?></h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo $lang['editcat-success']; ?>
        <a href="./categories.php" class="btn btn-link btn-sm" style="text-decoration: underline;"><?php echo $lang['go-back']; ?></a>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label for="name" class="form-label"><?php echo $lang['cat-name']; ?></label>
            <input required type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" />
        </div>

        <button type="submit" class="btn btn-success w-100"><?php echo $lang['update-cat']; ?></button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
