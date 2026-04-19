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
        $message = 'Enter both username and password.';
    } else {
        $stmt = $conn->prepare('SELECT username,password,role FROM users WHERE username=? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row) {
            $valid = false;
            if (password_verify($password, $row['password'])) {
                $valid = true;
            } elseif ($row['password'] === $password) {
                $valid = true;
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare('UPDATE users SET password=? WHERE username=?');
                $update->bind_param('ss', $newHash, $username);
                $update->execute();
                $update->close();
            }

            if ($valid) {
                $_SESSION['user'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                header('Location: index.php');
                exit;
            }
        }

        $message = 'Invalid credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container auth-page">
        <div class="card auth-card">
            <h2>Login</h2>
            <?php if ($message): ?>
                <div class="message error"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="form-group"><input name="u" placeholder="Username" required></div>
                <div class="form-group"><input name="p" type="password" placeholder="Password" required></div>
                <button class="btn" type="submit" name="l">Login</button>
            </form>
            <p class="small-text"><a href="register.php" class="link">Register</a> | <a href="index.php" class="link">Back to Shop</a></p>
        </div>
    </div>
</body>
</html>