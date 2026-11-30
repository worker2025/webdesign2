<?php 
$who = "دنیا";
echo 'سلام $who' . "\n";          // نقل‌قول تکی: مقدار جایگزین نمی‌شود
echo "سلام $who" . "\n";          // نقل‌قول دوتایی: جایگزین می‌شود
echo "سلام {$who}ی من\n";         // آکولاد برای جداسازی نام
echo strlen("abc"), " ", strlen("سلام"), " ", mb_strlen("سلام"), "\n";   // بایت یا نویسه؟
echo strtoupper("web"), " ", ucfirst("php"), "\n";
echo str_replace("بد", "خوب", "روز بد"), "\n";
echo substr("abcdef", 1, 3), " ", strpos("hello", "l"), "\n";
