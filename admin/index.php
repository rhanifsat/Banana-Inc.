<?php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI: Tendang jika belum login atau bukan admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data produk berserta gambar utamanya
$stmt = $pdo->query("
    SELECT p.*, 
    (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image 
    FROM products p ORDER BY id DESC
");
$products = $stmt->fetchAll();
$totalProduk = count($products);
$totalStok = array_sum(array_column($products, 'stock'));

require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Admin</h1>
        <div class="flex flex-wrap gap-3">
            <a href="orders/index.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm flex items-center gap-2">
                📦 Kelola Pesanan
            </a>
            <a href="sales/index.php" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm flex items-center gap-2">
                📈 Histori Penjualan
            </a>
            <a href="products/create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm flex items-center gap-2">
                + Tambah Produk
            </a>
        </div>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Produk</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?= $totalProduk ?></p>
            </div>
            <div class="text-3xl bg-blue-50 p-4 rounded-xl">📱</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Stok Tersedia</p>
                <p class="text-4xl font-bold text-gray-900 mt-2"><?= $totalStok ?> Unit</p>
            </div>
            <div class="text-3xl bg-green-50 p-4 rounded-xl">📦</div>
        </div>
    </div>

    <!-- Tabel Produk MySQL -->
    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-white">
            <h3 class="text-lg font-bold text-gray-900">Manajemen Katalog</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Stok</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php foreach($products as $p): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">#<?= $p['id'] ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <?php if(!empty($p['main_image'])): ?>
                                    <img src="../assets/images/products/<?= $p['main_image'] ?>" class="w-10 h-10 rounded-lg object-cover border border-gray-200 mr-3">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-lg mr-3">
                                        <?php 
                                            if($p['category'] == 'Smartphone') echo '📱';
                                            elseif($p['category'] == 'Tablet') echo '📟';
                                            elseif($p['category'] == 'Laptop') echo '💻';
                                            elseif($p['category'] == 'Smartwatch') echo '⌚';
                                            else echo '🎧';
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <span class="text-sm font-bold text-gray-900"><?= htmlspecialchars($p['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?= htmlspecialchars($p['category']) ?></td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?= $p['stock'] ?> unit</td>
                        <td class="px-6 py-4 text-sm font-medium text-right space-x-2">
                            <a href="products/edit.php?id=<?= $p['id'] ?>" class="text-orange-500 hover:text-orange-700 font-semibold">Edit</a>
                            <button onclick="openDeleteModal(<?= $p['id'] ?>, '<?= htmlspecialchars($p['name'], ENT_QUOTES) ?>')" class="text-red-500 hover:text-red-700 font-semibold">Hapus</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Penghapusan Kustom -->
<div id="deleteModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm animate-fade-in">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all scale-100">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4 text-red-600 text-2xl">⚠️</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-500 mb-6">Apakah Anda yakin ingin menghapus produk <span id="delete_product_name" class="font-bold text-gray-900"></span>? Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <div class="flex justify-end space-x-3">
            <button onclick="closeDeleteModal()" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-xl text-sm font-medium transition">Batal</button>
            <a id="delete_confirm_btn" href="#" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium transition">Hapus Permanen</a>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id, name) {
        document.getElementById('delete_product_name').innerText = name;
        document.getElementById('delete_confirm_btn').href = 'products/delete.php?id=' + id;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>

<?php require_once '../includes/footer.php'; ?>