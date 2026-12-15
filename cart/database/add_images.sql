-- Dùng khi bạn đã import shop_db.sql bản cũ (chưa có cột image)
USE shop_db;

ALTER TABLE products ADD COLUMN image VARCHAR(255) NULL;

UPDATE products SET image = 'ban-phim-co.jpg'        WHERE name = 'Bàn phím cơ';
UPDATE products SET image = 'chuot-khong-day.jpg'    WHERE name = 'Chuột không dây';
UPDATE products SET image = 'tai-nghe-bluetooth.jpg' WHERE name = 'Tai nghe Bluetooth';
UPDATE products SET image = 'man-hinh-24.jpg'        WHERE name = 'Màn hình 24 inch';
