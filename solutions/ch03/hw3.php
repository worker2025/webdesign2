<?php 
$menu = [
    ["name" => "قهوه", "price" => 85000],
    ["name" => "چای", "price" => 45000],
    ["name" => "کیک", "price" => 120000],
];
$total = array_sum(array_column($menu, "price"));
usort($menu, fn($a, $b) => $b["price"] <=> $a["price"]);
echo "جمع: ", number_format($total), "\n";
echo "گران‌ترین: ", $menu[0]["name"], "\n";
echo implode("، ", array_column($menu, "name")), "\n";
