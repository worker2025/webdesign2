
USE cafe;
SELECT name, price FROM products;
SELECT name, price FROM products WHERE price >= 100000;
SELECT name FROM products WHERE stock = 0 OR name LIKE 'ا%';
