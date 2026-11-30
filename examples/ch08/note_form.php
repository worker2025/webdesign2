<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/layout.php';
$uid = require_login();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$note = ['title' => '', 'body' => ''];
if ($id > 0) {                                  // ویرایش: فقط یادداشت خود کاربر
    $stmt = db()->prepare('SELECT id, title, body FROM notes WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $uid]);
    $note = $stmt->fetch();
    if (!$note) { http_response_code(404); exit('یادداشت پیدا نشد'); }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $note['title'] = trim($_POST['title'] ?? '');
    $note['body'] = trim($_POST['body'] ?? '');
    if ($note['title'] === '' || mb_strlen($note['title']) > 100) $errors[] = 'عنوان لازم است (حداکثر ۱۰۰ حرف).';
    if (!$errors) {
        if ($id > 0) {
            db()->prepare('UPDATE notes SET title = ?, body = ? WHERE id = ? AND user_id = ?')
                ->execute([$note['title'], $note['body'], $id, $uid]);
            flash('یادداشت به‌روز شد.');
        } else {
            db()->prepare('INSERT INTO notes (user_id, title, body) VALUES (?, ?, ?)')
                ->execute([$uid, $note['title'], $note['body']]);
            flash('یادداشت ذخیره شد.');
        }
        header('Location: index.php');
        exit;
    }
}
page_start($id ? 'ویرایش' : 'یادداشت تازه');
?>
<h2><?= $id ? 'ویرایش یادداشت' : 'یادداشت تازه' ?></h2>
<?php foreach ($errors as $err): ?><p class="err"><?= e($err) ?></p><?php endforeach; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <input type="hidden" name="id" value="<?= $id ?>">
  <p><input name="title" value="<?= e($note['title']) ?>" placeholder="عنوان"></p>
  <p><textarea name="body" rows="4" placeholder="متن"><?= e($note['body']) ?></textarea></p>
  <button>ذخیره</button>
</form>
<?php page_end();
