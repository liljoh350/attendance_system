<?php
require_once '../config/db.php';
requireAdmin();
$id = (int)($_GET['id'] ?? 0);
if($id){
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if($img){
        $path = __DIR__ . '/../assets/img/products/' . $img;
        if(file_exists($path)) @unlink($path);
        $pdo->prepare("UPDATE products SET image=NULL WHERE id=?")->execute([$id]);
    }
}
header('Location: /phoneshop2/admin/add_product.php?edit='.$id.'&msg=image_removed');
exit();
