<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item'])) {
    $item = $_POST['item'];
    $_SESSION['cart'][$item] = ($_SESSION['cart'][$item] ?? 0) + 1;
    header('Location: hw3.php');
    exit;
}
$cart = $_SESSION['cart'] ?? [];
$fmt = new NumberFormatter('fa_IR', NumberFormatter::DECIMAL);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>سبد</title></head>
<body>
  <form method="post"><button name="item" value="قهوه">قهوه</button> <button name="item" value="چای">چای</button></form>
  <ul><?php foreach ($cart as $name => $n): ?><li><?= htmlspecialchars($name) ?>: <?= $fmt->format($n) ?></li><?php endforeach; ?></ul>
  <p>جمع: <strong id="total"><?= $fmt->format(array_sum($cart)) ?></strong></p>
</body>
</html>
