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

$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.qty, p.*, 
    (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image 
    FROM carts c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

$totalAmount = 0;
foreach ($cartItems as $item) {
    $totalAmount += ($item['price'] * $item['qty']);
}

require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto py-10 px-4 min-h-[70vh]">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

    <!-- Empty State (Tersembunyi secara default jika ada barang) -->
    <div id="empty-cart-state" class="<?= empty($cartItems) ? '' : 'hidden' ?> bg-white p-12 text-center rounded-3xl shadow-sm border border-gray-100 max-w-2xl mx-auto transition-opacity duration-300">
        <div class="text-6xl mb-4">🛒</div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Keranjang masih kosong</h2>
        <p class="text-gray-500 mb-6">Yuk, temukan produk gadget impian Anda sekarang!</p>
        <a href="../index.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium hover:bg-blue-700 transition">Belanja Sekarang</a>
    </div>

    <!-- Filled State (Tersembunyi secara default jika keranjang kosong) -->
    <div id="filled-cart-state" class="<?= empty($cartItems) ? 'hidden' : 'grid grid-cols-1 lg:grid-cols-3 gap-8' ?>">
        <div class="lg:col-span-2 space-y-4" id="cart-items-container">
            <?php foreach($cartItems as $item): ?>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center gap-6 transition-all duration-300 transform" id="cart-item-<?= $item['id'] ?>">
                    <!-- Gambar Produk -->
                    <div class="w-24 h-24 flex-shrink-0">
                        <?php if(!empty($item['main_image'])): ?>
                            <img src="../assets/images/products/<?= $item['main_image'] ?>" class="w-full h-full object-cover rounded-xl border border-gray-100">
                        <?php else: ?>
                            <div class="w-full h-full rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-4xl">
                                <?php 
                                    if($item['category'] == 'Smartphone') echo '📱';
                                    elseif($item['category'] == 'Tablet') echo '📟';
                                    elseif($item['category'] == 'Laptop') echo '💻';
                                    elseif($item['category'] == 'Smartwatch') echo '⌚';
                                    else echo '🎧';
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Info Produk -->
                    <div class="flex-grow text-center sm:text-left">
                        <h3 class="text-lg font-bold text-gray-900 mb-1"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="text-sm text-gray-500 mb-2"><?= htmlspecialchars($item['category']) ?></p>
                        <p class="text-lg font-extrabold text-blue-600 item-price" data-price="<?= $item['price'] ?>">Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                    </div>
                    
                    <!-- Kontrol Qty -->
                    <div class="flex flex-col items-center gap-3">
                        <div class="flex items-center border border-gray-200 rounded-lg">
                            <button onclick="updateCart(<?= $item['id'] ?>, 'decrease')" class="px-3 py-1 text-gray-600 hover:bg-gray-100 rounded-l-lg transition">-</button>
                            <span class="px-4 py-1 text-sm font-bold text-gray-900 min-w-[2rem] text-center" id="qty-<?= $item['id'] ?>"><?= $item['qty'] ?></span>
                            <button onclick="updateCart(<?= $item['id'] ?>, 'increase')" class="px-3 py-1 text-gray-600 hover:bg-gray-100 rounded-r-lg transition">+</button>
                        </div>
                        <button onclick="updateCart(<?= $item['id'] ?>, 'remove')" class="text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1 transition">
                            🗑️ Hapus
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24 transition-opacity duration-300" id="cart-summary-card">
                <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-4">Ringkasan Belanja</h3>
                <div class="flex justify-between items-center mb-6 text-lg">
                    <span class="text-gray-600">Total Harga</span>
                    <span class="font-extrabold text-gray-900 transition-all duration-300" id="cart-total">Rp <?= number_format($totalAmount, 0, ',', '.') ?></span>
                </div>
                <a href="checkout.php" class="block text-center w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold text-lg transition shadow-md">
                    Beli Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<script>
async function updateCart(productId, action) {
    try {
        const itemRow = document.getElementById(`cart-item-${productId}`);
        
        // Visual feedback saat tombol ditekan
        if (action === 'remove' && itemRow) {
            itemRow.style.opacity = '0.6';
        }

        const response = await fetch('update_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId, action: action })
        });
        const data = await response.json();
        
        if (data.success) {
            if (action === 'remove') {
                if (itemRow) {
                    // Animasi mengecil dan memudar
                    itemRow.style.transform = 'scale(0.95)';
                    itemRow.style.opacity = '0';
                    
                    // Tunggu animasi CSS selesai sebelum dihapus dari DOM
                    setTimeout(() => {
                        itemRow.remove();
                        
                        // Periksa apakah masih ada barang di dalam keranjang
                        const remainingItems = document.querySelectorAll('[id^="cart-item-"]');
                        if (remainingItems.length === 0) {
                            // Sembunyikan state grid, tampilkan state kosong
                            const filledState = document.getElementById('filled-cart-state');
                            filledState.classList.add('hidden');
                            filledState.classList.remove('grid', 'grid-cols-1', 'lg:grid-cols-3', 'gap-8');
                            
                            const emptyState = document.getElementById('empty-cart-state');
                            emptyState.classList.remove('hidden');
                        }
                    }, 300); // 300ms sesuaikan dengan durasi transisi di CSS
                }
            } else {
                // Update angka kuantitas
                const qtyElement = document.getElementById(`qty-${productId}`);
                if (qtyElement) {
                    qtyElement.innerText = data.new_qty;
                    qtyElement.classList.add('scale-125', 'text-blue-600');
                    setTimeout(() => {
                        qtyElement.classList.remove('scale-125', 'text-blue-600');
                    }, 200);
                }
            }
            
            // Format dan update ulang total harga
            const formatter = new Intl.NumberFormat('id-ID');
            document.getElementById('cart-total').innerText = 'Rp ' + formatter.format(data.cart_total);
        } else {
            alert(data.message);
            if (itemRow) itemRow.style.opacity = '1'; // Kembalikan opacity jika gagal
        }
    } catch (error) {
        console.error('Error:', error);
        const itemRow = document.getElementById(`cart-item-${productId}`);
        if (itemRow) itemRow.style.opacity = '1';
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>