<?php
require_once 'config/database.php';
require_once 'includes/header.php';

$categoryFilter = $_GET['category'] ?? '';

// PERUBAHAN: Mengubah subquery ORDER BY is_primary DESC, sort_order ASC
$sql = "SELECT p.*, 
        (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC, sort_order ASC, id ASC LIMIT 1) as main_image 
        FROM products p ";

if ($categoryFilter !== '') {
    $stmt = $pdo->prepare($sql . "WHERE category = ? ORDER BY id DESC");
    $stmt->execute([$categoryFilter]);
    $products = $stmt->fetchAll();
} else {
    $stmt = $pdo->query($sql . "ORDER BY id DESC");
    $products = $stmt->fetchAll();
}

$categories = ['Smartphone', 'Tablet', 'Laptop', 'Smartwatch', 'Aksesoris'];

$stmtHero = $pdo->query("SELECT * FROM products WHERE is_hero = 1 ORDER BY id DESC LIMIT 5");
$heroProducts = $stmtHero->fetchAll();

foreach ($heroProducts as $key => $hero) {
    // Hero Banner image order juga disesuaikan
    $stmtImg = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, id ASC");
    $stmtImg->execute([$hero['id']]);
    $heroProducts[$key]['images'] = $stmtImg->fetchAll();
}
?>

<!-- Bagian Hero Banner Dinamis -->
<?php if(count($heroProducts) > 0): ?>
    <div class="relative w-full h-screen bg-black overflow-hidden group">
        <?php foreach($heroProducts as $pIndex => $hero): ?>
            <div class="hero-product-slide absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $pIndex === 0 ? 'opacity-100 z-20 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none' ?>" data-index="<?= $pIndex ?>" data-active-img="0">
                
                <?php if(count($hero['images']) > 0): ?>
                    <?php foreach($hero['images'] as $iIndex => $img): ?>
                        <img src="<?= BASE_URL ?>/assets/images/products/<?= $img['image_path'] ?>" 
                             class="hero-bg-img absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out <?= $iIndex === 0 ? 'opacity-40 z-10' : 'opacity-0 z-0' ?>" 
                             style="transition: transform 8s ease-out, opacity 1s ease-in-out; transform: scale(1);" 
                             alt="<?= htmlspecialchars($hero['name']) ?>">
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="absolute inset-0 w-full h-full bg-gray-900 opacity-80 z-10"></div>
                <?php endif; ?>
                
                <div class="relative z-30 h-full flex flex-col justify-center items-center text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
                    <p class="text-blue-400 font-bold tracking-widest uppercase mb-3 text-sm sm:text-base drop-shadow-md">Featured Product</p>
                    <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold text-white mb-4 tracking-tight drop-shadow-lg"><?= htmlspecialchars($hero['name']) ?></h1>
                    <?php if(!empty($hero['slogan'])): ?>
                        <p class="text-lg sm:text-2xl text-gray-300 mb-8 font-light drop-shadow-md max-w-2xl"><?= htmlspecialchars($hero['slogan']) ?></p>
                    <?php endif; ?>
                    <div class="space-x-4">
                        <a href="product.php?id=<?= $hero['id'] ?>" class="inline-block bg-white text-black hover:bg-gray-200 font-semibold py-3.5 px-8 rounded-full transition shadow-xl transform hover:scale-105">Lihat Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if(count($heroProducts) > 1): ?>
            <button onclick="nextProduct(-1)" class="absolute left-4 top-1/2 -translate-y-1/2 z-40 bg-black/30 hover:bg-black/60 text-white p-3 rounded-full opacity-0 group-hover:opacity-100 transition backdrop-blur-sm">❮</button>
            <button onclick="nextProduct(1)" class="absolute right-4 top-1/2 -translate-y-1/2 z-40 bg-black/30 hover:bg-black/60 text-white p-3 rounded-full opacity-0 group-hover:opacity-100 transition backdrop-blur-sm">❯</button>
            <div class="absolute bottom-24 left-0 right-0 z-40 flex justify-center space-x-2">
                <?php foreach($heroProducts as $pIndex => $hero): ?>
                    <button onclick="switchProduct(<?= $pIndex ?>)" class="hero-dot w-2.5 h-2.5 rounded-full transition-all <?= $pIndex === 0 ? 'bg-white w-6' : 'bg-white/50' ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <button onclick="scrollToCatalog()" class="absolute bottom-8 left-1/2 -translate-x-1/2 z-40 text-white p-3 bg-white/10 hover:bg-white/20 hover:scale-110 rounded-full backdrop-blur-sm transition-all duration-300 flex items-center justify-center cursor-pointer" title="Lihat Produk">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productSlides = document.querySelectorAll('.hero-product-slide');
            const heroDots = document.querySelectorAll('.hero-dot');
            if (productSlides.length === 0) return;

            let currentProduct = 0;
            let imageInterval;

            function triggerZoom(imgElement) { if(imgElement) imgElement.style.transform = 'scale(1.1)'; }
            function resetZoom(imgElement) { if(imgElement) imgElement.style.transform = 'scale(1)'; }

            function startImageAutoPlay() {
                clearInterval(imageInterval);
                imageInterval = setInterval(() => {
                    const currentSlide = productSlides[currentProduct];
                    const images = currentSlide.querySelectorAll('.hero-bg-img');
                    if (images.length <= 1) return;

                    let activeImgIndex = parseInt(currentSlide.dataset.activeImg || 0);
                    const oldImg = images[activeImgIndex];

                    oldImg.classList.remove('opacity-40', 'z-10');
                    oldImg.classList.add('opacity-0', 'z-0');
                    setTimeout(() => resetZoom(oldImg), 1000);

                    activeImgIndex = (activeImgIndex + 1) % images.length;
                    currentSlide.dataset.activeImg = activeImgIndex;
                    const newImg = images[activeImgIndex];

                    newImg.classList.remove('opacity-0', 'z-0');
                    newImg.classList.add('opacity-40', 'z-10');
                    triggerZoom(newImg);
                }, 5000);
            }

            window.switchProduct = function(index) {
                if (index === currentProduct) return;
                
                productSlides[currentProduct].classList.remove('opacity-100', 'z-20', 'pointer-events-auto');
                productSlides[currentProduct].classList.add('opacity-0', 'z-0', 'pointer-events-none');
                if(heroDots[currentProduct]) {
                    heroDots[currentProduct].classList.remove('w-6', 'bg-white');
                    heroDots[currentProduct].classList.add('w-2.5', 'bg-white/50');
                }

                currentProduct = index;

                productSlides[currentProduct].classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                productSlides[currentProduct].classList.add('opacity-100', 'z-20', 'pointer-events-auto');
                if(heroDots[currentProduct]) {
                    heroDots[currentProduct].classList.remove('w-2.5', 'bg-white/50');
                    heroDots[currentProduct].classList.add('w-6', 'bg-white');
                }

                startImageAutoPlay();
                
                const images = productSlides[currentProduct].querySelectorAll('.hero-bg-img');
                let activeImgIndex = parseInt(productSlides[currentProduct].dataset.activeImg || 0);
                if(images.length > 0) triggerZoom(images[activeImgIndex]);
            };

            window.nextProduct = function(dir) {
                let nextIndex = (currentProduct + dir + productSlides.length) % productSlides.length;
                switchProduct(nextIndex);
            };

            const firstImages = productSlides[0].querySelectorAll('.hero-bg-img');
            if(firstImages.length > 0) triggerZoom(firstImages[0]);
            startImageAutoPlay();
        });
    </script>

<?php else: ?>
    <div class="bg-black text-white text-center flex flex-col justify-center h-screen px-4 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 to-black/80 z-0"></div>
        <div class="relative z-10">
            <h1 class="text-4xl sm:text-6xl font-bold mb-4 tracking-tight">Selamat Datang di Banana Inc.</h1>
            <p class="text-lg sm:text-2xl text-gray-400 mb-8 font-light">Inovasi teknologi tanpa batas di tangan Anda.</p>
        </div>
        <button onclick="scrollToCatalog()" class="absolute bottom-8 left-1/2 -translate-x-1/2 z-40 text-white p-3 bg-white/10 hover:bg-white/20 hover:scale-110 rounded-full backdrop-blur-sm transition-all duration-300 flex items-center justify-center cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </button>
    </div>
<?php endif; ?>

<div id="katalog-produk" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 min-h-screen">
    <h2 class="text-3xl font-bold text-center mb-8">Produk Terbaru Kami</h2>

    <div class="flex flex-wrap justify-center gap-3 mb-12" id="filter-buttons">
        <button onclick="filterProducts('', this)" class="filter-btn <?= $categoryFilter === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' ?> px-6 py-2.5 rounded-full font-semibold text-sm border transition shadow-sm">
            Semua Produk
        </button>
        <?php foreach($categories as $cat): ?>
            <button onclick="filterProducts('<?= htmlspecialchars($cat) ?>', this)" class="filter-btn <?= $categoryFilter === $cat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' ?> px-6 py-2.5 rounded-full font-semibold text-sm border transition shadow-sm">
                <?= htmlspecialchars($cat) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div id="product-container" class="transition-opacity duration-300">
        <?php if (empty($products)): ?>
            <div class="text-center py-12">
                <p class="text-gray-500">Kami belum memiliki produk untuk kategori "<?= htmlspecialchars($categoryFilter) ?>" saat ini.</p>
                <a href="index.php" class="inline-block mt-4 text-blue-600 font-medium hover:underline">← Kembali lihat semua</a>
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
</div>

<script>
function scrollToCatalog() {
    const target = document.getElementById('katalog-produk');
    if (target) {
        const targetPosition = target.getBoundingClientRect().top + window.scrollY;
        const startPosition = window.scrollY;
        const distance = targetPosition - startPosition;
        const duration = 1200; 
        let start = null;

        function animation(currentTime) {
            if (start === null) start = currentTime;
            const timeElapsed = currentTime - start;
            const run = easeInOutCubic(timeElapsed, startPosition, distance, duration);
            window.scrollTo(0, run);
            if (timeElapsed < duration) {
                requestAnimationFrame(animation);
            } else {
                window.scrollTo(0, targetPosition);
            }
        }

        function easeInOutCubic(t, b, c, d) {
            t /= d / 2;
            if (t < 1) return c / 2 * t * t * t + b;
            t -= 2;
            return c / 2 * (t * t * t + 2) + b;
        }

        requestAnimationFrame(animation);
    }
}

async function filterProducts(category, btnElement) {
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
        btn.classList.add('bg-white', 'text-gray-600', 'border-gray-200', 'hover:bg-gray-50');
    });

    btnElement.classList.remove('bg-white', 'text-gray-600', 'border-gray-200', 'hover:bg-gray-50');
    btnElement.classList.add('bg-blue-600', 'text-white', 'border-blue-600');

    const newUrl = category === '' ? 'index.php' : `index.php?category=${encodeURIComponent(category)}`;
    window.history.pushState({ path: newUrl }, '', newUrl);

    const container = document.getElementById('product-container');
    container.style.opacity = '0.5';

    try {
        const response = await fetch(`fetch_products.php?category=${encodeURIComponent(category)}`);
        const html = await response.text();
        container.innerHTML = html;
    } catch (error) {
        console.error('Error fetching products:', error);
    } finally {
        container.style.opacity = '1';
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>