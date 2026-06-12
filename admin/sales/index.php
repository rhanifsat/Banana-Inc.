<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

// Ambil HANYA order yang statusnya delivered (selesai)
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = 'delivered' ORDER BY o.created_at DESC");
$sales = $stmt->fetchAll();

// Ambil detail item dan gambar utama untuk setiap pesanan
foreach ($sales as $key => $sale) {
    $stmtItems = $pdo->prepare("
        SELECT oi.*, p.name, p.category,
        (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$sale['id']]);
    $sales[$key]['items'] = $stmtItems->fetchAll();
}

// Hitung Total Pendapatan Bersih
$totalRevenue = array_sum(array_column($sales, 'total_amount'));

require_once '../../includes/header.php';
?>

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center">
            <a href="../index.php" class="text-blue-600 hover:text-blue-800 font-medium mr-4">← Dashboard</a>
            <h1 class="text-3xl font-bold text-gray-900">Histori Penjualan</h1>
        </div>
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded-xl border border-green-200 shadow-sm">
            <span class="text-sm font-medium block">Total Pendapatan Sukses</span>
            <span class="text-xl font-bold">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></span>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Rekap Transaksi Selesai (Permanen)</h3>
            <span class="text-xs text-gray-400">Data ini tidak dapat diubah</span>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-white">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Selesai</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID Order</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Item Terjual</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total Masuk</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                <?php foreach($sales as $sale): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500"><?= date('d M Y', strtotime($sale['created_at'])) ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-bold">#<?= $sale['id'] ?></td>
                    <td class="px-6 py-4 text-sm text-gray-500"><?= htmlspecialchars($sale['username']) ?></td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex flex-col gap-2">
                            <?php foreach($sale['items'] as $item): ?>
                                <div class="flex items-center">
                                    <?php if(!empty($item['main_image'])): ?>
                                        <img src="../../assets/images/products/<?= $item['main_image'] ?>" class="w-8 h-8 rounded-md object-cover border border-gray-200 mr-2">
                                    <?php else: ?>
                                        <div class="w-8 h-8 rounded-md bg-gray-50 border border-gray-200 flex items-center justify-center text-sm mr-2">
                                            <?php 
                                                if($item['category'] == 'Smartphone') echo '📱';
                                                elseif($item['category'] == 'Tablet') echo '📟';
                                                elseif($item['category'] == 'Laptop') echo '💻';
                                                elseif($item['category'] == 'Smartwatch') echo '⌚';
                                                else echo '🎧';
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="text-gray-700 text-xs"><?= htmlspecialchars($item['name']) ?> (x<?= $item['qty'] ?>)</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">Rp <?= number_format($sale['total_amount'], 0, ',', '.') ?></td>
                    <td class="px-6 py-4 text-sm text-right">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">Sukses</span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($sales)): ?>
                    <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada transaksi yang selesai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>