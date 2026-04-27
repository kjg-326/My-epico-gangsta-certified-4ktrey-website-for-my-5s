<?php include 'includes/scripts/header.php' ?>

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
<main>  <!--A nav bar at the top which allows users to click on on the options and be taken to that part of the page. each one given their own id.-->
        <nav class = "bar">
            <a href="#who">Who We Are</a>
            <a href="#what">What We Do</a>
            <a href="#why">Why Local Produce is Better</a>
            <a href="#legal">Legal Information</a>
            <a href="#involved">Get Involved</a>
        </nav>

        <section class="about-page">
            <!--Every part fo -->
            <div id="who">
                <img class = "abt-img" src="includes/img/who.png" alt="">
                <div class = "text">
                    <h1>Who We Are</h1>
                    <p>Greenfield Local Hub is a community-driven food supplier dedicated to bringing fresh, organic, and locally sourced produce directly to businesses and households. By partnering closely with regional farmers and independent producers, they ensure that every product is sustainably grown, ethically sourced, and of the highest quality. Their mission is to support local agriculture while reducing food miles, delivering nutritious and environmentally responsible food that customers can trust. With a focus on transparency, freshness, and community, Greenfield Local Hub connects people with the very best their local area has to offer.</p>
                </div>
            </div>
            <div id="what">
                <div class = "text">
                    <h1>What We Do</h1>
                    <p>Greenfield Local Hub specialises in sourcing, curating, and distributing high-quality organic food from trusted local farmers and producers. They carefully select fresh seasonal produce and artisanal goods, ensuring everything meets their standards for sustainability and quality. From supplying businesses with reliable, farm-fresh ingredients to delivering directly to customers, they streamline the journey from field to table. By handling logistics, quality control, and supplier relationships, Greenfield Local Hub makes it easy to access fresh, local food without compromise.</p>
                </div>
                <img class = "abt-img" src="includes/img/what.png" alt="">
            </div>
            <div id="why">
                <img class = "abt-img" src="includes/img/why.png" alt="">
                <div class = "text">
                    <h1>Why Local Produce is Better</h1>
                    <p>Choosing local produce means choosing freshness, quality, and sustainability. Because food travels shorter distances, it reaches customers at its peak in both flavour and nutritional value, without the need for excessive preservatives or long storage times. Supporting local farmers also strengthens the community, helping small producers thrive while promoting more ethical and environmentally friendly farming practices. By reducing food miles and prioritising seasonal ingredients, local produce not only tastes better but also plays a key role in protecting the environment for future generations.</p>
                </div>
            </div>
            
            <div id="legal">
                <div class = "text">
                    <h1>Legal Information</h1>
                    <p>Greenfield Local Hub is committed to operating in full compliance with all relevant food safety and regulatory standards. This includes adhering to strict hygiene practices, proper storage and handling procedures, and full traceability of all products from farm to customer. By working only with trusted suppliers who meet recognised quality and safety certifications, they ensure that all produce is grown, harvested, and distributed in line with current food regulations. Regular checks and quality control measures are in place to maintain high standards, giving customers confidence that every product is safe, responsibly sourced, and fully compliant with applicable laws.</p>
                </div>
                <img class = "abt-img" src="includes/img/legal.png" alt="">
            </div>
            
            <div id="involved">
                <img class = "abt-img" src="includes/img/involved.png" alt="">
                <div class = "text">
                    <h1>Get Involved</h1>
                    <p>Customers and businesses can play an important role in supporting a more sustainable and responsible food system by choosing to work with Greenfield Local Hub. By purchasing locally sourced, organic produce, they directly support independent farmers and reduce the environmental impact of long-distance food transportation. Companies can partner with Greenfield Local Hub to source ethical, high-quality ingredients, while individuals can make conscious buying decisions that prioritise freshness and sustainability. Every purchase helps strengthen local communities, encourages environmentally friendly farming practices, and contributes to a healthier, more transparent food network for everyone.</p>
                    </div>
            </div>

        </section>
</body>

<?php include 'includes/scripts/footer.php' ?>