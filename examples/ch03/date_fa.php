<?php 
var_dump(extension_loaded("intl"));
$ts = mktime(12, 0, 0, 11, 4, 2026);                      // ۴ نوامبر ۲۰۲۶
$f = new IntlDateFormatter("fa_IR@calendar=persian", IntlDateFormatter::MEDIUM, IntlDateFormatter::NONE, "Asia/Tehran", IntlDateFormatter::TRADITIONAL, "yyyy/MM/dd");
echo $f->format($ts), "\n";
$long = new IntlDateFormatter("fa_IR@calendar=persian", IntlDateFormatter::FULL, IntlDateFormatter::NONE, "Asia/Tehran", IntlDateFormatter::TRADITIONAL);
echo $long->format($ts), "\n";
$n = new NumberFormatter("fa_IR", NumberFormatter::DECIMAL);
echo $n->format(1234567), "\n";
echo number_format(1234567), "\n";
