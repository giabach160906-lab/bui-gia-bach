-- Dùng khi bạn đã import CSDL trước đó: cập nhật giá mới
USE shop_db;
UPDATE products SET price = 350000 WHERE name = 'Tai nghe Bluetooth';
UPDATE products SET price = 599000 WHERE name = 'Chuột không dây';
