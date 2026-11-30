<?php 
require __DIR__ . '/db.php';
$pdo = db();
// مالکیت: کاربر ۲ نمی‌تواند یادداشت کاربر ۱ را حذف کند
$pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)')->execute(['ali', 'x']);
$del = $pdo->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?');
$del->execute([1, 2]);
echo "حذف توسط کاربر دیگر: ", $del->rowCount(), " ردیف\n";
$del->execute([1, 1]);
echo "حذف توسط مالک: ", $del->rowCount(), " ردیف\n";
