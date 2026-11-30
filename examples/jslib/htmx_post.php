<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8"><title>htmx</title>
  <script src="libs/htmx.min.js"></script>
  <style>body{font-family:Vazirmatn,sans-serif;margin:16px} input,button{font:inherit;padding:4px} .err{color:#b3261e} .ok{color:#1f6a40}</style>
</head>
<body>
  <form hx-post="frag_add.php" hx-target="#msg">
    <input name="name" placeholder="نام محصول"> <button>افزودن</button>
  </form>
  <div id="msg"></div>
</body>
</html>
