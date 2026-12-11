-- Báo cáo tham khảo, có thể đổi hai mốc ngày bên dưới.
-- Chỉ tính các đơn đã hoàn thành; loại trừ đơn mới, đang giao và đã hủy.
SELECT p.id AS ma_san_pham, p.name AS ten_san_pham,
 SUM(oi.quantity) AS tong_so_luong_ban,
 SUM(oi.quantity * oi.unit_price) AS tong_tien_ban
FROM order_items oi
JOIN orders o ON o.id = oi.order_id
JOIN products p ON p.id = oi.product_id
WHERE o.created_at >= '2026-10-01'
 AND o.created_at < DATE_ADD('2026-10-31', INTERVAL 1 DAY)
 AND o.status = 'Hoàn thành'
GROUP BY p.id,p.name
ORDER BY tong_so_luong_ban DESC,tong_tien_ban DESC,p.id ASC
LIMIT 10;
