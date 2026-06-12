<?php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, lempar ke halaman depan
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validasi Kelengkapan
    if ($fullName !== '' && $email !== '' && $username !== '' && $password !== '' && $confirmPassword !== '') {
        // Validasi Password Match
        if ($password !== $confirmPassword) {
            $error = "Konfirmasi password tidak cocok!";
        } else {
            // Cek apakah username ATAU email sudah digunakan
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->fetch()) {
                $error = "Username atau Email sudah terdaftar. Silakan gunakan yang lain.";
            } else {
                // Insert user baru
                $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password, role) VALUES (?, ?, ?, ?, 'user')");
                if ($stmt->execute([$fullName, $username, $email, $password])) {
                    $success = "Registrasi berhasil! Silakan masuk dengan akun baru Anda.";
                } else {
                    $error = "Terjadi kesalahan sistem, coba lagi nanti.";
                }
            }
        }
    } else {
        $error = "Mohon isi seluruh data dengan lengkap.";
    }
}

require_once '../includes/header.php';
?>

<div class="min-h-[80vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-sm border border-gray-100">
        <div>
            <div class="text-center text-4xl mb-4">🍌</div>
            <h2 class="text-center text-3xl font-bold text-gray-900">Buat Akun Banana ID</h2>
        </div>
        
        <form class="mt-8 space-y-6" method="POST">
            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm font-medium text-center"><?= $error ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="bg-green-50 text-green-600 p-4 rounded-xl text-sm font-medium text-center"><?= $success ?></div>
            <?php endif; ?>
            
            <div class="space-y-4">
                <input name="full_name" type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Nama Lengkap">
                <input name="email" type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Alamat Email Valid">
                <input name="username" type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Pilih Username">
                
                <div class="relative">
                    <input id="regPassword" name="password" type="password" required class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Buat Password">
                    <button type="button" onclick="togglePassword('regPassword', this)" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </button>
                </div>
                
                <div class="relative">
                    <input id="regConfirmPassword" name="confirm_password" type="password" required class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-blue-500 bg-gray-50" placeholder="Konfirmasi Password">
                    <button type="button" onclick="togglePassword('regConfirmPassword', this)" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="w-full py-3 px-4 rounded-xl text-white bg-blue-600 hover:bg-blue-700 transition font-medium">Daftar Akun Baru</button>
            <p class="text-center text-sm text-gray-500 mt-4">
                Sudah punya akun? <a href="login.php" class="text-blue-600 hover:underline">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const svg = btn.querySelector('svg');
        if (input.type === 'password') {
            input.type = 'text';
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
        } else {
            input.type = 'password';
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
    }
</script>

<?php require_once '../includes/footer.php'; ?>