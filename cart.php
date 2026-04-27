<?php 
session_start();
include 'db_connect.php';
include 'includes/scripts/header.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, p.product_name, p.price, c.amount
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = $user_id";

$result = $conn->query($sql);
$total = 0;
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



    <div class = "cart">
        <h1>Your Cart</h1>

        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
            <div>
                <h3><?= $row['product_name'] ?></h3>
                <p>Price: £<?= $row['price'] ?></p>
                <p>Qty: <?= $row['amount'] ?></p>
            </div>

            <?php $total += $row['price'] * $row['amount']; ?>
        <?php endwhile; ?>

        <h2>Total: £<?= $total ?></h2>

        <a href="checkout.php">Buy Now</a>

    </div>
</body>

<?php include 'includes/scripts/footer.php' ?>
