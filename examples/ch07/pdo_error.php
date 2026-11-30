<?php 
require __DIR__ . '/db.php';
try {
    db()->query("SELECT * FROM prodcts");     // غلط املایی
} catch (PDOException $e) {
    echo "خطای پایگاه داده: ", $e->getMessage(), "\n";
}
