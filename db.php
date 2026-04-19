<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbName = "advanced_shop";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!$conn->select_db($dbName)) {
    $conn->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci") or die("Unable to create database: " . $conn->error);
    $conn->select_db($dbName);
}

$conn->set_charset("utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)") or die($conn->error);

$conn->query("CREATE TABLE IF NOT EXISTS products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description TEXT NULL,
    image_url VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)") or die($conn->error);

$columnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($columnCheck && $columnCheck->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN role ENUM('admin','customer') NOT NULL DEFAULT 'customer'");
}

$columnCheck = $conn->query("SHOW COLUMNS FROM products LIKE 'description'");
if ($columnCheck && $columnCheck->num_rows === 0) {
    $conn->query("ALTER TABLE products ADD COLUMN description TEXT NULL");
}

$columnCheck = $conn->query("SHOW COLUMNS FROM products LIKE 'image_url'");
if ($columnCheck && $columnCheck->num_rows === 0) {
    $conn->query("ALTER TABLE products ADD COLUMN image_url VARCHAR(255) NULL");
}

$stmt = $conn->prepare("SELECT id FROM users WHERE role='admin' LIMIT 1");
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $adminPass = password_hash("admin123", PASSWORD_DEFAULT);
    $adminUsername = "admin";
    $role = "admin";
    $stmt2 = $conn->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");
    $stmt2->bind_param("sss", $adminUsername, $adminPass, $role);
    $stmt2->execute();
    $stmt2->close();
}
$stmt->close();

$countResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$countRow = $countResult->fetch_assoc();
$productCount = intval($countRow['total']);

$seedProducts = [
    ['Shoes', 1000, 'Comfortable running shoes', 'https://via.placeholder.com/400x300?text=Shoes'],
    ['Watch', 1500, 'Stylish wristwatch', 'https://via.placeholder.com/400x300?text=Watch'],
    ['Bag', 800, 'Leather carry bag', 'https://via.placeholder.com/400x300?text=Bag'],
    ['Sunglasses', 650, 'UV protected sunglasses', 'https://via.placeholder.com/400x300?text=Sunglasses'],
    ['Headphones', 1200, 'Noise-cancelling headphones', 'https://via.placeholder.com/400x300?text=Headphones'],
    ['Wallet', 450, 'Leather wallet with card slots', 'https://via.placeholder.com/400x300?text=Wallet'],
    ['Jacket', 2200, 'Warm winter jacket', 'https://via.placeholder.com/400x300?text=Jacket'],
    ['Perfume', 1800, 'Luxury fragrance bottle', 'https://via.placeholder.com/400x300?text=Perfume'],
    ['Sneakers', 1400, 'Comfortable everyday sneakers', 'https://via.placeholder.com/400x300?text=Sneakers'],
    ['Backpack', 900, 'Stylish travel backpack', 'https://via.placeholder.com/400x300?text=Backpack'],
];

if ($productCount < 10) {
    $insertStmt = $conn->prepare('INSERT INTO products(name,price,description,image_url) VALUES(?,?,?,?)');
    foreach ($seedProducts as $index => $product) {
        if ($productCount >= 10) {
            break;
        }
        if ($index < $productCount) {
            continue;
        }

        [$name, $price, $description, $imageUrl] = $product;
        $insertStmt->bind_param('sdss', $name, $price, $description, $imageUrl);
        $insertStmt->execute();
        $productCount++;
    }
    $insertStmt->close();
}
?>