<?php
// db.php — اتصال مشترک به پایگاه داده
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=127.0.0.1;dbname=cafe;charset=utf8mb4',
            'root',          // در XAMPP: کاربر root با رمز خالی (فقط برای رایانهٔ شخصی)
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // خطا = استثنا
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // نتیجه = آرایهٔ انجمنی
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}
