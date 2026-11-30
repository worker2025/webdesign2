
USE cafe;
CREATE INDEX idx_name ON products (name);
SHOW INDEX FROM products WHERE Key_name = 'idx_name';
