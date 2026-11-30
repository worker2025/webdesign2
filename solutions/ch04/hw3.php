<?php
$name = trim($_POST['name'] ?? '');
$msg = trim($_POST['msg'] ?? '');
$ok = $_SERVER['REQUEST_METHOD'] === 'POST' && $name !== '' && mb_strlen($msg) >= 5;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>تماس</title></head>
<body>
  <?php if ($ok): ?>
    <p>پیام شما، <?= htmlspecialchars($name) ?>، ثبت شد: «<?= htmlspecialchars($msg) ?>»</p>
  <?php else: ?>
    <form method="post">
      <p><input name="name" placeholder="نام"></p>
      <p><textarea name="msg" placeholder="پیام (دست‌کم ۵ حرف)"></textarea></p>
      <button>ارسال</button>
    </form>
  <?php endif; ?>
</body>
</html>
