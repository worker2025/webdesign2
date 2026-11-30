
USE cafe;
SELECT name, price FROM products ORDER BY price DESC LIMIT 3;
SELECT COUNT(*) AS تعداد, MIN(price) AS ارزان‌ترین, MAX(price) AS گران‌ترین, ROUND(AVG(price)) AS میانگین FROM products;
SELECT SUM(price * stock) AS ارزش_انبار FROM products;
