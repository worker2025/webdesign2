<?php
// توابع کمکی ورود؛ فقط تعریف می‌کند و چیزی چاپ نمی‌کند
session_start();

const DEMO_USER = 'sara';
const DEMO_HASH = '$2y$10$ngS8.6/NihSo80yxoI1IBOhNb2RFgFN/v1GR3ZyhfMBBiQQwZKFf2';     // هش «web2-demo»

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_ok(?string $t): bool {
    return isset($_SESSION['csrf']) && is_string($t) && hash_equals($_SESSION['csrf'], $t);
}
function is_logged_in(): bool {
    return !empty($_SESSION['user']);
}
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
