
USE cafe;
SELECT p.name AS محصول, c.name AS دسته
FROM products p JOIN categories c ON c.id = p.category_id
ORDER BY c.id, p.id;
SELECT c.name AS دسته, COUNT(*) AS تعداد, SUM(p.price) AS جمع_قیمت
FROM categories c JOIN products p ON p.category_id = c.id
GROUP BY c.id HAVING COUNT(*) >= 1 ORDER BY تعداد DESC, c.id;
INSERT INTO categories (name) VALUES ('غذا');
SELECT c.name AS دسته, COUNT(p.id) AS تعداد
FROM categories c LEFT JOIN products p ON p.category_id = c.id
GROUP BY c.id ORDER BY c.id;
