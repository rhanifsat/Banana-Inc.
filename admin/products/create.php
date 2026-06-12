<?php
require_once '../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

require_once '../../includes/header.php';
?>

<!-- Tambahan styling agar ruang ketik editor lebih luas -->
<style>
    .ck-editor__editable[role="textbox"] {
        min-height: 300px;
        border-radius: 0 0 0.75rem 0.75rem !important;
    }
    .ck-toolbar {
        border-radius: 0.75rem 0.75rem 0 0 !important;
        background-color: #f9fafb !important;
    }
</style>

<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Tambah Produk Baru</h1>
        <a href="../index.php" class="text-gray-500 hover:text-gray-700 font-medium transition">← Kembali</a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <form action="process.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="action" value="create">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50" placeholder="Contoh: BananaPhone 15 Pro">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50">
                        <option value="">Pilih Kategori...</option>
                        <option value="Smartphone">Smartphone</option>
                        <option value="Tablet">Tablet</option>
                        <option value="Laptop">Laptop</option>
                        <option value="Smartwatch">Smartwatch</option>
                        <option value="Aksesoris">Aksesoris</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Contoh: 15000000">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok Awal</label>
                    <input type="number" name="stock" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Contoh: 50">
                </div>
            </div>
            
            <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100 mt-6">
                <div class="flex items-center justify-between mb-4">
                    <label class="flex items-center text-sm font-bold text-blue-900 cursor-pointer">
                        <input type="checkbox" name="is_hero" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300 mr-3">
                        Tampilkan di Hero Banner Halaman Utama
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-blue-800 mb-2">Slogan Singkat (Muncul di Banner)</label>
                    <input type="text" name="slogan" class="w-full px-4 py-3 border border-blue-200 rounded-xl focus:ring-blue-500 bg-white" placeholder="Contoh: Performa tak tertandingi di ujung jari Anda.">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Lengkap Produk</label>
                <!-- Menambahkan ID 'description_editor' untuk menempelkan CKEditor -->
                <textarea name="description" id="description_editor" class="w-full border border-gray-300 rounded-xl" placeholder="Tuliskan spesifikasi, fitur, dan detail produk..."></textarea>
                <p class="text-xs text-gray-500 mt-2">Anda dapat menggunakan tabel dan *bullet points* untuk menjabarkan spesifikasi secara rapi.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Galeri Foto Produk (Rasio 1:1, Bisa lebih dari satu)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-2xl bg-gray-50 hover:bg-gray-100 transition">
                    <div class="space-y-2 text-center">
                        <div class="text-4xl">📸</div>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 px-3 py-1 border shadow-sm">
                                <span>Pilih banyak file sekaligus</span>
                                <input id="file-upload" name="product_images[]" type="file" class="sr-only" multiple accept="image/*">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, JPEG up to 2MB per file</p>
                    </div>
                </div>
                <div id="file-list" class="mt-3 text-sm text-gray-600 flex flex-wrap gap-2"></div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold text-lg transition shadow-md">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script CKEditor 5 -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    // Memasang CKEditor ke Textarea Deskripsi
    ClassicEditor
        .create( document.querySelector( '#description_editor' ), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'insertTable', 'blockQuote', 'undo', 'redo' ]
        } )
        .catch( error => {
            console.error( error );
        } );

    // Tampilkan list file yang dipilih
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
</script>

<?php require_once '../../includes/footer.php'; ?>