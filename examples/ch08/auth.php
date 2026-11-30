<?php
session_start();

function e(?string $s): string {                    // کوتاه‌نویسی فرار از خروجی
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}
function csrf_check(): void {
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) {
        http_response_code(400);
        exit('درخواست نامعتبر');
    }
}
function user_id(): ?int {
    return $_SESSION['uid'] ?? null;
}
function require_login(): int {
    if (user_id() === null) {
        header('Location: login.php');
        exit;
    }
    return user_id();
}
function flash(?string $msg = null): ?string {      // پیام یک‌بارمصرف
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}
