<?php 
require __DIR__ . '/db.php';
$stmt = db()->prepare("SELECT name, price FROM products WHERE stock > 0 AND price <= ? ORDER BY price DESC");
$stmt->execute([100000]);
foreach ($stmt->fetchAll() as $r) {
    echo $r['name'], " — ", number_format($r['price']), "\n";
}
