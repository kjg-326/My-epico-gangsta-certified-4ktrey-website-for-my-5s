<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare("INSERT INTO products (product_name, product_desc, price, quantity)
    VALUES (?, ?, ?, ?)");

    $stmt->execute([
        $_POST['product_name'],
        $_POST['product_desc'],
        $_POST['price'],
        $_POST['quantity']
    ]);

    header("Location: admin_dashboard.php");
    exit();
}
?>

<form method="POST">
    <input name="product_name" placeholder="Product Name"><br>
    <textarea name="product_desc" placeholder="Description"></textarea><br>
    <input name="price" placeholder="Price"><br>
    <input name="quantity" placeholder="Stock"><br>
    <button type="submit">Add Product</button>
</form>