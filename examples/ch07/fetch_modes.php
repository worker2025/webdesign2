<?php 
require __DIR__ . '/db.php';
$pdo = db();

$one = $pdo->query("SELECT name, price FROM products ORDER BY id LIMIT 1")->fetch();
print_r($one);

$names = $pdo->query("SELECT name FROM products ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
echo implode("، ", $names), "\n";

$pairs = $pdo->query("SELECT name, price FROM products WHERE price > 90000 ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);
echo json_encode($pairs, JSON_UNESCAPED_UNICODE), "\n";
