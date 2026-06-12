-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2026 at 04:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `banana_inc_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `status` enum('pending','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `cancel_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`, `created_at`, `cancel_reason`) VALUES
(1, 2, 28500000.00, 'delivered', 'Jalan in aja dulu', '2026-06-10 14:17:36', NULL),
(2, 2, 25998000.00, 'delivered', 'Jalan in aja dulu', '2026-06-11 10:24:18', NULL),
(3, 3, 32499000.00, 'delivered', 'Hati hati di jalan', '2026-06-11 11:51:51', NULL),
(4, 3, 22998000.00, 'delivered', 'Hati hati di jalan', '2026-06-11 17:44:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `qty`, `price`) VALUES
(1, 1, 3, 1, 28500000.00),
(2, 2, 5, 1, 6999000.00),
(3, 2, 1, 1, 18999000.00),
(4, 3, 4, 1, 3999000.00),
(5, 3, 3, 1, 28500000.00),
(6, 4, 1, 1, 18999000.00),
(7, 4, 4, 1, 3999000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `is_hero` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slogan`, `category`, `price`, `stock`, `description`, `is_hero`, `created_at`) VALUES
(1, 'BananaPhone 15 Pro', 'Titanium Uni Body, Sangat Kuat, Sangat Ringan, Sangat Pro', 'Smartphone', 18999000.00, 23, '<p>Smartphone <i>flagship</i> yang meredefinisi performa dan fotografi seluler. Dibalut dalam material premium dengan warna kuning khas yang ikonik, BananaPhone 15 Pro dirancang bagi pengguna pro yang menuntut kesempurnaan di setiap piksel.</p><p><strong>Fitur Utama:</strong></p><p><strong>Banana Lens Tech:</strong> Teknologi lensa eksklusif yang meminimalkan <i>flare</i> dan menghasilkan warna yang sangat akurat.</p><p><strong>Advanced Low Light &amp; Zoom:</strong> Tangkap detail menakjubkan bahkan dalam kondisi minim cahaya, dengan kemampuan <i>zoom</i> optik tanpa pecah.</p><p><strong>Layar Interaktif:</strong> Antarmuka intuitif untuk memantau notifikasi dan aktivitas harian dengan mulus.</p><figure class=\"table\"><table><thead><tr><th><strong>Spesifikasi</strong></th><th><strong>Detail</strong></th></tr></thead><tbody><tr><td><strong>Sistem Kamera</strong></td><td>48MP Triple Camera System</td></tr><tr><td><strong>Material</strong></td><td>Premium Yellow Matte Finish</td></tr><tr><td><strong>Sistem Operasi</strong></td><td>BananaOS (Mobile)</td></tr><tr><td><strong>Konektivitas</strong></td><td>5G, USB-C</td></tr></tbody></table></figure>', 1, '2026-06-10 07:16:53'),
(2, 'BananaPad Air', '', 'Tablet', 10499000.00, 15, '<p>Kekuatan sebuah komputer, portabilitas sebuah majalah. BananaPad Air hadir sebagai tablet tertipis yang pernah ada, memberikan kanvas tanpa batas untuk ide-ide brilian Anda.</p><p><strong>Fitur Utama:</strong></p><p><strong>Kamera Serbaguna:</strong> Sistem kamera ganda dengan fitur <i>Ultra Wide</i> dan <i>ProVideo Recording</i> menjadikannya perangkat sempurna untuk pembuat konten <i>mobile</i>.</p><p><strong>Ingenious Magnetic Attachment:</strong> Pasang dan isi daya aksesori pena <i>stylus</i> Anda dengan mudah berkat sistem magnetik yang kuat di sisi perangkat.</p><p><strong>All-Day Battery Life:</strong> Bekerja, bermain, dan berkreasi sepanjang hari tanpa khawatir kehabisan daya.</p><figure class=\"table\"><table><thead><tr><th><strong>Spesifikasi</strong></th><th><strong>Detail</strong></th></tr></thead><tbody><tr><td><strong>Sistem Kamera Belakang</strong></td><td>12MP Dual Camera System (termasuk Ultra Wide)</td></tr><tr><td><strong>Perekaman Video</strong></td><td>ProVideo Recording</td></tr><tr><td><strong>Dukungan Aksesori</strong></td><td>BananaPencil Support</td></tr><tr><td><strong>Daya &amp; Konektivitas</strong></td><td>USB-C Charging, All-Day Battery Life</td></tr></tbody></table></figure>', 0, '2026-06-10 07:16:53'),
(3, 'BananaBook Pro 14', 'Premium, Terkencang, Ter-Pro', 'Laptop', 28500000.00, 0, '<p>Tenaga luar biasa dalam sasis yang menawan. BananaBook Pro 14 adalah perangkat <i>workstation</i> portabel bertenaga M3 Pro Chip, didesain khusus untuk para profesional kreatif, <i>programmer</i>, dan kreator konten.</p><p><strong>Fitur Utama:</strong></p><p><strong>Banana-Yellow Unibody Design:</strong> Desain aluminium <i>unibody</i> yang kokoh, ringan, dan hadir dalam warna kuning elegan yang membedakan Anda dari yang lain.</p><p><strong>ProMotion 120Hz:</strong> Animasi super mulus dan responsivitas instan untuk menggambar, mengedit video, maupun sekadar menggulir halaman web.</p><p><strong>Konektivitas Lengkap:</strong> Dilengkapi dengan <i>port</i> pengisian daya magnetik dan deretan <i>port</i> berkecepatan tinggi untuk semua periferal Anda.</p><figure class=\"table\"><table><thead><tr><th><strong>Spesifikasi</strong></th><th><strong>Detail</strong></th></tr></thead><tbody><tr><td><strong>Prosesor</strong></td><td>M3 Pro Chip</td></tr><tr><td><strong>Layar</strong></td><td>14-inch Liquid Retina DR Display</td></tr><tr><td><strong>Refresh Rate</strong></td><td>ProMotion 120Hz</td></tr><tr><td><strong>Keyboard</strong></td><td>Backlit Magic Keyboard dengan Trackpad Luas</td></tr></tbody></table></figure>', 1, '2026-06-10 07:16:53'),
(4, 'BananaPods Pro', '', 'Aksesoris', 3999000.00, 48, '<p>Rasakan keheningan yang sesungguhnya dan kualitas audio kelas studio. BananaPods Pro dirancang secara presisi di <i>Banana Valley</i> untuk menghadirkan harmoni sempurna antara kenyamanan, teknologi, dan suara.</p><p><strong>Fitur Utama:</strong></p><p><strong>Active Noise Cancellation (ANC):</strong> Blokir suara bising dari luar agar Anda bisa sepenuhnya tenggelam dalam musik atau panggilan telepon Anda.</p><p><strong>Banana Tactile Controls:</strong> Kendalikan volume, ganti lagu, atau jawab panggilan hanya dengan ketukan atau usapan ringan pada batang <i>earbud</i>.</p><p><strong>Banana Audio Driver:</strong> Komponen akustik kustom yang memproduksi <i>bass</i> yang dalam dan <i>treble</i> yang jernih.</p><figure class=\"table\"><table><thead><tr><th><strong>Spesifikasi</strong></th><th><strong>Detail</strong></th></tr></thead><tbody><tr><td><strong>Audio</strong></td><td>Custom High-Excursion Banana Audio Driver</td></tr><tr><td><strong>Kontrol</strong></td><td>Banana Tactile Controls</td></tr><tr><td><strong>Pengisian Daya</strong></td><td>USB-C Charging Port pada wadah</td></tr><tr><td><strong>Desain</strong></td><td>In-ear dengan silikon yang dapat disesuaikan</td></tr></tbody></table></figure>', 0, '2026-06-10 07:16:53'),
(5, 'BananaWatch Series 9', '', 'Smartwatch', 6999000.00, 29, '<p>Pendamping setia untuk gaya hidup aktif dan sehat Anda. BananaWatch Series 9 memadukan desain <i>sporty</i> yang elegan dengan pelacakan metrik kesehatan tingkat lanjut di pergelangan tangan Anda.</p><p><strong>Fitur Utama:</strong></p><p><strong>Banana Heart Sensor:</strong> Sensor biometrik generasi terbaru untuk memantau detak jantung Anda dengan akurasi klinis.</p><p><strong>BananaOS Cerdas:</strong> Antarmuka yang mulus menampilkan informasi krusial seperti <i>step counter</i>, cuaca, dan ringkasan kesehatan harian dalam satu pandangan.</p><p><strong>Navigasi Taktil:</strong> Putar <i>Digital Crown</i> untuk melakukan navigasi aplikasi tanpa menutupi layar.</p><figure class=\"table\"><table><thead><tr><th><strong>Spesifikasi</strong></th><th><strong>Detail</strong></th></tr></thead><tbody><tr><td><strong>Navigasi</strong></td><td>Digital Crown dengan Banana Logo</td></tr><tr><td><strong>Sensor Kesehatan</strong></td><td>Banana Heart Sensor &amp; Step Counter</td></tr><tr><td><strong>Tali Jam</strong></td><td>Yellow Sport Band yang nyaman di kulit</td></tr><tr><td><strong>Layar</strong></td><td>Always-On Color Display</td></tr></tbody></table></figure>', 0, '2026-06-10 07:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sort_order` int(11) DEFAULT 0,
  `is_primary` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `created_at`, `sort_order`, `is_primary`) VALUES
(1, 1, '6a2a5d96b7a27-1781161366.png', '2026-06-11 07:02:46', 0, 1),
(3, 1, '6a2a5d96b8477-1781161366.png', '2026-06-11 07:02:46', 2, 0),
(4, 1, '6a2a5d96b8c36-1781161366.png', '2026-06-11 07:02:46', 1, 0),
(5, 3, '6a2a602c8ea80-1781162028.png', '2026-06-11 07:13:48', 0, 1),
(6, 3, '6a2a602c8eefc-1781162028.png', '2026-06-11 07:13:48', 0, 0),
(7, 3, '6a2a602c8f316-1781162028.png', '2026-06-11 07:13:48', 0, 0),
(8, 3, '6a2a602c8f847-1781162028.png', '2026-06-11 07:13:48', 0, 0),
(9, 5, '6a2a622842676-1781162536.png', '2026-06-11 07:22:16', 0, 0),
(10, 5, '6a2a622842c9d-1781162536.png', '2026-06-11 07:22:16', 0, 0),
(11, 5, '6a2a6228431f1-1781162536.png', '2026-06-11 07:22:16', 0, 0),
(12, 5, '6a2a6228435ef-1781162536.png', '2026-06-11 07:22:16', 0, 0),
(13, 4, '6a2a6231514a2-1781162545.png', '2026-06-11 07:22:25', 0, 1),
(14, 4, '6a2a62315190c-1781162545.png', '2026-06-11 07:22:25', 0, 0),
(15, 4, '6a2a623151c6a-1781162545.png', '2026-06-11 07:22:25', 0, 0),
(16, 4, '6a2a623151f97-1781162545.png', '2026-06-11 07:22:25', 0, 0),
(17, 2, '6a2a623d66da4-1781162557.png', '2026-06-11 07:22:37', 0, 0),
(18, 2, '6a2a623d67150-1781162557.png', '2026-06-11 07:22:37', 0, 0),
(19, 2, '6a2a623d67517-1781162557.png', '2026-06-11 07:22:37', 0, 0),
(20, 2, '6a2a623d67853-1781162557.png', '2026-06-11 07:22:37', 0, 0),
(21, 1, '6a2a696a7308d-1781164394.png', '2026-06-11 07:53:14', 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `primary_address` text DEFAULT NULL,
  `alternate_address` text DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `phone`, `primary_address`, `alternate_address`, `role`, `created_at`) VALUES
(1, 'System Administrator', 'admin', 'admin@banana.inc', 'admin123', NULL, NULL, NULL, 'admin', '2026-06-10 07:16:53'),
(2, 'John Doe', 'user', 'johndoe@gmail.com', 'user123', '0876543210', 'Jalan in aja dulu', 'Jalan yang jauh, jangan lupa pulang', 'user', '2026-06-10 07:16:53'),
(3, 'Raharjo Sugiyono', 'rsugiyono', 'rsugiyono@gmail.com', '12345678', '', 'Hati hati di jalan', '', 'user', '2026-06-11 10:52:12');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(8, 2, 1, '2026-06-11 10:23:45'),
(9, 3, 4, '2026-06-11 11:43:10'),
(10, 3, 3, '2026-06-11 11:51:13'),
(11, 3, 1, '2026-06-11 17:39:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
