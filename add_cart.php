<?php
include 'db.php';
session_start();
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('SELECT id FROM products WHERE id=? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    $stmt->close();
}
$redirect = 'index.php';
if (!empty($_SERVER['HTTP_REFERER'])) {
    $redirect = $_SERVER['HTTP_REFERER'];
}
header('Location: ' . $redirect);
exit;
?>