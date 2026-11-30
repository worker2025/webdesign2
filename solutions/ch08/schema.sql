
DROP DATABASE IF EXISTS notesapp;
CREATE DATABASE notesapp CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci;
USE notesapp;
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE notes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(100) NOT NULL,
  body TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_user (user_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
INSERT INTO users (username, password_hash) VALUES ('sara', '$2y$10$JCYAWxu4bhyZI5g5WgUn/unzNDpxwbV/OpFA2BYm6D9rktI2T5koK');
INSERT INTO notes (user_id, title, body) VALUES
  (1, 'خرید هفته', 'نان، شیر، میوه'),
  (1, 'مطالعهٔ وب', 'فصل پایگاه داده را دوباره بخوانم');
