<?php
include 'server/databaseconn.php'; 
include "language.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = $_POST['fullname'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $address = $_POST['address'];
    $total_amount = $_POST['total'] ?? 0;
    $paymentmethod = $_POST['paymentmethod'] ?? 'Cash';
    $payment_status = ($paymentmethod === "Credit Card") ? "Paid" : "Pending";

    $total_amount = preg_replace('/[^0-9.]/', '', $total_amount);
    $total_amount = (float)$total_amount;

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, phone, shipping_address, total_amount, payment_method, payment_status) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdss", $name, $email,$phone, $address, $total_amount, $paymentmethod, $payment_status);
    $stmt->execute();
    $order_id = $stmt->insert_id; 

    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product_name = $item['name'];
            $price        = $item['price'];
            $quantity     = $item['quantity'];
            $subtotal     = $price * $quantity;

            $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity, subtotal) 
                                         VALUES (?, ?, ?, ?, ?)");
            $stmt_item->bind_param("isddi", $order_id, $product_name, $price, $quantity, $subtotal);
            $stmt_item->execute();
        }
    }

    unset($_SESSION['cart']);
header("Location: cart.php?success=1");
exit();

}
?>
