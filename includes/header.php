<?php
// Pastikan sesi berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Deteksi AKURAT apakah sedang berada di halaman utama (index.php di folder paling luar/root)
$is_home = realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__DIR__ . '/../index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banana Inc.</title>
    <!-- Tailwind CSS dengan Plugin Typography (Untuk styling tabel & list otomatis) -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <!-- CSS Kustom -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="flex flex-col min-h-screen text-gray-900 antialiased">

<!-- Navbar Global -->
<nav class="fixed w-full top-0 z-50 transition-all duration-300 <?= $is_home ? 'bg-transparent border-transparent' : 'banana-header shadow-sm' ?>" id="main-navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14 items-center gap-4">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="<?= BASE_URL ?>/index.php" class="text-xl font-bold tracking-tight hidden sm:block nav-text transition-colors <?= $is_home ? 'text-white drop-shadow-md' : 'text-gray-900' ?>">🍌 Banana Inc.</a>
                <a href="<?= BASE_URL ?>/index.php" class="text-xl font-bold tracking-tight sm:hidden nav-text transition-colors <?= $is_home ? 'text-white drop-shadow-md' : 'text-gray-900' ?>">🍌</a>
            </div>
            
            <!-- Kolom Pencarian -->
            <div class="flex-1 max-w-md mx-2 sm:mx-4">
                <form action="<?= BASE_URL ?>/search.php" method="GET" class="relative flex items-center">
                    <input type="text" name="q" placeholder="Cari smartphone, laptop..." required class="w-full bg-gray-100 border border-transparent focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 rounded-full py-1.5 pl-4 pr-10 text-sm transition-all outline-none shadow-inner bg-opacity-90">
                    <button type="submit" class="absolute right-0 top-0 bottom-0 mr-3 text-gray-500 hover:text-blue-600 flex items-center justify-center">
                        🔍
                    </button>
                </form>
            </div>

            <!-- Menu Kanan -->
            <div class="flex space-x-4 sm:space-x-6 items-center text-xs sm:text-sm font-medium">
                <a href="<?= BASE_URL ?>/index.php" class="nav-text hover:text-blue-500 hidden md:block transition-colors font-semibold <?= $is_home ? 'text-white drop-shadow-md' : 'text-gray-900' ?>">Store</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Dropdown Profil -->
                    <div class="relative inline-block text-left" id="profileDropdownContainer">
                        <button type="button" onclick="toggleProfileDropdown()" class="flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 border border-gray-200 text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm" title="Menu Profil">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        
                        <!-- Panel Dropdown Menu -->
                        <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 ring-1 ring-black ring-opacity-5 divide-y divide-gray-100 focus:outline-none origin-top-right transition-all z-50 overflow-hidden">
                            <!-- Header Info User -->
                            <div class="px-4 py-3 bg-gray-50/50">
                                <p class="text-sm text-gray-900 font-bold truncate"><?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna') ?></p>
                                <p class="text-xs text-blue-600 font-semibold truncate capitalize mt-0.5"><?= htmlspecialchars($_SESSION['role'] ?? 'user') ?></p>
                            </div>
                            
                            <!-- Link Sesuai Role -->
                            <div class="py-2">
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                    <a href="<?= BASE_URL ?>/admin/index.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">📊</span> Dashboard Admin
                                    </a>
                                    <a href="<?= BASE_URL ?>/admin/orders/index.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">📦</span> Kelola Pesanan
                                    </a>
                                    <a href="<?= BASE_URL ?>/admin/sales/index.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">📈</span> Histori Penjualan
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/user/dashboard.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">👤</span> Profil Saya
                                    </a>
                                    <a href="<?= BASE_URL ?>/user/orders.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">📦</span> Pesanan Saya
                                    </a>
                                    <a href="<?= BASE_URL ?>/user/cart.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">🛒</span> Keranjang
                                    </a>
                                    <a href="<?= BASE_URL ?>/user/wishlist.php" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                        <span class="mr-3 text-lg">❤️</span> Wishlist
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Tombol Keluar -->
                            <div class="py-1 bg-red-50/30">
                                <a href="<?= BASE_URL ?>/auth/logout.php" class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-100 font-bold transition">
                                    <span class="mr-3 text-lg">🚪</span> Keluar Akun
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth/login.php" class="bg-blue-600 text-white px-5 py-2 rounded-full hover:bg-blue-700 transition shadow-md font-bold">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('main-navbar');
    const navTexts = document.querySelectorAll('.nav-text');
    const isHomePage = <?= $is_home ? 'true' : 'false' ?>;

    function updateHeader() {
        if (!isHomePage) return; 
        
        const heroHeight = window.innerHeight - 60;

        if (window.scrollY < heroHeight) {
            navbar.classList.remove('banana-header', 'shadow-sm');
            navbar.classList.add('bg-transparent', 'border-transparent');
            
            navTexts.forEach(el => {
                el.classList.remove('text-gray-900');
                el.classList.add('text-white', 'drop-shadow-md');
            });
        } else {
            navbar.classList.add('banana-header', 'shadow-sm');
            navbar.classList.remove('bg-transparent', 'border-transparent');
            
            navTexts.forEach(el => {
                el.classList.add('text-gray-900');
                el.classList.remove('text-white', 'drop-shadow-md');
            });
        }
    }

    if (isHomePage) {
        window.addEventListener('scroll', updateHeader);
        window.addEventListener('resize', updateHeader); 
        updateHeader(); 
    }
});

function toggleProfileDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('hidden');
}

document.addEventListener('click', function(event) {
    const container = document.getElementById('profileDropdownContainer');
    const dropdown = document.getElementById('profileDropdown');
    
    if (container && !container.contains(event.target)) {
        if (!dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
        }
    }
});
</script>

<div class="<?= $is_home ? '' : 'pt-14' ?> flex-grow">