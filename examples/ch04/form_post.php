<?php
$errors = [];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$age = trim($_POST['age'] ?? '');
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (mb_strlen($name) < 3) $errors[] = "نام باید دست‌کم ۳ حرف باشد.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "ایمیل معتبر نیست.";
    if (!ctype_digit($age) || $age < 18 || $age > 60) $errors[] = "سن باید بین ۱۸ و ۶۰ باشد.";
    $done = !$errors;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8"><title>ثبت‌نام</title>
  <style>body{font-family:Vazirmatn,sans-serif;margin:16px} label{display:block;margin-top:8px} input{font:inherit;padding:4px} .err{color:#b3261e;margin:2px 0}</style>
</head>
<body>
  <?php if ($done): ?>
    <p>ثبت‌نام <?= htmlspecialchars($name) ?> انجام شد.</p>
  <?php else: ?>
    <?php foreach ($errors as $e): ?><p class="err"><?= $e ?></p><?php endforeach; ?>
    <form method="post">
      <label>نام <input name="name" value="<?= htmlspecialchars($name) ?>"></label>
      <label>ایمیل <input name="email" value="<?= htmlspecialchars($email) ?>"></label>
      <label>سن <input name="age" value="<?= htmlspecialchars($age) ?>"></label>
      <p><button>ثبت</button></p>
    </form>
  <?php endif; ?>
</body>
</html>
