
USE cafe;
SELECT name, price, stock FROM products WHERE stock > 0 AND price < 100000 ORDER BY price;
