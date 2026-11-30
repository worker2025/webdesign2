<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/layout.php';
$uid = require_login();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;

$where = 'user_id = :uid';
$params = ['uid' => $uid];
if ($q !== '') {
    $where .= ' AND (title LIKE :q1 OR body LIKE :q2)';   // نام‌ها باید تکراری نباشند
    $params['q1'] = $params['q2'] = '%' . $q . '%';
}
$total = db()->prepare("SELECT COUNT(*) FROM notes WHERE $where");
$total->execute($params);
$pages = max(1, (int)ceil($total->fetchColumn() / $perPage));

$stmt = db()->prepare("SELECT id, title, body FROM notes WHERE $where ORDER BY id DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) $stmt->bindValue(":$k", $v);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$notes = $stmt->fetchAll();

page_start('فهرست');
?>
<form method="get"><input name="q" value="<?= e($q) ?>" placeholder="جست‌وجو در یادداشت‌ها"></form>
<?php foreach ($notes as $n): ?>
  <div class="card">
    <h3><?= e($n['title']) ?></h3>
    <p><?= nl2br(e($n['body'])) ?></p>
    <a href="note_form.php?id=<?= (int)$n['id'] ?>">ویرایش</a>
    <form method="post" action="delete.php">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
      <button class="small danger">حذف</button>
    </form>
  </div>
<?php endforeach; ?>
<?php if (!$notes): ?><p>یادداشتی پیدا نشد.</p><?php endif; ?>
<p>صفحهٔ <?= $page ?> از <?= $pages ?></p>
<?php page_end();
