<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['msg'] ?? '');
    if ($msg !== '') {
        // اینجا پیام را ذخیره می‌کنیم؛ سپس به صفحه‌ای با GET می‌رویم
        header('Location: prg.php?saved=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>PRG</title></head>
<body>
  <?php if (isset($_GET['saved'])): ?>
    <p>پیام ذخیره شد. (تازه‌سازی صفحه فرم را دوباره ارسال نمی‌کند.)</p>
  <?php else: ?>
    <form method="post"><input name="msg"> <button>ارسال</button></form>
  <?php endif; ?>
</body>
</html>
