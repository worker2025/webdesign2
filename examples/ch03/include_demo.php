<?php 
require __DIR__ . "/lib.php";       // اگر فایل نباشد، برنامه متوقف می‌شود
echo greet("علی"), " به ", SITE_NAME, " خوش آمدید\n";
var_dump((include __DIR__ . "/nothing.php") === false);   // include فقط هشدار می‌دهد
echo "ادامه می‌یابد\n";
