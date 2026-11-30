<?php 
$env = getenv('APP_ENV') ?: 'development';

$config = match ($env) {
    'production' => ['display_errors' => false, 'db_name' => 'cafe_prod'],
    default      => ['display_errors' => true,  'db_name' => 'cafe'],
};
ini_set('display_errors', $config['display_errors'] ? '1' : '0');

echo "محیط: $env\n";
echo "نمایش خطا: ", $config['display_errors'] ? "روشن" : "خاموش", "\n";
echo "نام پایگاه: {$config['db_name']}\n";
