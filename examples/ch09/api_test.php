<?php 
$base = $argv[1] ?? 'http://localhost:8000/api.php';

function call(string $method, string $url, ?array $body = null): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);
    if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, json_decode($raw, true)];
}

[$c, $d] = call('GET', $base);
echo "GET لیست        → $c (", count($d), " محصول)\n";
[$c, $d] = call('GET', "$base?id=1");
echo "GET یک محصول    → $c ({$d['name']})\n";
[$c, $d] = call('GET', "$base?id=99");
echo "GET ناموجود     → $c ({$d['error']})\n";
[$c, $d] = call('POST', $base, ['name' => 'کوکی', 'price' => 40000]);
echo "POST معتبر      → $c (شناسه {$d['id']})\n";
[$c, $d] = call('POST', $base, ['name' => 'x', 'price' => 'ارزان']);
echo "POST نامعتبر    → $c ({$d['error']})\n";
[$c, $d] = call('DELETE', $base);
echo "DELETE          → $c ({$d['error']})\n";
