<?php 
require __DIR__ . '/db.php';
$pdo = db();

function sell(PDO $pdo, int $id, int $qty): void {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $stmt->execute([$qty, $id, $qty]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("موجودی کافی نیست");
        }
        $pdo->commit();
        echo "فروش ثبت شد\n";
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo "لغو شد: ", $e->getMessage(), "\n";
    }
}
sell($pdo, 1, 5);      // اسپرسو: موجودی ۳۰
sell($pdo, 5, 100);    // کیک: موجودی ۸
echo $pdo->query("SELECT stock FROM products WHERE id = 1")->fetchColumn(), " ",
     $pdo->query("SELECT stock FROM products WHERE id = 5")->fetchColumn(), "\n";
