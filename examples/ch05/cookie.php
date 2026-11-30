<?php
if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'], true)) {
    setcookie('theme', $_GET['theme'], [
        'expires' => time() + 30 * 24 * 3600,
        'path' => '/',
        'httponly' => true,       // جاوااسکریپت نمی‌تواند بخواند
        'samesite' => 'Lax',
    ]);
    header('Location: cookie.php');
    exit;
}
$theme = $_COOKIE['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8"><title>تم</title>
  <style>body{font-family:Vazirmatn,sans-serif;padding:16px} body.dark{background:#1b2430;color:#f3f8fc} a{color:#2f8fd8}</style>
</head>
<body class="<?= htmlspecialchars($theme) ?>">
  <p>تم فعلی: <strong><?= htmlspecialchars($theme) ?></strong></p>
  <a href="?theme=light">روشن</a> | <a href="?theme=dark">تیره</a>
</body>
</html>
