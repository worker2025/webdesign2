<?php 
require __DIR__ . '/db.php';
$pdo = db();
// ثبت‌نام کاربر تازه با رمز هش‌شده و جلوگیری از نام تکراری
function register(PDO $pdo, string $user, string $pass): string {
    if (mb_strlen($user) < 3 || mb_strlen($pass) < 8) return "ورودی کوتاه است";
    try {
        $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)')
            ->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
        return "ثبت شد";
    } catch (PDOException $e) {
        return $e->getCode() === '23000' ? "نام کاربری تکراری است" : "خطای ناشناخته";
    }
}
echo register($pdo, 'ali', 'longpass1'), "\n";
echo register($pdo, 'ali', 'longpass1'), "\n";
echo register($pdo, 'x', 'short'), "\n";
