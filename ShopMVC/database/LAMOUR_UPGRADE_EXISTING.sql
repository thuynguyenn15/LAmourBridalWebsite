-- L'AMOUR BRIDAL: SAFE UPGRADE for an EXISTING shop_mvc database.
-- Backup your database in phpMyAdmin > Export first. This script does not delete records.
USE shop_mvc;
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(80) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL UNIQUE) ENGINE=InnoDB;
INSERT IGNORE INTO categories(id,name) VALUES (1,'Princess Wedding Dresses'),(2,'A-Line Wedding Dresses'),(3,'Mermaid Wedding Dresses'),(4,'Minimalist Wedding Dresses');
SET @has_category := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='products' AND column_name='category_id');
SET @stmt := IF(@has_category=0,'ALTER TABLE products ADD COLUMN category_id INT NULL','SELECT 1');
PREPARE q FROM @stmt; EXECUTE q; DEALLOCATE PREPARE q;
SET @has_date := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='products' AND column_name='import_date');
SET @stmt := IF(@has_date=0,'ALTER TABLE products ADD COLUMN import_date DATE NULL DEFAULT NULL','SELECT 1');
PREPARE q FROM @stmt; EXECUTE q; DEALLOCATE PREPARE q;
-- Existing import_date values are retained. NULL old dates remain NULL.
