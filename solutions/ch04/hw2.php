<?php
$n = max(1, min(10, (int)($_GET['n'] ?? 5)));     // محدود به ۱ تا ۱۰
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>تمرین ۲</title></head>
<body>
  <form><input name="n" value="<?= $n ?>"> <button>نمایش</button></form>
  <ul><?php for ($i = 1; $i <= $n; $i++): ?><li>مورد <?= $i ?></li><?php endfor; ?></ul>
</body>
</html>
