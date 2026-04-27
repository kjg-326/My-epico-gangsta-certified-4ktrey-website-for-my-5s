<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// check if item already exists
$sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id, $product_id]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
    // update quantity
    $sql = "UPDATE cart 
            SET amount = amount + 1 
            WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $product_id]);

} else {
    // insert new item
    $sql = "INSERT INTO cart (user_id, product_id, amount)
            VALUES (?, ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $product_id]);
}


header("Location: shop.php");
exit;
?>