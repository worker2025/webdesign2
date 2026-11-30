<?php 
require __DIR__ . '/db.php';
$pdo = db();
$input = "x' OR '1'='1";      // ورودی مخرب کاربر

// خطرناک: ورودی مستقیم در متن SQL قرار می‌گیرد
$bad = $pdo->query("SELECT * FROM products WHERE name = '$input'")->fetchAll();
echo "الحاق رشته: ", count($bad), " ردیف برگشت\n";

// ایمن: ورودی فقط «داده» است، نه بخشی از SQL
$stmt = $pdo->prepare("SELECT * FROM products WHERE name = ?");
$stmt->execute([$input]);
echo "دستور آماده: ", count($stmt->fetchAll()), " ردیف برگشت\n";
