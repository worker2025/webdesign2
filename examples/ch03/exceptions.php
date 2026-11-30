<?php 
function parseAge(string $text): int {
    if (!ctype_digit($text)) {
        throw new InvalidArgumentException("سن باید عدد باشد");
    }
    return (int)$text;
}
foreach (["25", "بیست"] as $t) {
    try {
        echo parseAge($t), "\n";
    } catch (InvalidArgumentException $e) {
        echo "خطا: ", $e->getMessage(), "\n";
    } finally {
        echo "بررسی شد\n";
    }
}
try {
    echo intdiv(10, 0);
} catch (DivisionByZeroError $e) {
    echo "تقسیم بر صفر: ", $e->getMessage(), "\n";
}
