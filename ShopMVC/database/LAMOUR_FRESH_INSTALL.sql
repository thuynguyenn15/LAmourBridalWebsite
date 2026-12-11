-- L'AMOUR BRIDAL | FRESH INSTALL ONLY. Import into an EMPTY database.
-- DO NOT use this script to upgrade a database containing existing orders.
CREATE DATABASE IF NOT EXISTS shop_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_mvc;
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL UNIQUE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(80) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, description TEXT, price DECIMAL(12,2) NOT NULL, old_price DECIMAL(12,2) DEFAULT NULL, stock INT NOT NULL DEFAULT 0, image VARCHAR(500) DEFAULT NULL, category_id INT NULL, import_date DATE NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_products_import_date(import_date), CONSTRAINT fk_products_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS customers (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, phone VARCHAR(25) NOT NULL, email VARCHAR(150), address VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL, total DECIMAL(12,2) NOT NULL, status ENUM('Mới','Đang xử lý','Đang giao','Hoàn thành','Đã hủy') NOT NULL DEFAULT 'Mới', note TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_orders_date(created_at), CONSTRAINT fk_orders_customer FOREIGN KEY(customer_id) REFERENCES customers(id)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL, unit_price DECIMAL(12,2) NOT NULL, CONSTRAINT fk_items_order FOREIGN KEY(order_id) REFERENCES orders(id), CONSTRAINT fk_items_product FOREIGN KEY(product_id) REFERENCES products(id)) ENGINE=InnoDB;
INSERT IGNORE INTO categories(id,name) VALUES (1,'Princess Wedding Dresses'),(2,'A-Line Wedding Dresses'),(3,'Mermaid Wedding Dresses'),(4,'Minimalist Wedding Dresses');
INSERT INTO products(name,description,price,old_price,stock,image,category_id,import_date)
SELECT 'Flora Wedding Dress','Elegant floral wedding gown',4200000,4800000,7,NULL,1,'2026-10-15' WHERE NOT EXISTS(SELECT 1 FROM products WHERE name='Flora Wedding Dress');
INSERT INTO products(name,description,price,old_price,stock,image,category_id,import_date)
SELECT 'Elise Wedding Dress','Modern satin bridal gown',3700000,4100000,8,NULL,2,'2026-10-10' WHERE NOT EXISTS(SELECT 1 FROM products WHERE name='Elise Wedding Dress');
INSERT INTO products(name,description,price,old_price,stock,image,category_id,import_date)
SELECT 'Daisy Wedding Dress','Lightweight minimalist wedding gown',2800000,3400000,15,NULL,4,'2026-10-03' WHERE NOT EXISTS(SELECT 1 FROM products WHERE name='Daisy Wedding Dress');
