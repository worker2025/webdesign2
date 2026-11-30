<?php 
$prices = [120, 80, 200];
$prices[] = 50;                                  // افزودن به انتها
echo count($prices), " ", $prices[0], " ", end($prices), "\n";
echo implode(", ", array_map(fn($p) => $p * 2, $prices)), "\n";
echo implode(", ", array_filter($prices, fn($p) => $p > 100)), "\n";
echo array_sum($prices), " ", max($prices), " ", min($prices), "\n";
sort($prices);
echo implode(", ", $prices), "\n";
var_dump(in_array(80, $prices));
print_r(array_slice($prices, 1, 2));
