<?php
session_start();
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
$fmt = new NumberFormatter('fa_IR', NumberFormatter::DECIMAL);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>نشست</title></head>
<body>
  <p>تعداد بازدید شما در این نشست: <strong id="n"><?= $fmt->format($_SESSION['visits']) ?></strong></p>
</body>
</html>
