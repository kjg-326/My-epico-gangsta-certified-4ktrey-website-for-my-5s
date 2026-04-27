<?php
include 'db_connect.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare("UPDATE products
        SET product_name=?, product_desc=?, price=?, quantity=?
        WHERE id=?");

    $stmt->execute([
        $_POST['product_name'],
        $_POST['product_desc'],
        $_POST['price'],
        $_POST['quantity'],
        $id
    ]);

    header("Location: admin_dashboard.php");
    exit();
}
?>

<form method="POST">
    <input name="product_name" value="<?= $product['product_name'] ?>"><br>
    <textarea name="product_desc"><?= $product['product_desc'] ?></textarea><br>
    <input name="price" value="<?= $product['price'] ?>"><br>
    <input name="quantity" value="<?= $product['quantity'] ?>"><br>
    <button type="submit">Update Product</button>
</form>