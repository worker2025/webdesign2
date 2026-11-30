<?php 
$h1 = password_hash("web2-demo", PASSWORD_DEFAULT);
$h2 = password_hash("web2-demo", PASSWORD_DEFAULT);
echo "شروع با \$2y\$: ", str_starts_with($h1, '$2y$') ? "بله" : "خیر", "\n";
echo "طول: ", strlen($h1), "\n";
echo "درست: ", password_verify("web2-demo", $h1) ? "بله" : "خیر", "\n";
echo "نادرست: ", password_verify("web2-demo ", $h1) ? "بله" : "خیر", "\n";
echo "دو هش یکسان نیستند: ", $h1 !== $h2 ? "بله" : "خیر", "\n";   // نمک تصادفی
