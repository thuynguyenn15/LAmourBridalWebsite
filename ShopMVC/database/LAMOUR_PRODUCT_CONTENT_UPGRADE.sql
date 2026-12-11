-- Safe product content upgrade: existing orders, prices, stock and image paths are preserved.
-- Import into the shop_mvc database after taking a backup.
USE shop_mvc;
SET NAMES utf8mb4;
-- Add missing columns only if needed (compatible with MySQL/MariaDB).
SET @q=(SELECT IF(COUNT(*)=0,'ALTER TABLE products ADD COLUMN import_date DATE NULL','SELECT 1') FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='products' AND column_name='import_date');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @q=(SELECT IF(COUNT(*)=0,'ALTER TABLE products ADD COLUMN image VARCHAR(500) NULL','SELECT 1') FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='products' AND column_name='image');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @q=(SELECT IF(COUNT(*)=0,'ALTER TABLE products ADD COLUMN description TEXT NULL','SELECT 1') FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='products' AND column_name='description');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
-- Populate missing descriptions only. Never overwrite existing product text.
UPDATE products SET description = CASE
WHEN name LIKE '%Aurora%' THEN 'Elegant A-line bridal gown with a flattering waist and flowing skirt. Suitable for classic wedding ceremonies.'
WHEN name LIKE '%Bella%' THEN 'Princess-inspired bridal gown with romantic lace details and a full silhouette.'
WHEN name LIKE '%Celeste%' THEN 'Refined bridal gown featuring an elegant silhouette and graceful flowing skirt.'
WHEN name LIKE '%Daisy%' THEN 'Lightweight minimalist bridal gown with a soft, romantic appearance.'
WHEN name LIKE '%Elise%' THEN 'Modern satin-inspired bridal gown with clean lines and timeless elegance.'
WHEN name LIKE '%Flora%' THEN 'Romantic bridal gown with delicate floral-inspired details and an elegant skirt.'
WHEN name LIKE '%Rosalie%' THEN 'Romantic bridal gown with floral-inspired accents and a graceful silhouette.'
WHEN name LIKE '%Seraphina%' THEN 'Princess-style bridal gown with a dramatic skirt and elegant finish.'
ELSE CONCAT('Bridal gown from L''Amour Bridal: ',name,'. Contact the boutique for fabric, sizing and customization details.') END
WHERE description IS NULL OR TRIM(description)='';
-- Missing images are intentionally left NULL: upload genuine product photos via Admin > Manage Products > Edit.
-- Missing import dates are intentionally left NULL: set the actual arrival date to avoid false NEW badges.
SELECT id,name,description,image,import_date FROM products ORDER BY id;
