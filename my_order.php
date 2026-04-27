<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

// get all orders for this user
$orders = $conn->query("
    SELECT * 
    FROM orders 
    WHERE user_id = $user_id 
    ORDER BY created_at DESC
");

include 'includes/scripts/header.php';
?>
<h1 class = "my-orders">My Orders</h1>

<?php while ($order = $orders->fetch(PDO::FETCH_ASSOC)) { ?>

    <div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">
        
        <h3>Order #<?= $order['id'] ?></h3>
        <p>Date: <?= $order['created_at'] ?></p>

        <?php
        // get items in this order
        $order_id = $order['id'];

        $items = $conn->query("
            SELECT oi.quantity, oi.price, p.product_name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = $order_id
        ");

        while ($item = $items->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <p>
                <?= $item['product_name'] ?>  
                | Qty: <?= $item['quantity'] ?>  
                | £<?= $item['price'] ?>
            </p>
        <?php } ?>

    </div>



<?php }

include 'includes/scripts/footer.php'?>