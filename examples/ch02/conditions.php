<?php 
function grade(int $score): string {
    if ($score >= 17) {
        return "عالی";
    } elseif ($score >= 12) {
        return "خوب";
    } else {
        return "نیازمند تلاش";
    }
}
echo grade(18), " ", grade(14), " ", grade(8), "\n";

$day = 3;
echo match ($day) {
    1, 7 => "آخر هفته",
    2, 3, 4 => "میان‌هفته",
    default => "نامعتبر",
}, "\n";
