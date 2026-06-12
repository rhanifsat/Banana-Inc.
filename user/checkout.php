<?php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi agar hanya user yang bisa mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$success = false;

$stmt = $pdo->prepare("SELECT primary_address, alternate_address, phone FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$hasPrimary = !empty(trim($user['primary_address'] ?? ''));
$hasAlternate = !empty(trim($user['alternate_address'] ?? ''));
$hasAnyAddress = $hasPrimary || $hasAlternate;

$stmt = $pdo->prepare("
    SELECT c.product_id, c.qty, p.name, p.price, p.stock, p.category,
    (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image
    FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$totalAmount = 0;
foreach ($cartItems as $item) {
    $totalAmount += ($item['price'] * $item['qty']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cartItems) && $hasAnyAddress) {
    $address = trim($_POST['address'] ?? '');
    
    if ($address !== '') {
        try {
            $pdo->beginTransaction();
            
            // Buat Order di tabel orders
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$userId, $totalAmount, $address]);
            $orderId = $pdo->lastInsertId();
            
            // Pindahkan Item ke Order Items & Kurangi Stok
            foreach ($cartItems as $item) {
                // Pastikan stok tidak minus (opsional, tapi disarankan)
                if ($item['stock'] >= $item['qty']) {
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$orderId, $item['product_id'], $item['qty'], $item['price']]);
                    
                    $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                    $stmt->execute([$item['qty'], $item['product_id']]);
                } else {
                    throw new Exception("Stok produk " . $item['name'] . " tidak mencukupi.");
                }
            }
            
            // Kosongkan Keranjang
            $stmt = $pdo->prepare("DELETE FROM carts WHERE user_id = ?");
            $stmt->execute([$userId]);
            
            $pdo->commit();
            $success = true;
            $cartItems = []; // Kosongkan agar tidak dirender lagi
        } catch (Exception $e) {
            $pdo->rollBack();
            die("Terjadi kesalahan sistem: " . $e->getMessage());
        }
    }
}

require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto py-10 px-4">
    <?php if($success): ?>
        <!-- Tampilan Jika Berhasil Checkout -->
        <div class="bg-white p-12 text-center rounded-3xl shadow-sm border border-gray-100 max-w-2xl mx-auto">
            <div class="text-6xl mb-4 text-green-500">🎉</div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat!</h1>
            <p class="text-gray-500 mb-8">Terima kasih telah berbelanja di Banana Inc. Pesanan Anda sedang kami proses.</p>
            <a href="dashboard.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium hover:bg-blue-700 transition">Lihat Pesanan Saya</a>
        </div>
    <?php else: ?>
        <!-- Tampilan Halaman Checkout -->
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout Pesanan</h1>
        
        <form method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Kiri: Alamat -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold mb-6 text-gray-900 flex items-center gap-2">
                        <span>📍</span> Informasi Pengiriman
                    </h2>
                    
                    <?php if(!$hasAnyAddress): ?>
                        <!-- Peringatan Alamat Kosong -->
                        <div class="p-6 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                            <div class="flex items-start gap-4">
                                <div class="text-3xl">⚠️</div>
                                <div>
                                    <p class="font-bold text-lg mb-2">Alamat belum diatur!</p>
                                    <p class="mb-4 text-red-600/80">Anda wajib menyimpan minimal 1 alamat (Utama/Alternatif) di profil sebelum dapat melanjutkan pesanan ini.</p>
                                    <a href="dashboard.php" class="inline-block bg-red-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-red-700 transition shadow-sm">
                                        Atur Alamat Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Opsi Radio Button Alamat -->
                        <div class="space-y-4">
                            <?php if($hasPrimary): ?>
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="address" value="<?= htmlspecialchars($user['primary_address']) ?>" class="peer sr-only" required checked>
                                <div class="p-5 rounded-xl border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:bg-gray-50 transition">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-base font-bold text-gray-900">Alamat Utama</span>
                                            <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs font-bold rounded">Default</span>
                                        </div>
                                        <svg class="hidden peer-checked:block w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                    <span class="block text-sm text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($user['primary_address'])) ?></span>
                                </div>
                            </label>
                            <?php endif; ?>

                            <?php if($hasAlternate): ?>
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="address" value="<?= htmlspecialchars($user['alternate_address']) ?>" class="peer sr-only" required <?= !$hasPrimary ? 'checked' : '' ?>>
                                <div class="p-5 rounded-xl border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:bg-gray-50 transition">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-base font-bold text-gray-900">Alamat Alternatif</span>
                                        <svg class="hidden peer-checked:block w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                    <span class="block text-sm text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($user['alternate_address'])) ?></span>
                                </div>
                            </label>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-6 pt-6 border-t border-gray-100 flex items-center gap-3 text-sm text-gray-600">
                        <span class="font-bold">📱 Nomor Kontak:</span> 
                        <?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<span class="text-red-500 italic">Belum diatur</span>' ?>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-20">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Ringkasan Pesanan</h3>
                    
                    <div class="space-y-4 mb-6">
                        <?php foreach($cartItems as $item): ?>
                        <div class="flex justify-between items-center text-sm">
                            <div class="flex items-center">
                                <?php if(!empty($item['main_image'])): ?>
                                    <img src="../assets/images/products/<?= $item['main_image'] ?>" class="w-12 h-12 rounded-lg object-cover border border-gray-100 mr-3">
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center text-xl mr-3">
                                        <?php 
                                            if($item['category'] == 'Smartphone') echo '📱';
                                            elseif($item['category'] == 'Tablet') echo '📟';
                                            elseif($item['category'] == 'Laptop') echo '💻';
                                            elseif($item['category'] == 'Smartwatch') echo '⌚';
                                            else echo '🎧';
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <span class="text-gray-600 pr-4"><?= htmlspecialchars($item['name']) ?> <span class="font-bold text-gray-900">x<?= $item['qty'] ?></span></span>
                            </div>
                            <span class="font-bold text-gray-900 whitespace-nowrap">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-4 space-y-3 mb-6">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Biaya Pengiriman</span>
                            <span class="text-green-600 font-bold">Gratis</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-gray-900 pt-2">
                            <span>Total</span>
                            <span>Rp <?= number_format($totalAmount, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <!-- Kondisi Tombol: Aktif jika alamat ada, Abu-abu jika alamat tidak ada -->
                    <?php if($hasAnyAddress): ?>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-bold text-lg transition shadow-md shadow-blue-200 flex justify-center items-center gap-2">
                            🔒 Buat Pesanan
                        </button>
                        <p class="text-xs text-gray-400 text-center mt-4">Dengan menekan tombol ini, Anda menyetujui Syarat & Ketentuan kami.</p>
                    <?php else: ?>
                        <button type="button" disabled class="w-full bg-gray-200 text-gray-500 cursor-not-allowed py-4 rounded-xl font-bold text-lg border border-gray-300">
                            Alamat Belum Lengkap
                        </button>
                        <p class="text-xs text-red-500 font-medium text-center mt-4">Mohon isi alamat Anda terlebih dahulu sebelum membayar.</p>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>