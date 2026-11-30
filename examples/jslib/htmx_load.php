<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8"><title>htmx</title>
  <script src="libs/htmx.min.js"></script>
  <style>body{font-family:Vazirmatn,sans-serif;margin:16px} button{font:inherit;padding:4px 14px}</style>
</head>
<body>
  <button hx-get="frag_menu.php" hx-target="#list" hx-swap="innerHTML">نمایش منو</button>
  <ul id="list"></ul>
</body>
</html>
