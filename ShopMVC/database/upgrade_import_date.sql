-- Chạy MỘT LẦN trong phpMyAdmin > SQL trên database shop_mvc.
-- Không xóa sản phẩm, khách hàng hoặc đơn hàng cũ.
USE shop_mvc;
ALTER TABLE products ADD COLUMN import_date DATE NULL DEFAULT NULL AFTER category_id;
-- Sản phẩm cũ có import_date NULL nên không bị gắn nhãn NEW sai.
