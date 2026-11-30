<?php 
// ایدهٔ DELETE: وضعیت 204 (بدون محتوا) برای موفقیت و 404 برای ناموجود
require __DIR__ . '/db.php';
function deleteProduct(int $id): int {
    $s = db()->prepare('DELETE FROM products WHERE id = ?');
    $s->execute([$id]);
    return $s->rowCount() ? 204 : 404;
}
echo "حذف موجود: ", deleteProduct(3), "\n";
echo "حذف دوباره: ", deleteProduct(3), "\n";
