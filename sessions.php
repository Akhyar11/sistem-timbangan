<?php
// session_save_path(__DIR__ . '/sessions');

// Selalu letakkan session_start() di paling atas
session_start();

// Cek apakah session untuk ID login sudah ada atau belum
// Ini adalah pengecekan utama
if (!isset($_SESSION['login_id'])) {
    // Jika tidak ada, paksa pengguna kembali ke halaman login
    header("location ./index.php");
    exit(); // Hentikan eksekusi skrip
}

// Jika lolos pengecekan di atas, berarti pengguna sudah login.
// Ambil data dari session dan masukkan ke variabel untuk digunakan di halaman ini.
$akun_nama    = $_SESSION['akun_nama'];
$login_nama   = $_SESSION['login_nama'];
$login_id     = $_SESSION['login_id'];
$penimbang_id = $_SESSION['penimbang_id'];
$jenis_kel    = $_SESSION['jenis_kel'];
$login_role   = $_SESSION['login_role'];

// Variabel $id_user_login yang Anda komentari bisa dihilangkan jika tidak terpakai.
?>