<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

// 1. create order
$conn->query("INSERT INTO orders (user_id, created_at) VALUES ($user_id, NOW())");
$order_id = $conn->lastInsertId();

// 2. get cart items
$cart = $conn->query("
    SELECT c.product_id, c.amount, p.price, p.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $user_id
");

while ($item = $cart->fetch(PDO::FETCH_ASSOC)) {

    $product_id = $item['product_id'];
    $qty = (int)$item['amount'];

    // 3. insert into order_items
    $conn->query("
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES ($order_id, $product_id, $qty, {$item['price']})
    ");



    // 4. reduce stock
    $conn->query("
    UPDATE products
    SET quantity = GREATEST(quantity - $qty, 0)
    WHERE id = $product_id
");
   
}

// 5. clear cart
$conn->query("DELETE FROM cart WHERE user_id = $user_id");




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/Task2/Day 6/includes/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Winky+Rough:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=account_circle,shopping_cart" />
    
</head>

<body>
    <h1>Order Complete</h1>
    <a href="homepage.php">Return to homepage</a>
</body>
