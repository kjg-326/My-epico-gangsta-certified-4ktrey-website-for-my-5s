<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


include 'db_connect.php';
include 'includes/scripts/header.php';

$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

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

    <div class = "admin-pg">
        <h1>Admin Dashboard</h1>

        <a href="add_product.php">+ Add New Product</a>

        <table class = "admin-tbl"  border = "2" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>
                <td><?= $product['product_name'] ?></td>
                <td><?= $product['price'] ?></td>
                <td><?= $product['quantity'] ?></td>
                <td>
                    <a href="edit_product.php?id=<?= $product['id'] ?>">Edit</a> |
                    <a href="delete_product.php?id=<?= $product['id'] ?>"
                    onclick="return confirm('Are you sure?')">Delete</a>
                </td>
        </tr>
        <?php endforeach; ?>

        </table>


        <a href="logout.php" class = "cta-button">Logout</a>

        <br>
        <br>
    </div>
    
</body>

<?php include 'includes/scripts/footer.php' ?>