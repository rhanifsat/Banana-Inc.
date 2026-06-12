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

// Ambil daftar pesanan user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

// Ambil detail item dan gambar utama untuk setiap pesanan
foreach ($orders as $key => $order) {
    // Menggunakan urutan is_primary dan sort_order terbaru
    $stmtItems = $pdo->prepare("
        SELECT oi.*, p.name, p.category,
        (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC, sort_order ASC, id ASC LIMIT 1) as main_image
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order['id']]);
    $orders[$key]['items'] = $stmtItems->fetchAll();
}

require_once '../includes/header.php';
?>

<div class="max-w-5xl mx-auto py-10 px-4 min-h-[70vh]">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Pesanan Saya</h1>

    <?php if(empty($orders)): ?>
        <div class="bg-white p-12 text-center rounded-3xl shadow-sm border border-gray-100 max-w-2xl mx-auto">
            <div class="text-6xl mb-4">📦</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Belum ada pesanan</h2>
            <p class="text-gray-500 mb-6">Anda belum pernah melakukan transaksi. Ayo mulai belanja!</p>
            <a href="../index.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium hover:bg-blue-700 transition">Belanja Sekarang</a>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach($orders as $order): ?>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8 hover:shadow-md transition">
                    
                    <!-- Header Pesanan -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 pb-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Tanggal Transaksi: <span class="font-bold text-gray-900"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span></p>
                            <p class="text-sm text-gray-500">Order ID: <span class="font-bold text-blue-600">#<?= $order['id'] ?></span></p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <?php 
                                $statusBadge = [
                                    'pending' => '<span class="bg-yellow-100 text-yellow-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide">Menunggu Dikirim</span>',
                                    'shipped' => '<span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide">Sedang Dikirim</span>',
                                    'delivered' => '<span class="bg-green-100 text-green-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide">Selesai (Diterima)</span>',
                                    'cancelled' => '<span class="bg-red-100 text-red-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide">Dibatalkan</span>'
                                ];
                                echo $statusBadge[$order['status']];
                            ?>
                        </div>
                    </div>
                    
                    <!-- Daftar Item Pesanan -->
                    <div class="space-y-5 mb-6">
                        <?php foreach($order['items'] as $item): ?>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <?php if(!empty($item['main_image'])): ?>
                                    <img src="../assets/images/products/<?= $item['main_image'] ?>" class="w-16 h-16 rounded-xl object-cover border border-gray-100 mr-4 shadow-sm">
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-2xl mr-4 shadow-sm">
                                        <?php 
                                            if($item['category'] == 'Smartphone') echo '📱';
                                            elseif($item['category'] == 'Tablet') echo '📟';
                                            elseif($item['category'] == 'Laptop') echo '💻';
                                            elseif($item['category'] == 'Smartwatch') echo '⌚';
                                            else echo '🎧';
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <p class="font-bold text-gray-900 text-lg"><?= htmlspecialchars($item['name']) ?></p>
                                    <p class="text-sm text-gray-500 font-medium"><?= $item['qty'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                            <div class="text-right hidden sm:block">
                                <p class="font-extrabold text-gray-900">Rp <?= number_format($item['qty'] * $item['price'], 0, ',', '.') ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Footer Pesanan & Aksi -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-6 border-t border-gray-100 mt-4">
                        <div class="mb-4 sm:mb-0">
                            <p class="text-sm text-gray-500 uppercase font-bold tracking-wide">Total Belanja</p>
                            <p class="text-2xl font-black text-gray-900">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                        </div>
                        
                        <div class="w-full sm:w-auto flex space-x-3">
                            <!-- Tombol Aksi Berdasarkan Status -->
                            <?php if($order['status'] == 'pending'): ?>
                                <button type="button" disabled class="w-full sm:w-auto bg-gray-100 text-gray-400 px-6 py-3 rounded-xl text-sm font-bold cursor-not-allowed">Menunggu Resi</button>
                            <?php elseif($order['status'] == 'shipped'): ?>
                                <form action="action.php" method="POST" class="w-full sm:w-auto" id="form-receive-<?= $order['id'] ?>">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <input type="hidden" name="action" value="complete_order">
                                    <!-- Memicu Pop Up Modal, bukan langsung submit -->
                                    <button type="button" onclick="openReceiveModal(<?= $order['id'] ?>)" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl text-sm font-bold transition shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                                        📦 Pesanan Diterima
                                    </button>
                                </form>
                            <?php elseif($order['status'] == 'delivered'): ?>
                                <a href="../index.php" class="w-full sm:w-auto bg-green-50 text-green-700 px-8 py-3 rounded-xl text-sm font-bold hover:bg-green-100 transition text-center flex items-center justify-center gap-2">
                                    ⭐ Beli Lagi
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Pop-Up Konfirmasi Pesanan Diterima -->
<div id="receiveModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 transform transition-all scale-100">
        <div class="text-center mb-6">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-5 text-green-600 text-4xl shadow-inner">
                📦
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2 tracking-tight">Pesanan Diterima?</h3>
            <p class="text-gray-500 text-sm leading-relaxed">Apakah Anda yakin pesanan ini telah sampai dengan aman dan isinya sesuai? <br><br><span class="font-bold text-red-500">Peringatan:</span> Tindakan ini akan menyelesaikan pesanan dan pembayaran akan diteruskan. Ini tidak dapat dibatalkan.</p>
        </div>
        <div class="flex flex-col sm:flex-row justify-center gap-3 mt-8">
            <button onclick="closeReceiveModal()" class="px-6 py-3.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-2xl font-bold transition w-full sm:w-1/2">
                Belum
            </button>
            <button id="confirmReceiveBtn" class="px-6 py-3.5 bg-green-600 hover:bg-green-700 text-white rounded-2xl font-bold transition shadow-lg shadow-green-200 w-full sm:w-1/2 flex justify-center items-center gap-2">
                Ya, Selesai
            </button>
        </div>
    </div>
</div>

<script>
    let currentOrderIdToReceive = null;

    function openReceiveModal(orderId) {
        currentOrderIdToReceive = orderId;
        const modal = document.getElementById('receiveModal');
        modal.classList.remove('hidden');
        // Sedikit animasi fade in tambahan
        modal.style.opacity = '0';
        setTimeout(() => { modal.style.opacity = '1'; }, 10);
    }

    function closeReceiveModal() {
        currentOrderIdToReceive = null;
        const modal = document.getElementById('receiveModal');
        modal.style.opacity = '0';
        setTimeout(() => { modal.classList.add('hidden'); }, 300); // Sesuaikan dengan durasi transisi
    }

    document.getElementById('confirmReceiveBtn').addEventListener('click', function() {
        if (currentOrderIdToReceive) {
            // Ubah tombol menjadi status loading agar user tahu sedang diproses
            this.innerHTML = '<span class="animate-pulse">Memproses...</span>';
            this.classList.remove('hover:bg-green-700');
            this.classList.add('opacity-80', 'cursor-not-allowed');
            this.disabled = true;
            
            // Nonaktifkan juga tombol batal agar tidak error
            this.previousElementSibling.disabled = true;

            // Eksekusi form
            document.getElementById('form-receive-' + currentOrderIdToReceive).submit();
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>