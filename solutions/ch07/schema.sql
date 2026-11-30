
DROP DATABASE IF EXISTS cafe;
CREATE DATABASE cafe CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci;
USE cafe;
CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  price INT UNSIGNED NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);
INSERT INTO categories (name) VALUES ('نوشیدنی گرم'), ('نوشیدنی سرد'), ('شیرینی');
INSERT INTO products (category_id, name, price, stock) VALUES
  (1, 'اسپرسو', 80000, 30),
  (1, 'لاته', 95000, 20),
  (1, 'چای ماسالا', 70000, 0),
  (2, 'آیس‌کافی', 105000, 15),
  (3, 'کیک شکلاتی', 120000, 8);
