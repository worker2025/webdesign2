<?php
session_start();
const MAX_TRIES = 3;
$_SESSION['tries'] = $_SESSION['tries'] ?? 0;
$msg = '';
if ($_SESSION['tries'] >= MAX_TRIES) {
    $msg = 'ورود قفل شد؛ بعداً دوباره تلاش کنید.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (password_verify($_POST['pass'] ?? '', password_hash('web2-demo', PASSWORD_DEFAULT))) {
        $msg = 'ورود موفق';
        $_SESSION['tries'] = 0;
    } else {
        $_SESSION['tries']++;
        $msg = 'رمز نادرست. تلاش ' . $_SESSION['tries'] . ' از ' . MAX_TRIES;
        if ($_SESSION['tries'] >= MAX_TRIES) $msg = 'ورود قفل شد؛ بعداً دوباره تلاش کنید.';
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>تمرین ۴</title></head>
<body>
  <p><?= htmlspecialchars($msg) ?></p>
  <form method="post"><input name="pass" type="password"> <button>ورود</button></form>
</body>
</html>
