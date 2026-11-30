<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8"><title>htmx</title>
  <script src="libs/htmx.min.js"></script>
  <style>body{font-family:Vazirmatn,sans-serif;margin:16px} input{font:inherit;padding:4px}</style>
</head>
<body>
  <input name="q" placeholder="جست‌وجو"
         hx-get="frag_menu.php" hx-trigger="input changed delay:250ms" hx-target="#list">
  <ul id="list" hx-get="frag_menu.php" hx-trigger="load"></ul>
</body>
</html>
