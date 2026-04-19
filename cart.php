<?php
include 'db.php';
session_start();
if (isset($_GET['remove'])) {
    $removeId = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$removeId])) {
        $_SESSION['cart'][$removeId] -= 1;
        if ($_SESSION['cart'][$removeId] <= 0) {
            unset($_SESSION['cart'][$removeId]);
        }
    }
    header('Location: cart.php');
    exit;
}
$cart = $_SESSION['cart'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <div>
                <h2>Your Cart</h2>
                <p class="subtitle">Review your cart items before checkout.</p>
            </div>
            <nav class="top-nav">
                <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
                <a href="checkout.php" class="btn">Checkout</a>
            </nav>
        </header>
        <?php if (empty($cart)): ?>
            <div class="card"><p>Your cart is empty.</p></div>
        <?php else: ?>
            <table class="product-table">
                <tr>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            <?php
            $total = 0;
            foreach ($cart as $id => $qty):
                $stmt = $conn->prepare('SELECT name,price FROM products WHERE id=? LIMIT 1');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($row = $result->fetch_assoc()):
                    $subtotal = $row['price'] * $qty;
                    $total += $subtotal;
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>₹<?= number_format($row['price'], 2) ?></td>
                    <td><?= intval($qty) ?></td>
                    <td>₹<?= number_format($subtotal, 2) ?></td>
                    <td><a href="cart.php?remove=<?= intval($id) ?>">Remove</a></td>
                </tr>
            <?php endif;
                $stmt->close();
            endforeach;
            ?>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td colspan="2"><strong>₹<?= number_format($total, 2) ?></strong></td>
            </tr>
        </table>
    <?php endif; ?>
</body>
</html>