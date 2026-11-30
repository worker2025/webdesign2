<?php 
for ($i = 1; $i <= 3; $i++) {
    echo "دور $i\n";
}
$n = 3;
while ($n > 0) {
    echo "شمارش معکوس: $n\n";
    $n--;
}
foreach (["سیب", "گلابی", "انار"] as $fruit) {
    echo "- $fruit\n";
}
