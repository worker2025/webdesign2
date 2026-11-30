<?php 
require __DIR__ . '/db.php';
$pdo = db();
function transfer(PDO $pdo, int $from, int $to, int $qty): bool {
    $pdo->beginTransaction();
    try {
        $a = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $a->execute([$qty, $from, $qty]);
        if ($a->rowCount() !== 1) throw new RuntimeException("کمبود موجودی");
        $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?")->execute([$qty, $to]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        $pdo->rollBack();
        return false;
    }
}
var_dump(transfer($pdo, 1, 2, 10));     // اسپرسو ← لاته
var_dump(transfer($pdo, 3, 1, 1));      // چای ماسالا: موجودی صفر
echo implode(" ", $pdo->query("SELECT stock FROM products ORDER BY id")->fetchAll(PDO::FETCH_COLUMN)), "\n";
