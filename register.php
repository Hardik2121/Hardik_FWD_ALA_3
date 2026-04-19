<?php
include 'db.php';
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['u'] ?? '');
    $password = $_POST['p'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Username and password are required.';
    } elseif (strlen($username) < 3 || strlen($password) < 4) {
        $message = 'Username must be at least 3 characters and password at least 4 characters.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username=? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows) {
            $message = 'Username already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare('INSERT INTO users(username,password) VALUES(?,?)');
            $stmt2->bind_param('ss', $username, $hash);
            $stmt2->execute();
            $stmt2->close();
            $message = 'Registration complete. You can now log in.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container auth-page">
        <div class="card auth-card">
            <h2>Register</h2>
            <?php if ($message): ?>
                <div class="message error"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="form-group"><input name="u" placeholder="Username" required></div>
                <div class="form-group"><input name="p" type="password" placeholder="Password" required></div>
                <button class="btn" type="submit" name="r">Register</button>
            </form>
            <p class="small-text"><a href="login.php" class="link">Login</a> | <a href="index.php" class="link">Back to Shop</a></p>
        </div>
    </div>
</body>
</html>