<?php

session_start();
include 'includes/scripts/header.php';
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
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
<div class="account-container">
    <h1>Account Information</h1>

    <form class = "acc-form" method="POST" action="update_account_info.php">

        <div class="acc_pg-left">
            First Name: <input type="text" name="first_name" value="<?php echo  $user['first_name']; ?>" placeholder="First name">
            Surname:<input type="text" name="surname" value="<?php echo $user['surname']; ?>" placeholder="Surname">
            Phone Number:<input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Phone number">
            Email: <input type="email" name="email" value="<?php echo $user['email']; ?>" placeholder="Email">
         
            Address:<input type="text" name="address" value="<?php echo $user['address']; ?>" placeholder="Address">
            Postcode:<input type="text" name="postcode" value="<?php echo $user['postcode']; ?>" placeholder="Postcode">


            <a href="logout.php" class = "cta-button">Logout</a>

        </div>

        <div class="acc_pg-right">
            <label>
                Loyalty Member
                <input type="checkbox" name="loyalty" <?php if($user['loyalty']) echo 'checked'; ?>>
            </label>

            <p>Click here to sign up to become a member</p>

            <p class="info-text">
                If you wish to change any details, just click on the box and type.
            </p>

            

            <a href="my_order.php" class = "cta-button">View Previous Orders</a>
            <div class = "save-changes">
                <button type="submit" class="cta-button">Save Changes</button>
            </div>
        </div>


        
    </form>

    <br>
</div>


    
</body>


<?php
include 'includes/scripts/footer.php'
?>