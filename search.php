<?php
require_once 'config/database.php';
require_once 'includes/header.php';

$keyword = trim($_GET['q'] ?? '');
$products = [];

if ($keyword !== '') {
    $sql = "SELECT p.*, 
            (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as main_image 
            FROM products p 
            WHERE p.name LIKE ? OR p.category LIKE ? ORDER BY p.id DESC";
            
    $stmt = $pdo->prepare($sql);
    $searchTerm = '%' . $keyword . '%';
    $stmt->execute([$searchTerm, $searchTerm]);
    $products = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8 min-h-[60vh]">
    <div class="mb-8">
        <a href="index.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium mb-4 inline-block">← Kembali ke Beranda</a>
        <h1 class="text-3xl font-bold text-gray-900">
            Hasil Pencarian untuk: <span class="text-blue-600">"<?= htmlspecialchars($keyword) ?>"</span>
        </h1>
        <p class="text-gray-500 mt-2">Ditemukan <?= count($products) ?> produk yang sesuai.</p>
    </div>

    <?php if (empty($products)): ?>
        <div class="bg-white p-12 text-center rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center">
            <div class="text-6xl mb-4">🕵️‍♂️</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Produk tidak ditemukan</h2>
            <p class="text-gray-500">Coba gunakan kata kunci lain seperti "Smartphone" atau "Banana".</p>
            <a href="index.php" class="mt-6 bg-blue-50 text-blue-600 px-6 py-2 rounded-full font-bold hover:bg-blue-100 transition">Lihat Semua Produk</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach($products as $product): ?>
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 text-center hover:shadow-xl transition duration-300 flex flex-col group">
                
                <?php if(!empty($product['main_image'])): ?>
                    <div class="w-full aspect-square bg-gray-50 rounded-2xl mb-5 overflow-hidden border border-gray-100 relative">
                        <img src="<?= BASE_URL ?>/assets/images/products/<?= $product['main_image'] ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                <?php else: ?>
                    <div class="w-full aspect-square bg-gray-50 rounded-2xl mb-5 flex items-center justify-center text-7xl border border-gray-100 transform group-hover:scale-105 transition duration-500">
                        <?php 
                            if($product['category'] == 'Smartphone') echo '📱';
                            elseif($product['category'] == 'Tablet') echo '📟';
                            elseif($product['category'] == 'Laptop') echo '💻';
                            elseif($product['category'] == 'Smartwatch') echo '⌚';
                            else echo '🎧';
                        ?>
                    </div>
                <?php endif; ?>
                
                <div class="flex-grow flex flex-col justify-end">
                    <?php if($product['stock'] > 0): ?>
                        <p class="text-green-500 text-xs font-bold mb-1 uppercase tracking-wider">Tersedia</p>
                    <?php else: ?>
                        <p class="text-red-500 text-xs font-bold mb-1 uppercase tracking-wider">Habis</p>
                    <?php endif; ?>
                    
                    <h3 class="text-lg font-bold mb-1 line-clamp-1 text-gray-900"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="text-gray-400 text-xs mb-3 font-medium uppercase tracking-wide"><?= htmlspecialchars($product['category']) ?></p>
                    <p class="text-xl font-extrabold text-blue-600 mb-5">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                    
                    <div class="flex space-x-2">
                        <a href="product.php?id=<?= $product['id'] ?>" class="w-1/3 text-center bg-gray-100 text-gray-700 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition text-sm flex items-center justify-center">Detail</a>
                        
                        <?php if($product['stock'] > 0): ?>
                            <form action="user/action.php" method="POST" class="w-2/3">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="action" value="buy_now">
                                <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-md shadow-blue-200">Beli</button>
                            </form>
                        <?php else: ?>
                            <button type="button" disabled class="w-2/3 bg-gray-200 text-gray-400 py-2.5 rounded-xl text-sm font-bold cursor-not-allowed">Kosong</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>