<?php 
function area(float $w, float $h = 1): float {
    return $w * $h;
}
$double = fn(int $x): int => $x * 2;      // تابع پیکانی

function counter(): int {
    static $n = 0;                         // مقدار بین فراخوانی‌ها می‌ماند
    return ++$n;
}
function addOne(array &$list): void {      // ارسال با ارجاع
    $list[] = 1;
}

echo area(4, 5), " ", area(3), " ", $double(21), "\n";
echo counter(), counter(), counter(), "\n";
$items = [];
addOne($items); addOne($items);
echo count($items), "\n";
