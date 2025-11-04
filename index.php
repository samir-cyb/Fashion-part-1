<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">FashionStore</h1>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="collection.php" class="nav-link">Collection</a></li>
                <li><a href="admin-login.php" class="nav-link">Admin Login</a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <section class="hero">
            <div class="hero-content">
                <h1>Welcome to FashionStore</h1>
                <p>Discover the latest trends in fashion for men and women. 
                   Our collection features high-quality clothing that combines 
                   style with comfort. From casual wear to elegant outfits, 
                   we have something for every occasion.</p>
                <a href="collection.php" class="cta-button">Explore Collection</a>
            </div>
        </section>

        <section class="features">
            <div class="feature-grid">
                <div class="feature-card">
                    <h3>Quality Materials</h3>
                    <p>All our products are made from premium materials for lasting comfort.</p>
                </div>
                <div class="feature-card">
                    <h3>Affordable Prices</h3>
                    <p>Get high-quality fashion at prices that won't break the bank.</p>
                </div>
                <div class="feature-card">
                    <h3>Latest Trends</h3>
                    <p>Stay ahead of fashion with our constantly updated collection.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2023 FashionStore. All rights reserved.</p>
    </footer>
</body>
</html>