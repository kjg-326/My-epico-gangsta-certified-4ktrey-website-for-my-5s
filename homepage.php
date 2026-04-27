<?php 
include_once 'db_connect.php';
include 'includes/scripts/header.php' ?>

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

    <section class="hero">
        <h1>Welcome to Greenfield Local Hub</h1>
        <a href="shop.php" class="cta-button">Shop Now</a>
    </section>
    <br>
    <section class="about">
        <h2>About Us</h2>
        <p>We are dedicated to producing high-quality, organic food products. Our mission is to provide fresh and sustainable food options for our community. We want our customers not only satisfied but proud to say they source their food from GLH.</p>
        <a href="about.php" class = "cta-button">Learn more</a>
    </section>

    <section class="products">
        <h2>Our Products</h2>
        <div class="product-list">
            <div class="product-item">
                <h3>Organic Apples</h3>
                <p>Freshly picked organic apples.</p>
                <span>£2.99/lb</span>
            </div>
            <div class="product-item">
                <h3>Free-Range Eggs</h3>
                <p>Farm-fresh eggs from free-range chickens.</p>
                <span>£3.49/dozen</span>
            </div>
            <div class="product-item">
                <h3>Artisan Bread</h3>
                <p>Handcrafted bread made with organic ingredients.</p>
                <span>£4.99/loaf</span>
            </div>
        </div>
        <a href="shop.php" class = "cta-button">View More</a>
    </section>

    <section class = "review">
        <h2>Customer Reviews</h2>
        <div class="reviews">

            <div class="review-card">
                <div class="stars">★★★★★</div>
                <div class="review-text">
                    "The quality of produce is unmatched. Everything is fresh, organic, and you can really taste the difference."
                </div>
                <div class="customer">Sarah Williams</div>
                <div class="role">Restaurant Owner</div>
            </div>

            <div class="review-card">
                <div class="stars">★★★★★</div>
                <div class="review-text">
                    "We’ve been sourcing from Greenfield Local Hub for months now — reliable delivery and fantastic local products."
                </div>
                <div class="customer">James Carter</div>
                <div class="role">Café Manager</div>
            </div>
            
        </div>
        <a href="reviews.php" class = cta-button>See Reviews</a>
    </section>
</body>



<?php include 'includes/scripts/footer.php' ?>
