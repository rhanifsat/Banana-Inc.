<?php
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$id = $_GET['id'] ?? 0;
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) { header("Location: index.php"); exit; }

// PERUBAHAN: Menarik gambar berdasarkan is_primary (paling utama) lalu sort_order
$stmtImg = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, id ASC");
$stmtImg->execute([$id]);
$images = $stmtImg->fetchAll();

require_once 'includes/header.php';
?>

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2">
            
            <div class="bg-gray-50 border-b md:border-b-0 md:border-r border-gray-100 p-8 flex flex-col items-center">
                <?php if(count($images) > 0): ?>
                    <!-- Gambar pertama dalam array adalah Gambar Utama -->
                    <div class="w-full aspect-square bg-white rounded-2xl overflow-hidden border border-gray-200 mb-4 relative shadow-sm">
                        <img id="main-product-image" src="<?= BASE_URL ?>/assets/images/products/<?= $images[0]['image_path'] ?>" class="w-full h-full object-cover" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                    <?php if(count($images) > 1): ?>
                        <div class="flex gap-3 overflow-x-auto w-full pb-2 px-1 scrollbar-hide">
                            <?php foreach($images as $idx => $img): ?>
                                <button onclick="changeMainImage('<?= BASE_URL ?>/assets/images/products/<?= $img['image_path'] ?>')" class="w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden border-2 <?= $idx === 0 ? 'border-blue-600' : 'border-gray-200' ?> hover:border-blue-500 transition focus:outline-none thumbnail-btn">
                                    <img src="<?= BASE_URL ?>/assets/images/products/<?= $img['image_path'] ?>" class="w-full h-full object-cover">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="w-full aspect-square bg-gray-50 flex items-center justify-center text-9xl">
                        <?php 
                            if($product['category'] == 'Smartphone') echo '📱';
                            elseif($product['category'] == 'Tablet') echo '📟';
                            elseif($product['category'] == 'Laptop') echo '💻';
                            elseif($product['category'] == 'Smartwatch') echo '⌚';
                            else echo '🎧';
                        ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="p-10 lg:p-16 flex flex-col justify-center">
                <div class="mb-4">
                    <?php if($product['stock'] > 0): ?>
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider">Status: Tersedia</span>
                    <?php else: ?>
                        <span class="inline-block px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full uppercase tracking-wider">Status: Habis</span>
                    <?php endif; ?>
                </div>
                
                <h1 class="text-4xl font-bold text-gray-900 mb-2 tracking-tight"><?= htmlspecialchars($product['name']) ?></h1>
                
                <?php if(!empty($product['slogan'])): ?>
                    <p class="text-xl text-blue-600 font-medium mb-4"><?= htmlspecialchars($product['slogan']) ?></p>
                <?php endif; ?>

                <p class="text-gray-500 text-lg mb-8"><?= htmlspecialchars($product['category']) ?> premium dari Banana Inc. Dirancang dengan teknologi mutakhir untuk memberikan pengalaman terbaik bagi Anda.</p>
                
                <div class="mb-8">
                    <p class="text-sm text-gray-500 uppercase tracking-wide font-semibold mb-1">Harga Resmi</p>
                    <p class="text-4xl font-extrabold text-gray-900">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 mb-4">
                    <?php if($product['stock'] > 0): ?>
                        <form action="user/action.php" method="POST" class="flex-1 flex flex-col sm:flex-row gap-4 w-full">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" name="action" value="buy_now" class="flex-1 bg-blue-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-blue-700 transition shadow-lg shadow-blue-200 flex justify-center items-center gap-2">🛍️ Beli Sekarang</button>
                            <button type="button" onclick="addToWithAnimation(event, 'add_cart', '🛒')" class="flex-1 bg-blue-50 text-blue-600 py-4 rounded-2xl font-bold text-lg hover:bg-blue-100 transition flex justify-center items-center gap-2 relative">🛒 Keranjang</button>
                        </form>
                    <?php else: ?>
                        <div class="flex-1 flex gap-4 w-full">
                            <button type="button" disabled class="w-full bg-gray-200 text-gray-400 py-4 rounded-2xl font-bold text-lg cursor-not-allowed flex justify-center items-center gap-2">🚫 Stok Habis</button>
                        </div>
                    <?php endif; ?>
                </div>

                <form action="user/action.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="button" onclick="addToWithAnimation(event, 'add_wishlist', '❤️')" class="w-full flex items-center justify-center gap-2 text-rose-500 bg-rose-50 hover:bg-rose-100 py-3 rounded-2xl font-semibold transition border border-rose-100 relative">❤️ Tambahkan ke Wishlist</button>
                </form>
                
                <div class="mt-8 pt-8 border-t border-gray-100 grid grid-cols-2 gap-4 text-sm text-gray-600">
                    <div class="flex items-center"><span class="mr-2">🚚</span> Gratis Ongkir</div>
                    <div class="flex items-center"><span class="mr-2">🛡️</span> Garansi 1 Tahun</div>
                    <div class="flex items-center"><span class="mr-2">🔄</span> Retur 7 Hari</div>
                    <div class="flex items-center"><span class="mr-2">💳</span> Cicilan 0%</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-12 mb-10">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Deskripsi Produk</h2>
        <div class="prose prose-blue prose-img:rounded-xl prose-table:w-full prose-th:bg-gray-50 prose-th:p-4 prose-td:p-4 prose-tr:border-b max-w-none text-gray-700 leading-relaxed">
            <?php if(!empty($product['description'])): ?>
                <?= $product['description'] ?>
            <?php else: ?>
                <p class="italic text-gray-400">Belum ada deskripsi untuk produk ini.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function changeMainImage(src) {
        document.getElementById('main-product-image').src = src;
        const buttons = document.querySelectorAll('.thumbnail-btn');
        buttons.forEach(btn => {
            if (btn.querySelector('img').src === src) {
                btn.classList.add('border-blue-600');
                btn.classList.remove('border-gray-200');
            } else {
                btn.classList.remove('border-blue-600');
                btn.classList.add('border-gray-200');
            }
        });
    }

    const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

    function addToWithAnimation(event, actionType, emoji) {
        if (!isLoggedIn) {
            window.location.href = 'auth/login.php';
            return;
        }

        const button = event.currentTarget;
        const originalContent = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="animate-pulse">Memproses...</span>';

        const formData = new FormData();
        formData.append('product_id', <?= $product['id'] ?>);
        formData.append('action', actionType);

        fetch('user/action.php', { method: 'POST', body: formData, redirect: 'follow' })
            .then(() => { button.disabled = false; button.innerHTML = originalContent; })
            .catch(err => { button.disabled = false; button.innerHTML = originalContent; });

        const rect = button.getBoundingClientRect();
        const profileContainer = document.getElementById('profileDropdownContainer');
        if (!profileContainer) return;

        const targetRect = profileContainer.getBoundingClientRect();
        const flyingEl = document.createElement('div');
        flyingEl.innerHTML = emoji;
        flyingEl.className = 'fixed z-[9999] text-5xl pointer-events-none drop-shadow-2xl';
        
        flyingEl.style.left = (rect.left + (rect.width / 2)) + 'px';
        flyingEl.style.top = (rect.top + (rect.height / 2)) + 'px';
        flyingEl.style.transform = 'translate(-50%, -50%) scale(1)';
        flyingEl.style.transition = 'all 0.8s cubic-bezier(0.25, 1, 0.5, 1)';
        document.body.appendChild(flyingEl);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                flyingEl.style.left = (targetRect.left + (targetRect.width / 2)) + 'px';
                flyingEl.style.top = (targetRect.top + (targetRect.height / 2)) + 'px';
                flyingEl.style.transform = 'translate(-50%, -50%) scale(0.2)';
                flyingEl.style.opacity = '0';
            });
        });

        setTimeout(() => {
            flyingEl.remove(); 
            profileContainer.style.transition = 'all 0.3s ease';
            profileContainer.classList.add('scale-125', 'ring-4', 'ring-blue-400');
            setTimeout(() => { profileContainer.classList.remove('scale-125', 'ring-4', 'ring-blue-400'); }, 300);
        }, 800);
    }
</script>

<?php require_once 'includes/footer.php'; ?>