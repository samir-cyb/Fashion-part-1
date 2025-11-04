<?php 
session_start();
include 'config.php';

// Fetch products from database
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store - Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">FashionStore</h1>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="collection.php" class="nav-link active">Collection</a></li>
                <li><a href="admin-login.php" class="nav-link">Admin Login</a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <section class="collection-header">
            <h1>Our Collection</h1>
            <p>Discover our carefully curated selection of fashion items</p>
        </section>

        <section class="products-grid">
            <?php foreach($products as $product): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($product['title']); ?>">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                    <p class="category"><?php echo ucfirst($product['category']); ?></p>
                    <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                    <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2023 FashionStore. All rights reserved.</p>
    </footer>
</body>
</html>