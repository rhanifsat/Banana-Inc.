<?php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI: Hanya User (pembeli) yang boleh masuk ke sini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    // Jika admin mengakses ini, lemparkan ke panel admin
    if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../auth/login.php");
    }
    exit;
}

$userId = $_SESSION['user_id'];
$success = '';

// Proses Update Profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $phone = trim($_POST['phone'] ?? '');
    $primaryAddress = trim($_POST['primary_address'] ?? '');
    $alternateAddress = trim($_POST['alternate_address'] ?? '');

    $stmt = $pdo->prepare("UPDATE users SET phone = ?, primary_address = ?, alternate_address = ? WHERE id = ?");
    $stmt->execute([$phone, $primaryAddress, $alternateAddress, $userId]);
    $success = "Profil dan alamat berhasil diperbarui!";
}

// Ambil data user terbaru
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

require_once '../includes/header.php';
?>

<div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <!-- Banner Profile -->
        <div class="bg-blue-600 px-8 py-10 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-bold">Halo, <?= htmlspecialchars($user['full_name'] ?? $_SESSION['username']) ?>! 👋</h1>
                <p class="mt-2 text-blue-100">Selamat datang di akun Banana Inc. milik Anda.</p>
                <p class="mt-1 text-sm text-blue-200"><?= htmlspecialchars($user['email'] ?? 'Email belum diatur') ?></p>
            </div>
        </div>
        
        <!-- Menu Navigasi Bawah -->
        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Menu Cepat</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <a href="orders.php" class="bg-white block p-6 rounded-xl border border-gray-200 hover:border-blue-500 hover:shadow-md transition">
                    <div class="text-3xl mb-3">📦</div>
                    <h3 class="font-bold text-gray-900">Pesanan Saya</h3>
                    <p class="text-sm text-gray-500 mt-1">Lacak dan lihat riwayat pembelian produk Anda.</p>
                </a>
                
                <a href="wishlist.php" class="bg-white block p-6 rounded-xl border border-gray-200 hover:border-blue-500 hover:shadow-md transition">
                    <div class="text-3xl mb-3">❤️</div>
                    <h3 class="font-bold text-gray-900">Wishlist</h3>
                    <p class="text-sm text-gray-500 mt-1">Lihat produk favorit yang ingin Anda beli nanti.</p>
                </a>
                
                <a href="cart.php" class="bg-white block p-6 rounded-xl border border-gray-200 hover:border-blue-500 hover:shadow-md transition">
                    <div class="text-3xl mb-3">🛒</div>
                    <h3 class="font-bold text-gray-900">Keranjang</h3>
                    <p class="text-sm text-gray-500 mt-1">Lanjutkan pembayaran untuk produk pilihan Anda.</p>
                </a>

            </div>
        </div>

        <!-- Form Pengaturan Profil & Alamat -->
        <div class="p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Pengaturan Profil & Alamat</h2>
            
            <?php if($success): ?>
                <div class="bg-green-50 text-green-600 p-4 rounded-xl text-sm font-medium mb-6"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <input type="hidden" name="update_profile" value="1">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP (WhatsApp)</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Contoh: 081234567890">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman Utama</label>
                        <textarea name="primary_address" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Tuliskan alamat lengkap..."><?= htmlspecialchars($user['primary_address'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Alternatif (Opsional)</label>
                        <textarea name="alternate_address" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Alamat kantor atau kerabat..."><?= htmlspecialchars($user['alternate_address'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-medium transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>