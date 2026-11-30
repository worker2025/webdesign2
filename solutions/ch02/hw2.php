<?php 
$scores = [14, 18, 15];
$sum = 0;
foreach ($scores as $s) {
    $sum += $s;
}
$avg = $sum / count($scores);
echo "میانگین: " . number_format($avg, 2) . "\n";
echo "وضعیت: " . ($avg >= 10 ? "قبول" : "مردود") . "\n";
