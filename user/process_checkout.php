<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$address = $_POST['address_type'] ?? '';

if (empty($address)) {
    die("Alamat belum dipilih!");
}

try {
    // Memulai Transaksi Database (Mencegah data corrupt jika ada error di tengah proses)
    $pdo->beginTransaction();

    // 1. Ambil isi keranjang
    $stmt = $pdo->prepare("SELECT c.product_id, c.qty, p.price, p.stock FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$userId]);
    $cartItems = $stmt->fetchAll();

    if (empty($cartItems)) throw new Exception("Keranjang kosong!");

    $totalAmount = 0;
    foreach ($cartItems as $item) {
        if ($item['stock'] < $item['qty']) {
            throw new Exception("Stok tidak mencukupi untuk salah satu produk.");
        }
        $totalAmount += ($item['price'] * $item['qty']);
    }

    // 2. Buat Order Baru
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
    $stmt->execute([$userId, $totalAmount]);
    $orderId = $pdo->lastInsertId();

    // 3. Pindahkan Keranjang ke Order Items & Kurangi Stok
    $stmtInsertItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
    $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($cartItems as $item) {
        // Simpan riwayat harga saat ini
        $stmtInsertItem->execute([$orderId, $item['product_id'], $item['qty'], $item['price']]);
        // Kurangi Stok Asli
        $stmtUpdateStock->execute([$item['qty'], $item['product_id']]);
    }

    // 4. Hapus isi keranjang user
    $stmtDeleteCart = $pdo->prepare("DELETE FROM carts WHERE user_id = ?");
    $stmtDeleteCart->execute([$userId]);

    // Jika semua sukses, Commit (Simpan Permanen)
    $pdo->commit();
    
    header("Location: orders.php?success=1");
    exit;

} catch (Exception $e) {
    // Jika ada gagal, kembalikan ke kondisi semula (Rollback)
    $pdo->rollBack();
    die("Terjadi kesalahan: " . $e->getMessage());
}
?>