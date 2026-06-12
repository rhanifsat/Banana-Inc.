<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../index.php");
    exit;
}

$orderId = $_POST['order_id'];
$action = $_POST['action'];

if ($action === 'ship') {
    $stmt = $pdo->prepare("UPDATE orders SET status = 'shipped' WHERE id = ? AND status = 'pending'");
    $stmt->execute([$orderId]);

} elseif ($action === 'cancel') {
    $reason = trim($_POST['cancel_reason'] ?? 'Dibatalkan oleh Admin');
    
    // Pastikan order masih pending
    $stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if ($order && $order['status'] === 'pending') {
        try {
            $pdo->beginTransaction();
            
            // Kembalikan Stok ke Database
            $items = $pdo->prepare("SELECT product_id, qty FROM order_items WHERE order_id = ?");
            $items->execute([$orderId]);
            $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            
            foreach ($items->fetchAll() as $item) {
                $stmtUpdateStock->execute([$item['qty'], $item['product_id']]);
            }
            
            // Ubah status dan simpan alasan
            $stmtUpdateOrder = $pdo->prepare("UPDATE orders SET status = 'cancelled', cancel_reason = ? WHERE id = ?");
            $stmtUpdateOrder->execute([$reason, $orderId]);
            
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
}

header("Location: index.php");
exit;
?>