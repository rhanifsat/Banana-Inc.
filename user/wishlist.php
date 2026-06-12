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
    SELECT w.id as wishlist_id, p.*, 
    (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image 
    FROM wishlists w 
    JOIN products p ON w.product_id = p.id 
    WHERE w.user_id = ?
");
$stmt->execute([$userId]);
$wishlistItems = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto py-10 px-4 min-h-[70vh]">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Wishlist Saya</h1>

    <?php if(empty($wishlistItems)): ?>
        <div class="bg-white p-12 text-center rounded-3xl shadow-sm border border-gray-100 max-w-2xl mx-auto">
            <div class="text-6xl mb-4">❤️</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Wishlist masih kosong</h2>
            <p class="text-gray-500 mb-6">Simpan produk impian Anda di sini untuk dibeli nanti.</p>
            <a href="../index.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium hover:bg-blue-700 transition">Lihat Produk</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach($wishlistItems as $item): ?>
                <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 text-center hover:shadow-xl transition duration-300 flex flex-col group">
                    <!-- Area Gambar / Ikon 1:1 -->
                    <?php if(!empty($item['main_image'])): ?>
                        <div class="w-full aspect-square bg-gray-50 rounded-2xl mb-5 overflow-hidden border border-gray-100 relative">
                            <img src="../assets/images/products/<?= $item['main_image'] ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500" alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>
                    <?php else: ?>
                        <div class="w-full aspect-square bg-gray-50 rounded-2xl mb-5 flex items-center justify-center text-7xl border border-gray-100 transform group-hover:scale-105 transition duration-500">
                            <?php 
                                if($item['category'] == 'Smartphone') echo '📱';
                                elseif($item['category'] == 'Tablet') echo '📟';
                                elseif($item['category'] == 'Laptop') echo '💻';
                                elseif($item['category'] == 'Smartwatch') echo '⌚';
                                else echo '🎧';
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="flex-grow flex flex-col justify-end">
                        <h3 class="text-lg font-bold mb-1 line-clamp-1 text-gray-900"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="text-xl font-extrabold text-blue-600 mb-5">Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                        
                        <div class="flex space-x-2">
                            <form action="action.php" method="POST" class="w-1/3">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="action" value="remove_wishlist">
                                <button type="submit" class="w-full bg-rose-50 text-rose-600 py-2.5 rounded-xl font-bold hover:bg-rose-100 transition text-sm">Hapus</button>
                            </form>
                            
                            <?php if($item['stock'] > 0): ?>
                                <form action="action.php" method="POST" class="w-2/3">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="action" value="buy_now">
                                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-md shadow-blue-200">Beli</button>
                                </form>
                            <?php else: ?>
                                <button type="button" disabled class="w-2/3 bg-gray-200 text-gray-400 py-2.5 rounded-xl text-sm font-bold cursor-not-allowed">Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>