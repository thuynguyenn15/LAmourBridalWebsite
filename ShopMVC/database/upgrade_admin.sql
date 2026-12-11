USE shop_mvc;
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(80) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL UNIQUE);
INSERT IGNORE INTO categories(id,name) VALUES (1,'Váy cưới công chúa'),(2,'Váy cưới dáng A'),(3,'Váy cưới đuôi cá'),(4,'Váy cưới tối giản');
ALTER TABLE products ADD COLUMN category_id INT NULL;
UPDATE products SET category_id=1 WHERE category_id IS NULL;
