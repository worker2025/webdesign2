<?php 
$p = parse_url("https://shop.example.ir:8443/books/web.php?id=12&lang=fa#reviews");
foreach (['scheme', 'host', 'port', 'path', 'query'] as $k) {
    echo "$k = {$p[$k]}\n";
}
echo "localhost → ", gethostbyname("localhost"), "\n";   // از فایل hosts رایانه
