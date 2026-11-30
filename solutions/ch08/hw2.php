<?php 
require __DIR__ . '/db.php';
$s = db()->prepare('SELECT COUNT(*) FROM notes n JOIN users u ON u.id = n.user_id WHERE u.username = ?');
$s->execute(['sara']);
echo "شمار یادداشت‌های sara: ", $s->fetchColumn(), "\n";
