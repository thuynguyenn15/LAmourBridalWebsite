CREATE DATABASE IF NOT EXISTS shop_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_mvc;
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(150) NOT NULL,description TEXT,price DECIMAL(12,2) NOT NULL,old_price DECIMAL(12,2) DEFAULT NULL,stock INT NOT NULL DEFAULT 0,image VARCHAR(500) DEFAULT NULL,category_id INT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS customers (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,phone VARCHAR(25) NOT NULL,email VARCHAR(150),address VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY,customer_id INT NOT NULL,total DECIMAL(12,2) NOT NULL,status ENUM('Mới','Đang xử lý','Đang giao','Hoàn thành','Đã hủy') NOT NULL DEFAULT 'Mới',note TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(customer_id) REFERENCES customers(id));
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,product_id INT NOT NULL,quantity INT NOT NULL,unit_price DECIMAL(12,2) NOT NULL,FOREIGN KEY(order_id) REFERENCES orders(id),FOREIGN KEY(product_id) REFERENCES products(id));
INSERT INTO products (name,description,price,old_price,stock,image) VALUES ('Váy cưới Aurora','Váy cưới dáng A thanh lịch',3200000,3900000,12,NULL),('Váy cưới Bella','Váy cưới công chúa ren cao cấp',4500000,5200000,8,NULL),('Váy cưới Celeste','Váy cưới đuôi cá sang trọng',5100000,NULL,6,NULL),('Váy cưới Daisy','Váy cưới tối giản nhẹ nhàng',2800000,3400000,15,NULL),('Váy cưới Elise','Váy cưới satin hiện đại',3700000,NULL,9,NULL),('Váy cưới Flora','Váy cưới hoa nổi tinh tế',4200000,4800000,7,NULL);

CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(80) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL UNIQUE);
INSERT IGNORE INTO categories (id,name) VALUES (1,'Váy cưới công chúa'),(2,'Váy cưới dáng A'),(3,'Váy cưới đuôi cá'),(4,'Váy cưới tối giản');
UPDATE products SET category_id=1 WHERE category_id IS NULL;

-- Dùng cho cài đặt MỚI, KHÔNG chạy cùng upgrade_import_date.sql.
ALTER TABLE products ADD COLUMN import_date DATE NULL DEFAULT NULL AFTER category_id;
