<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['doc'])) {
    $ext = strtolower(pathinfo($_FILES['doc']['name'], PATHINFO_EXTENSION));
    $msg = in_array($ext, ['png', 'jpg'], true) ? "پذیرفته شد." : "پسوند مجاز نیست.";
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>تمرین ۴</title></head>
<body>
  <form method="post" enctype="multipart/form-data"><input type="file" name="doc"> <button>ارسال</button></form>
  <p><?= htmlspecialchars($msg) ?></p>
</body>
</html>
