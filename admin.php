<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit();
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Fashion Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">FashionStore Admin</h1>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">View Site</a></li>
                <li><a href="process-admin.php?action=logout" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="admin-container">
            <h1>Admin Dashboard</h1>
            
            <!-- Add New Product Form -->
            <div class="admin-section">
                <h2>Add New Product</h2>
                <form action="process-admin.php" method="POST" class="product-form">
                    <input type="hidden" name="action" value="add_product">
                    <div class="form-group">
                        <label for="category">Category:</label>
                        <select id="category" name="category" required>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input type="number" id="price" name="price" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="image_url">Image URL:</label>
                        <input type="url" id="image_url" name="image_url" required>
                    </div>
                    <button type="submit" class="btn-primary">Add Product</button>
                </form>
            </div>

            <!-- Products List -->
            <div class="admin-section">
                <h2>Manage Products</h2>
                <div class="products-list">
                    <?php foreach($products as $product): ?>
                    <div class="admin-product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['title']); ?>">
                        <div class="product-details">
                            <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p><strong>Category:</strong> <?php echo ucfirst($product['category']); ?></p>
                            <p><strong>Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                        </div>
                        <div class="product-actions">
                            <a href="process-admin.php?action=delete_product&id=<?php echo $product['id']; ?>" 
                               class="btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>