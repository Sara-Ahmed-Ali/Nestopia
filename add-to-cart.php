<?php
include "server/databaseconn.php"; 
include "language.php";

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $result = $conn->query("SELECT * FROM products WHERE id = $id");
    $product = $result->fetch_assoc();

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        } 

        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                "id" => $product['id'],
                "name" => $product['name'],
                "price" => $product['price'],
                "quantity" => 1
            ];
        }
    }
}
