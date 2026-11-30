<?php
require __DIR__ . '/db.php';
$name = trim($_POST['name'] ?? '');
if (mb_strlen($name) < 2) {
    http_response_code(422);
    echo '<p class="err">نام باید دست‌کم ۲ حرف باشد.</p>';
    exit;
}
$s = db()->prepare('INSERT INTO products (category_id, name, price, stock) VALUES (1, ?, 50000, 0)');
$s->execute([$name]);
echo '<p class="ok">«', htmlspecialchars($name), '» ثبت شد.</p>';
