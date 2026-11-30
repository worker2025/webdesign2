<?php 
$text = "php is fun";
$words = explode(" ", $text);
$out = [];
foreach ($words as $w) {
    $out[] = ucfirst($w);
}
echo implode(" ", $out), "\n";
echo strrev("abc"), " ", str_word_count($text), "\n";
