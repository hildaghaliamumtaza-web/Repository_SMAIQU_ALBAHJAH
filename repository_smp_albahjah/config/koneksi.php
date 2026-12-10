<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_repo_mtk_albahjah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Ambil data pengaturan sekolah secara global
$q_setting = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1");
$sekolah = mysqli_fetch_assoc($q_setting);
if (!$sekolah) {
    $sekolah = [
        'nama_sekolah' => 'SMP Islam Qurani Al-Bahjah',
        'alamat_sekolah' => 'Jl. Pangeran Cakrabuana No. 179, Blok Gudang Air, Desa Sendang, Kecamatan Sumber, Kabupaten Cirebon, Jawa Barat 45611',
        'deskripsi_singkat' => 'Repositori Digital Materi Pembelajaran Matematika SMP.',
        'logo' => 'default_logo.svg'
    ];
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
?>
