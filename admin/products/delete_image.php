<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$product_id = intval($_GET['product_id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE id = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch();

    if ($image) {
        $filePath = '../../assets/images/products/' . $image['image_path'];
        if (file_exists($filePath)) {
            unlink($filePath); // Hapus dari folder server
        }
        
        // Hapus record dari database
        $pdo->prepare("DELETE FROM product_images WHERE id = ?")->execute([$id]);
    }
}

// Kembalikan ke halaman edit produk
header("Location: edit.php?id=" . $product_id);
exit;
?>