
USE cafe;
INSERT INTO products (category_id, name, price, stock) VALUES (3, 'براونی', 90000, 12);
UPDATE products SET price = price + 5000 WHERE name = 'لاته';
DELETE FROM products WHERE stock = 0;
SELECT ROW_COUNT() AS ردیف_حذف_شده;
SELECT id, name, price, stock FROM products ORDER BY id;
