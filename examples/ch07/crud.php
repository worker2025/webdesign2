<?php 
require __DIR__ . '/db.php';
$pdo = db();

$ins = $pdo->prepare("INSERT INTO products (category_id, name, price, stock) VALUES (?, ?, ?, ?)");
$ins->execute([3, 'براونی', 90000, 12]);
$newId = (int)$pdo->lastInsertId();
echo "شناسهٔ ردیف تازه: $newId\n";

$upd = $pdo->prepare("UPDATE products SET price = price + :d WHERE id = :id");
$upd->execute(['d' => 5000, 'id' => $newId]);
echo "ردیف به‌روزشده: ", $upd->rowCount(), "\n";

$del = $pdo->prepare("DELETE FROM products WHERE stock = 0");
$del->execute();
echo "ردیف حذف‌شده: ", $del->rowCount(), "\n";

$row = $pdo->query("SELECT name, price FROM products WHERE id = $newId")->fetch();
echo $row['name'], " ", $row['price'], "\n";
