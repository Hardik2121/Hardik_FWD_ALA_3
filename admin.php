<?php
include 'db.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
$message = '';
$editProduct = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $imagePath = '';
    $uploadedImage = $_FILES['image_file'] ?? null;

    if ($action === 'add' || $action === 'update') {
        if ($name === '' || $price === '' || !is_numeric($price) || $price < 0) {
            $message = 'Please enter a valid product name and price.';
        } elseif ($imageUrl !== '' && !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            $message = 'Please enter a valid image URL.';
        } else {
            if ($uploadedImage && $uploadedImage['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                $imageInfo = getimagesize($uploadedImage['tmp_name']);
                if (!$imageInfo || !in_array($imageInfo['mime'], $allowedTypes, true)) {
                    $message = 'Uploaded image must be a JPG, PNG, or GIF file.';
                } else {
                    if (!is_dir(__DIR__ . '/uploads')) {
                        mkdir(__DIR__ . '/uploads', 0755, true);
                    }
                    $extension = pathinfo($uploadedImage['name'], PATHINFO_EXTENSION);
                    $filename = uniqid('prod_', true) . '.' . $extension;
                    $destination = __DIR__ . '/uploads/' . $filename;
                    if (move_uploaded_file($uploadedImage['tmp_name'], $destination)) {
                        $imagePath = 'uploads/' . $filename;
                    } else {
                        $message = 'Unable to save uploaded image. Please try again.';
                    }
                }
            }

            if ($message === '') {
                if ($imagePath === '') {
                    $imagePath = $imageUrl;
                }

                if ($action === 'update') {
                    $id = intval($_POST['id']);
                    if ($imagePath === '') {
                        $currentStmt = $conn->prepare('SELECT image_url FROM products WHERE id=? LIMIT 1');
                        $currentStmt->bind_param('i', $id);
                        $currentStmt->execute();
                        $currentResult = $currentStmt->get_result();
                        $currentRow = $currentResult->fetch_assoc();
                        $currentStmt->close();
                        $imagePath = $currentRow['image_url'] ?? '';
                    }

                    $stmt = $conn->prepare('UPDATE products SET name=?, price=?, description=?, image_url=? WHERE id=?');
                    $stmt->bind_param('sdssi', $name, $price, $description, $imagePath, $id);
                    $stmt->execute();
                    $message = 'Product updated successfully.';
                    $stmt->close();
                } else {
                    $countRes = $conn->query('SELECT COUNT(*) AS total FROM products');
                    $countRow = $countRes->fetch_assoc();
                    if (intval($countRow['total']) >= 50) {
                        $message = 'Maximum of 50 products allowed. Delete an existing product before adding a new one.';
                    } else {
                        $stmt = $conn->prepare('INSERT INTO products(name,price,description,image_url) VALUES(?,?,?,?)');
                        $stmt->bind_param('sdss', $name, $price, $description, $imagePath);
                        $stmt->execute();
                        $message = 'Product added successfully.';
                        $stmt->close();
                    }
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare('DELETE FROM products WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $message = 'Product deleted successfully.';
        $stmt->close();
    }
}

if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare('SELECT * FROM products WHERE id=? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editProduct = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Product Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <div>
                <h2>Admin Product Management</h2>
                <p class="subtitle">Create, edit, and delete products from the catalog.</p>
            </div>
            <nav class="top-nav">
                <span class="user-info">👤 Admin: <?= htmlspecialchars($_SESSION['user']) ?></span>
                <a href="index.php" class="btn btn-secondary">Shop</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </nav>
        </header>

        <?php
        $countRes = $conn->query('SELECT COUNT(*) AS total FROM products');
        $countRow = $countRes->fetch_assoc();
        $currentCount = intval($countRow['total']);
        $maxCount = 50;
        ?>
        <div class="product-count-bar">
            <span class="count-label">Products: <strong><?= $currentCount ?>/<?= $maxCount ?></strong></span>
            <div class="count-progress">
                <div class="count-fill" style="width: <?= ($currentCount / $maxCount) * 100 ?>%"></div>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <section class="card form-card">
            <div class="form-header">
                <h3><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h3>
                <?php if ($editProduct): ?>
                    <span class="edit-badge">Editing Product ID: <?= intval($editProduct['id']) ?></span>
                <?php endif; ?>
            </div>
            <form method="post" class="product-form" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?= $editProduct ? 'update' : 'add' ?>">
                <input type="hidden" name="id" value="<?= $editProduct ? intval($editProduct['id']) : '' ?>">
                <div class="form-group">
                    <label>Product Name *
                        <input type="text" name="name" value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>" placeholder="e.g., Wireless Headphones" required>
                    </label>
                </div>
                <div class="form-group">
                    <label>Price (₹) *
                        <input type="number" step="0.01" min="0" name="price" value="<?= htmlspecialchars($editProduct['price'] ?? '') ?>" placeholder="1200" required>
                    </label>
                </div>
                <div class="form-group">
                    <label>Upload Product Image
                        <input type="file" name="image_file" accept="image/*">
                    </label>
                    <p class="field-note">✓ Accepts JPG, PNG, GIF (File will be saved to uploads/ folder)</p>
                </div>
                <div class="form-group">
                    <label>Or Use Image URL
                        <input type="url" name="image_url" value="<?= htmlspecialchars($editProduct['image_url'] ?? '') ?>" placeholder="https://example.com/product.jpg">
                    </label>
                    <p class="field-note">✓ Leave blank if uploading a file</p>
                </div>
                <?php if ($editProduct && !empty($editProduct['image_url'])): ?>
                    <div class="form-group">
                        <label>Current Image Preview</label>
                        <img src="<?= htmlspecialchars($editProduct['image_url']) ?>" class="image-preview" alt="Current product image">
                    </div>
                <?php endif; ?>
                <div class="form-group">
                    <label>Product Description
                        <textarea name="description" placeholder="Describe the product..."><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                    </label>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit"><?= $editProduct ? '✎ Update Product' : '✚ Add Product' ?></button>
                    <?php if ($editProduct): ?>
                        <a href="admin.php" class="btn btn-secondary">✕ Cancel Edit</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="card">
            <h3>Existing Products</h3>
            <table class="product-table">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                <?php
                $res = $conn->query('SELECT * FROM products ORDER BY id DESC');
                while ($row = $res->fetch_assoc()):
                ?>
                <tr>
                    <td><?= intval($row['id']) ?></td>
                    <td><img src="<?= htmlspecialchars($row['image_url'] ?: 'https://via.placeholder.com/150?text=No+Image') ?>" class="table-image" alt="Product image"></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>₹<?= number_format($row['price'], 2) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <a href="admin.php?edit=<?= intval($row['id']) ?>" class="btn btn-secondary">Edit</a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= intval($row['id']) ?>">
                            <button type="submit" class="btn btn-secondary">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </section>
    </div>
</body>
</html>