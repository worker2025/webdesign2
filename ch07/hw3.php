<?php 
require __DIR__ . '/db.php';
$pdo = db();
function addProduct(PDO $pdo, string $name, int $price, int $cat): int {
    $s = $pdo->prepare("INSERT INTO products (category_id, name, price) VALUES (?, ?, ?)");
    $s->execute([$cat, $name, $price]);
    return (int)$pdo->lastInsertId();
}
$id = addProduct($pdo, "کوکی", 40000, 3);
echo "ثبت شد با شناسه $id\n";
echo $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(), " محصول داریم\n";
