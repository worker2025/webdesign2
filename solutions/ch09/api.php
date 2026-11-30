<?php 
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

function out(mixed $data, int $code = 200): never {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($method === 'GET') {
    if ($id) {
        $s = db()->prepare('SELECT id, name, price, stock FROM products WHERE id = ?');
        $s->execute([$id]);
        $row = $s->fetch();
        $row ? out($row) : out(['error' => 'محصول پیدا نشد'], 404);
    }
    out(db()->query('SELECT id, name, price, stock FROM products ORDER BY id')->fetchAll());
}

if ($method === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true);
    $valid = is_array($in) && isset($in['name'], $in['price'])
          && is_string($in['name']) && mb_strlen(trim($in['name'])) >= 2
          && is_int($in['price']) && $in['price'] >= 0;
    if (!$valid) out(['error' => 'ورودی نامعتبر'], 400);
    $s = db()->prepare('INSERT INTO products (category_id, name, price, stock) VALUES (1, ?, ?, 0)');
    $s->execute([trim($in['name']), $in['price']]);
    out(['id' => (int)db()->lastInsertId()], 201);
}

header('Allow: GET, POST');
out(['error' => 'روش مجاز نیست'], 405);
