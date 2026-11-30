<?php
function page_start(string $title): void { ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | یادداشت‌ها</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <strong>یادداشت‌ها</strong>
  <?php if (user_id() !== null): ?>
    <nav>
      <a href="index.php">فهرست</a>
      <a href="note_form.php">یادداشت تازه</a>
      <form method="post" action="logout.php">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <button class="link">خروج</button>
      </form>
    </nav>
  <?php endif; ?>
</header>
<main>
<?php if ($m = flash()): ?><p class="flash"><?= e($m) ?></p><?php endif; ?>
<?php }

function page_end(): void { ?>
</main>
</body>
</html>
<?php }
