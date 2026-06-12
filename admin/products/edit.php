<?php
require_once '../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
if (!$id) {
    header("Location: ../index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: ../index.php");
    exit;
}

// Ambil gambar diurutkan berdasarkan primary dan sort order
$stmtImg = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC, id ASC");
$stmtImg->execute([$id]);
$images = $stmtImg->fetchAll();

require_once '../../includes/header.php';
?>

<style>
    .ck-editor__editable[role="textbox"] { min-height: 300px; border-radius: 0 0 0.75rem 0.75rem !important; }
    .ck-toolbar { border-radius: 0.75rem 0.75rem 0 0 !important; background-color: #f9fafb !important; }
</style>

<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Edit Produk #<?= $product['id'] ?></h1>
        <a href="../index.php" class="text-gray-500 hover:text-gray-700 font-medium transition">← Kembali</a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <form action="process.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50">
                        <?php
                        $categories = ['Smartphone', 'Tablet', 'Laptop', 'Smartwatch', 'Aksesoris'];
                        foreach($categories as $cat) {
                            $selected = ($product['category'] === $cat) ? 'selected' : '';
                            echo "<option value=\"$cat\" $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="<?= $product['price'] ?>" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok Tersedia</label>
                    <input type="number" name="stock" value="<?= $product['stock'] ?>" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50">
                </div>
            </div>
            
            <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100 mt-6">
                <div class="flex items-center justify-between mb-4">
                    <label class="flex items-center text-sm font-bold text-blue-900 cursor-pointer">
                        <input type="checkbox" name="is_hero" value="1" <?= $product['is_hero'] ? 'checked' : '' ?> class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300 mr-3">
                        Tampilkan di Hero Banner Halaman Utama
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-blue-800 mb-2">Slogan Singkat</label>
                    <input type="text" name="slogan" value="<?= htmlspecialchars($product['slogan'] ?? '') ?>" class="w-full px-4 py-3 border border-blue-200 rounded-xl focus:ring-blue-500 bg-white">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Lengkap Produk</label>
                <textarea name="description" id="description_editor" class="w-full border border-gray-300 rounded-xl"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <!-- Bagian Kelola Urutan Gambar & Primary -->
            <div class="pt-6 border-t border-gray-100">
                <label class="block text-sm font-bold text-gray-900 mb-4">Galeri Gambar & Urutan</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 mb-6">
                    <?php foreach($images as $img): ?>
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-3 flex flex-col items-center">
                            <div class="relative group rounded-lg overflow-hidden border border-gray-200 w-full aspect-square mb-3">
                                <img src="../../assets/images/products/<?= $img['image_path'] ?>" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <button type="button" onclick="deleteImage(<?= $img['id'] ?>)" class="bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition" title="Hapus Gambar">
                                        🗑️
                                    </button>
                                </div>
                            </div>
                            <div class="w-full space-y-2">
                                <label class="flex items-center text-sm font-bold text-gray-900 cursor-pointer p-1 bg-white border border-gray-200 rounded-lg w-full justify-center hover:bg-blue-50 transition">
                                    <input type="radio" name="primary_image" value="<?= $img['id'] ?>" <?= $img['is_primary'] ? 'checked' : '' ?> class="mr-2 text-blue-600 focus:ring-blue-500">
                                    Gambar Utama
                                </label>
                                <div class="flex items-center justify-between px-1">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Urutan:</span>
                                    <input type="number" name="sort_order[<?= $img['id'] ?>]" value="<?= $img['sort_order'] ?>" class="w-16 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-blue-500 text-center font-bold text-gray-900">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($images)): ?>
                        <div class="col-span-full text-sm text-gray-500 italic p-4 bg-gray-50 rounded-xl text-center">Belum ada gambar untuk produk ini.</div>
                    <?php endif; ?>
                </div>

                <label class="block text-sm font-medium text-gray-700 mb-2">+ Tambah Gambar Baru</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-2xl bg-gray-50 hover:bg-gray-100 transition">
                    <div class="space-y-2 text-center">
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 px-3 py-1 border shadow-sm">
                                <span>Pilih gambar tambahan...</span>
                                <input id="file-upload" name="product_images[]" type="file" class="sr-only" multiple accept="image/*">
                            </label>
                        </div>
                    </div>
                </div>
                <div id="file-list" class="mt-3 text-sm text-gray-600 flex flex-wrap gap-2"></div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold text-lg transition shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor.create( document.querySelector('#description_editor'), {
        toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'insertTable', 'blockQuote', 'undo', 'redo' ]
    }).catch( error => console.error(error) );

    document.getElementById('file-upload').addEventListener('change', function(e) {
        const fileList = document.getElementById('file-list');
        fileList.innerHTML = '';
        for (let i = 0; i < this.files.length; i++) {
            const span = document.createElement('span');
            span.className = 'bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold';
            span.textContent = this.files[i].name;
            fileList.appendChild(span);
        }
    });

    function deleteImage(imageId) {
        if(confirm('Yakin ingin menghapus gambar ini?')) {
            window.location.href = `delete_image.php?id=${imageId}&product_id=<?= $product['id'] ?>`;
        }
    }
</script>

<?php require_once '../../includes/footer.php'; ?>