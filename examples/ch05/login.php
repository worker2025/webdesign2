<?php
require __DIR__ . '/auth_lib.php';
$error = '';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'درخواست نامعتبر است.';
    } elseif (($_POST['user'] ?? '') === DEMO_USER && password_verify($_POST['pass'] ?? '', DEMO_HASH)) {
        session_regenerate_id(true);          // جلوگیری از «تثبیت نشست»
        $_SESSION['user'] = DEMO_USER;
        header('Location: login.php');
        exit;
    } else {
        $error = 'نام کاربری یا رمز عبور درست نیست.';
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>ورود</title>
<style>body{font-family:Vazirmatn,sans-serif;margin:16px} label{display:block;margin-top:8px} input{font:inherit;padding:4px} .err{color:#b3261e}</style></head>
<body>
<?php if (is_logged_in()): ?>
  <p>خوش آمدید، <?= htmlspecialchars($_SESSION['user']) ?>!</p>
  <p><a href="?logout=1">خروج</a></p>
<?php else: ?>
  <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label>نام کاربری <input name="user"></label>
    <label>رمز عبور <input name="pass" type="password"></label>
    <p><button>ورود</button></p>
  </form>
<?php endif; ?>
</body>
</html>
