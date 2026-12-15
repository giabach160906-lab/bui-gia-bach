CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(12,0) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    total_amount DECIMAL(14,0) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Nếu bảng products cũ thiếu cột quantity, chạy thêm:
-- ALTER TABLE products ADD COLUMN quantity INT NOT NULL DEFAULT 0;
-- UPDATE products SET quantity = 20;
-- Nếu đã import trước đó (chưa có cột image), dùng file add_images.sql

INSERT INTO products (name, price, quantity, image) VALUES
('Bàn phím cơ', 850000, 20, 'ban-phim-co.jpg'),
('Chuột không dây', 599000, 35, 'chuot-khong-day.jpg'),
('Tai nghe Bluetooth', 350000, 15, 'tai-nghe-bluetooth.jpg'),
('Màn hình 24 inch', 3500000, 8, 'man-hinh-24.jpg');
