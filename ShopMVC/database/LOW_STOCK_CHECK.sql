-- Existing products.stock INT column already stores quantity. No schema migration required.
SELECT id, name, price, stock, description, image FROM products WHERE stock BETWEEN 1 AND 9 ORDER BY stock ASC, id DESC;
-- Checkout already locks product rows, validates stock and updates stock=stock-quantity sold.
