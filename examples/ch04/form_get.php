<?php
$q = trim($_GET['q'] ?? '');
$items = ['قهوه', 'چای', 'شیر', 'کیک شکلاتی'];
$found = $q === '' ? $items : array_filter($items, fn($i) => mb_stripos($i, $q) !== false);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>جست‌وجو</title></head>
<body>
  <form method="get">
    <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="جست‌وجو">
    <button>بیاب</button>
  </form>
  <ul>
    <?php foreach ($found as $i): ?>
      <li><?= htmlspecialchars($i) ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
