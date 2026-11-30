<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['doc'])) {
    $f = $_FILES['doc'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $allowed = ['txt', 'png', 'jpg'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $msg = "خطا در آپلود.";
    } elseif (!in_array($ext, $allowed, true)) {
        $msg = "پسوند مجاز نیست.";
    } elseif ($f['size'] > 100 * 1024) {
        $msg = "فایل بزرگ‌تر از ۱۰۰ کیلوبایت است.";
    } else {
        @mkdir(__DIR__ . '/uploads', 0755);
        $newName = bin2hex(random_bytes(8)) . '.' . $ext;      // نام تصادفی
        move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $newName);
        $msg = "فایل با موفقیت ذخیره شد.";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>آپلود</title></head>
<body>
  <form method="post" enctype="multipart/form-data">
    <input type="file" name="doc"> <button>ارسال</button>
  </form>
  <p><?= htmlspecialchars($msg) ?></p>
</body>
</html>
