<?php
if (isset($_POST['name']) && trim($_POST['name']) !== '') {
    setcookie('visitor', trim($_POST['name']), ['expires' => time() + 86400, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    header('Location: hw2.php');
    exit;
}
$visitor = $_COOKIE['visitor'] ?? null;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>تمرین ۲</title></head>
<body>
  <?php if ($visitor): ?>
    <p>سلام دوباره، <?= htmlspecialchars($visitor) ?>!</p>
  <?php else: ?>
    <form method="post"><input name="name" placeholder="نام شما"> <button>ذخیره</button></form>
  <?php endif; ?>
</body>
</html>
