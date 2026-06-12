<?php
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$folder_name = "banana.tech"; // Sesuaikan nama folder Anda

define('BASE_URL', $protocol . "://" . $host . "/" . $folder_name);

$host = '127.0.0.1';
$db   = 'banana_inc_db';
$user = 'root'; // Default XAMPP/Laragon
$pass = '';     // Kosongkan jika pakai XAMPP default

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>