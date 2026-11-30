
USE cafe;
SELECT c.name AS دسته, COUNT(p.id) AS تعداد, COALESCE(SUM(p.stock), 0) AS موجودی
FROM categories c LEFT JOIN products p ON p.category_id = c.id
GROUP BY c.id ORDER BY موجودی DESC;
