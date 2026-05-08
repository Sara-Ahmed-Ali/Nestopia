<?php include "../server/databaseconn.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);  

    $query = "DELETE FROM products WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: products.php");  
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: products.php");
    exit();
}
?>
