<?php 
function stats(array $nums): array {
    return ["min" => min($nums), "max" => max($nums), "avg" => array_sum($nums) / count($nums)];
}
$s = stats([4, 8, 15, 16, 23, 42]);
echo "کمینه {$s['min']}، بیشینه {$s['max']}، میانگین " . round($s['avg'], 2) . "\n";
