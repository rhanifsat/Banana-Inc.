<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

// Ambil order yang statusnya pending atau shipped (sedang berjalan)
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status IN ('pending', 'shipped') ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();

// Ambil detail item dan gambar utama untuk setiap pesanan
foreach ($orders as $key => $order) {
    $stmtItems = $pdo->prepare("
        SELECT oi.*, p.name, p.category,
        (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order['id']]);
    $orders[$key]['items'] = $stmtItems->fetchAll();
}

require_once '../../includes/header.php';
?>

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="flex items-center mb-8">
        <a href="../index.php" class="text-blue-600 hover:text-blue-800 font-medium mr-4">← Dashboard</a>
        <h1 class="text-3xl font-bold text-gray-900">Kelola Pesanan Berjalan</h1>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID Order</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Item Pesanan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total Nominal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                <?php foreach($orders as $order): ?>
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900 font-bold">#<?= $order['id'] ?></td>
                    <td class="px-6 py-4 text-sm text-gray-500"><?= htmlspecialchars($order['username']) ?></td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex flex-col gap-2">
                            <?php foreach($order['items'] as $item): ?>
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
                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php if($order['status'] == 'pending'): ?>
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Pending</span>
                        <?php else: ?>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Dikirim</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-right space-x-2">
                        <?php if($order['status'] == 'pending'): ?>
                            <form action="process.php" method="POST" class="inline">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="action" value="ship">
                                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-blue-700">Kirim Barang</button>
                            </form>
                            <!-- Tombol Trigger Modal Batal -->
                            <button onclick="openCancelModal(<?= $order['id'] ?>)" class="bg-red-50 text-red-600 px-3 py-1 rounded text-xs font-bold hover:bg-red-100 border border-red-200">Batalkan</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($orders)): ?>
                    <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">Tidak ada pesanan berjalan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Pembatalan -->
<div id="cancelModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Batalkan Pesanan</h3>
        <form action="process.php" method="POST">
            <input type="hidden" name="order_id" id="cancel_order_id">
            <input type="hidden" name="action" value="cancel">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pembatalan</label>
                <textarea name="cancel_reason" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500" placeholder="Contoh: Stok barang di gudang rusak..."></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeCancelModal()" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-xl">Tutup</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 rounded-xl font-semibold">Proses Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCancelModal(id) {
        document.getElementById('cancel_order_id').value = id;
        document.getElementById('cancelModal').classList.remove('hidden');
    }
    function closeCancelModal() {
        document.getElementById('cancelModal').classList.add('hidden');
    }
</script>

<?php require_once '../../includes/footer.php'; ?>