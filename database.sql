CREATE DATABASE IF NOT EXISTS advanced_shop;
USE advanced_shop;

CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description TEXT NULL,
    image_url VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products(name,price,description,image_url) VALUES
('Shoes',1000,'Comfortable running shoes','https://via.placeholder.com/400x300?text=Shoes'),
('Watch',1500,'Stylish wristwatch','https://via.placeholder.com/400x300?text=Watch'),
('Bag',800,'Leather carry bag','https://via.placeholder.com/400x300?text=Bag'),
('Sunglasses',650,'UV protected sunglasses','https://via.placeholder.com/400x300?text=Sunglasses'),
('Headphones',1200,'Noise-cancelling headphones','https://via.placeholder.com/400x300?text=Headphones'),
('Wallet',450,'Leather wallet with card slots','https://via.placeholder.com/400x300?text=Wallet'),
('Jacket',2200,'Warm winter jacket','https://via.placeholder.com/400x300?text=Jacket'),
('Perfume',1800,'Luxury fragrance bottle','https://via.placeholder.com/400x300?text=Perfume'),
('Sneakers',1400,'Comfortable everyday sneakers','https://via.placeholder.com/400x300?text=Sneakers'),
('Backpack',900,'Stylish travel backpack','https://via.placeholder.com/400x300?text=Backpack');

-- Default admin user is created automatically by db.php with username 'admin' and password 'admin123'.
-- Maximum products allowed: 50

