<?php 
function safeDivide(float $a, float $b): float {
    if ($b == 0) {
        throw new DomainException("مقسوم‌علیه صفر است");
    }
    return $a / $b;
}
foreach ([[10, 4], [5, 0]] as [$a, $b]) {
    try {
        $r = safeDivide($a, $b);            // اول حساب، بعد چاپ
        echo "$a ÷ $b = $r\n";
    } catch (DomainException $e) {
        echo "خطا: ", $e->getMessage(), "\n";
    }
}
