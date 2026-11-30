<?php
// تکه‌ای از HTML (نه صفحهٔ کامل) برمی‌گرداند؛ htmx آن را در صفحه می‌گذارد
require __DIR__ . '/db.php';
$q = trim($_GET['q'] ?? '');
$s = db()->prepare('SELECT name, price FROM products WHERE name LIKE ? ORDER BY id');
$s->execute(['%' . $q . '%']);
$fmt = new NumberFormatter('fa_IR', NumberFormatter::DECIMAL);
foreach ($s as $r) {
    echo '<li>', htmlspecialchars($r['name']), ' — ', $fmt->format($r['price']), ' تومان</li>';
}
