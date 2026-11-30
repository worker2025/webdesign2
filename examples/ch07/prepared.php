<?php 
require __DIR__ . '/db.php';
$pdo = db();

$stmt = $pdo->prepare("SELECT name, price FROM products WHERE price BETWEEN :min AND :max ORDER BY price");
$stmt->execute(['min' => 80000, 'max' => 100000]);
foreach ($stmt as $row) {
    echo $row['name'], " — ", number_format($row['price']), "\n";
}

$stmt = $pdo->prepare("SELECT name FROM products WHERE category_id = ? AND stock > ?");
$stmt->execute([1, 0]);
echo implode("، ", $stmt->fetchAll(PDO::FETCH_COLUMN)), "\n";
