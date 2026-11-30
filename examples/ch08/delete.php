<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
$uid = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
csrf_check();
$stmt = db()->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?');
$stmt->execute([(int)($_POST['id'] ?? 0), $uid]);
flash($stmt->rowCount() ? 'یادداشت حذف شد.' : 'یادداشت پیدا نشد.');
header('Location: index.php');
exit;
