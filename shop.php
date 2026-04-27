<?php 
include 'includes/scripts/header.php';
include 'db_connect.php';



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
    <section class="products">
        <h2>Our Products</h2>
        <?php
        $stmt = $conn->prepare("SELECT * FROM products");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>


        <div class="product-list">
                
                <?php foreach ($products as $product): ?>
                    <div class = "product-item">
                    <h3>
                    <?php echo htmlspecialchars($product['product_name']); ?>
                </h3>

                <p><?php echo $product['product_desc']; ?></p>
                <p>Price: £<?php echo number_format($product['price'], 2); ?></p>

                <p>Stock: <?php echo $product['quantity']; ?></p>
                
                    <a href="add_to_cart.php?id=<?= $product['id'] ?>" class = "add-to-cart">Add to Cart</a>
                </div>
                <?php endforeach; ?>
            
          
        </div>
        </section>
</body>

<?php include 'includes/scripts/footer.php' ?>