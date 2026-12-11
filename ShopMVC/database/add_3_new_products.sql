-- Chạy một lần trong phpMyAdmin, chọn database shop_mvc trước.
-- Yêu cầu bảng products đã có cột import_date (bản MVC mới nhất).
-- Không xóa/sửa các đơn hàng và sản phẩm hiện có.
INSERT INTO products (name, description, price, old_price, stock, image, category_id, import_date)
SELECT 'Váy cưới Celeste NEW', 'Váy cưới Celeste dáng A, chất liệu satin cao cấp, thiết kế thanh lịch với đường cắt tinh tế. Màu trắng ngà, phù hợp lễ cưới hiện đại.', 5200000, 5900000, 10, 'https://images.unsplash.com/photo-1594552072238-b8a33785b261?w=900', (SELECT MIN(id) FROM categories), '2026-10-12'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Váy cưới Celeste NEW');
INSERT INTO products (name, description, price, old_price, stock, image, category_id, import_date)
SELECT 'Váy cưới Rosalie NEW', 'Váy cưới Rosalie phong cách lãng mạn, lớp ren hoa mềm mại, chân váy bồng nhẹ, phù hợp chụp ảnh cưới và lễ thành hôn.', 4800000, 5400000, 8, 'https://images.unsplash.com/photo-1519741497674-611481863552?w=900', (SELECT MIN(id) FROM categories), '2026-10-20'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Váy cưới Rosalie NEW');
INSERT INTO products (name, description, price, old_price, stock, image, category_id, import_date)
SELECT 'Váy cưới Seraphina NEW', 'Váy cưới Seraphina dáng công chúa, tùng váy xòe sang trọng, điểm nhấn tinh tế ở thân áo, phù hợp tiệc cưới trang trọng.', 6500000, 7200000, 6, 'https://images.unsplash.com/photo-1537633552985-df8429e8048b?w=900', (SELECT MIN(id) FROM categories), '2026-10-25'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Váy cưới Seraphina NEW');
