<?php $input = $_GET['q'] ?? '<b onmouseover="alert(1)">سلام</b>'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>XSS</title></head>
<body>
  <p>خام (خطرناک): <span id="raw"><?= $input ?></span></p>
  <p>ایمن: <span id="safe"><?= htmlspecialchars($input, ENT_QUOTES, 'UTF-8') ?></span></p>
</body>
</html>
