<?php 
require __DIR__ . '/db.php';
$pdo = db();
echo "اتصال برقرار شد\n";
echo "تعداد محصولات: ", $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(), "\n";
