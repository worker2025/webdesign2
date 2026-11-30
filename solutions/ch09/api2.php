<?php 
// فیلتر قیمت در رابط (به‌صورت تابع، سپس آزمایش با خط فرمان)
require __DIR__ . '/db.php';
function productsUnder(int $max): array {
    $s = db()->prepare('SELECT name FROM products WHERE price <= ? ORDER BY price');
    $s->execute([$max]);
    return $s->fetchAll(PDO::FETCH_COLUMN);
}
$r = productsUnder(95000);
echo "جمع: ", count($r), "\n", json_encode($r, JSON_UNESCAPED_UNICODE), "\n";
