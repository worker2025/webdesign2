<?php 
$name = "سارا";        // رشته (string)
$age = 20;             // عدد صحیح (int)
$price = 12.5;         // عدد اعشاری (float)
$active = true;        // بولی (bool)
$nothing = null;       // تهی

echo "{$name}، $age ساله\n";
var_dump($age, $price, $active, $nothing);
echo gettype($name), " ", gettype($price), "\n";
