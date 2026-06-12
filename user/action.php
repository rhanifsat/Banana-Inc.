<?php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$productId = intval($_POST['product_id'] ?? 0);
$orderId = intval($_POST['order_id'] ?? 0); // Menambahkan penangkapan order_id

// 1. Logika Update Status Pesanan (Pesanan Diterima)
if ($action === 'complete_order' && $orderId > 0) {
    // Pastikan order ini memang milik user yang sedang login untuk keamanan
    $stmt = $pdo->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND user_id = ? AND status = 'shipped'");
    $stmt->execute([$orderId, $userId]);
    
    header("Location: orders.php?status=success");
    exit;
}

// 2. Logika Keranjang & Wishlist
if ($productId > 0) {
    if ($action === 'add_cart' || $action === 'buy_now') {
        $stmt = $pdo->prepare("SELECT id, qty FROM carts WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $cartItem = $stmt->fetch();

        if ($cartItem) {
            $pdo->prepare("UPDATE carts SET qty = qty + 1 WHERE id = ?")->execute([$cartItem['id']]);
        } else {
            $pdo->prepare("INSERT INTO carts (user_id, product_id, qty) VALUES (?, ?, 1)")->execute([$userId, $productId]);
        }
        
        if ($action === 'buy_now') {
            header("Location: checkout.php");
        } else {
            header("Location: cart.php");
        }
        exit;
    }
    
    if ($action === 'add_wishlist') {
        $stmt = $pdo->prepare("SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        if (!$stmt->fetch()) {
            $pdo->prepare("INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)")->execute([$userId, $productId]);
        }
        header("Location: wishlist.php");
        exit;
    }
    
    if ($action === 'remove_cart') {
        $pdo->prepare("DELETE FROM carts WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
        header("Location: cart.php");
        exit;
    }

    if ($action === 'remove_wishlist') {
        $pdo->prepare("DELETE FROM wishlists WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
        header("Location: wishlist.php");
        exit;
    }
}

header("Location: dashboard.php");
exit;
?>