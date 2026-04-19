<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <div>
                <h2>Product Catalog</h2>
                <p class="subtitle">Browse products and add them to your cart.</p>
            </div>
            <nav class="top-nav">
                <?php if (isset($_SESSION['user'])): ?>
                    <span class="user-info">👤 <?= htmlspecialchars($_SESSION['user']) ?></span>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="admin.php" class="btn btn-secondary">⚙ Admin Panel</a>
                    <?php endif; ?>
                    <a href="cart.php" class="btn">🛒 Cart</a>
                    <a href="logout.php" class="btn btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login</a>
                    <a href="register.php" class="btn btn-secondary">Register</a>
                    <a href="cart.php" class="btn">🛒 Cart</a>
                <?php endif; ?>
            </nav>
        </header>
        <div class="product-grid">
    <?php
    $res = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
    if (!$res || $res->num_rows === 0) {
        echo '<p class="empty-message">No products available.</p>';
    } else {
        while ($row = $res->fetch_assoc()) {
            echo '<article class="card product-card">';
            echo '<img class="product-image" src="' . htmlspecialchars($row['image_url'] ?: 'https://via.placeholder.com/400x300?text=No+Image') . '" alt="' . htmlspecialchars($row['name']) . '">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<p class="price">₹' . number_format($row['price'], 2) . '</p>';
            if (!empty($row['description'])) {
                echo '<p class="description">' . nl2br(htmlspecialchars($row['description'])) . '</p>';
            }
            echo '<form method="post" action="add_cart.php">';
            echo '<input type="hidden" name="id" value="' . intval($row['id']) . '">';
            echo '<button class="btn" type="submit">Add to Cart</button>';
            echo '</form>';
            echo '</article>';
        }
    }
    ?>
        </div>
    </div>
</body>
</html>