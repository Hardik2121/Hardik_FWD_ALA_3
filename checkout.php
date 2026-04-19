<?php
include 'db.php';
session_start();
$cart = $_SESSION['cart'] ?? [];
$message = '';
$total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($cart)) {
        $_SESSION['cart'] = [];
        $cart = [];
        $message = 'Order placed successfully. Thank you for your purchase!';
    } else {
        $message = 'Your cart is empty.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <div>
                <h2>Checkout</h2>
                <p class="subtitle">Confirm your order and submit payment details.</p>
            </div>
            <nav class="top-nav">
                <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
            </nav>
        </header>

        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (!empty($cart)): ?>
            <div class="card order-summary">
                <?php foreach ($cart as $id => $qty):
                    $stmt = $conn->prepare('SELECT name,price FROM products WHERE id=? LIMIT 1');
                    $stmt->bind_param('i', $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($row = $result->fetch_assoc()):
                        $subtotal = $row['price'] * $qty;
                        $total += $subtotal;
                        echo '<div class="order-item"><span>' . htmlspecialchars($row['name']) . ' x' . intval($qty) . '</span><strong>₹' . number_format($subtotal, 2) . '</strong></div>';
                    endif;
                    $stmt->close();
                endforeach; ?>
                <div class="order-total">Total: ₹<?= number_format($total, 2) ?></div>
            </div>
            <form method="post">
                <button class="btn" type="submit">Place Order</button>
            </form>
        <?php elseif (!$message): ?>
            <div class="card"><p>Your cart is empty.</p></div>
        <?php endif; ?>
    </div>
</body>
</html>