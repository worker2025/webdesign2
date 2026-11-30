<?php 
$log = sys_get_temp_dir() . '/app_demo.log';
@unlink($log);
ini_set('display_errors', '0');          // کاربر نمی‌بیند
ini_set('log_errors', '1');              // ولی در فایل ثبت می‌شود
ini_set('error_log', $log);
echo $x;                                 // هشدار: متغیر تعریف‌نشده
echo "روی صفحه چیزی نمایش داده نشد.\n";
echo "محتوای گزارش:\n";
echo preg_replace('/^\[[^\]]+\] /m', '', str_replace(__DIR__ . '/', '', trim(file_get_contents($log)))), "\n";
