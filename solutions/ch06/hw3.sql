
USE cafe;
UPDATE products SET stock = stock + 10 WHERE category_id = 1;
SELECT name, stock FROM products WHERE category_id = 1 ORDER BY id;
