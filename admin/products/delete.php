<?php
require_once '../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI: Hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmtImg = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
    $stmtImg->execute([$id]);
    foreach($stmtImg->fetchAll() as $img) {
        $filePath = '../../assets/images/products/' . $img['image_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Hapus Produk (Otomatis menghapus relasi di DB karena ON DELETE CASCADE)
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../index.php");
exit;
?>