<?php
// Koneksi database + fungsi bantu. Dipakai semua halaman (kecuali setup.php)
session_start();
mysqli_report(MYSQLI_REPORT_OFF); // error SQL tidak melempar exception (agar bisa didemokan)
$db = @new mysqli('localhost', 'root', '', 'lab_xss_sqli');
if ($db->connect_errno) {
    die('Database belum dibuat. Jalankan <a href="setup.php">setup.php</a> terlebih dahulu.');
}
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function require_login() {
    if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
// Terjemahan pesan kesalahan MySQL ke bahasa Indonesia
function pesan_sql($db) {
    switch ($db->errno) {
        case 1064: return 'Sintaks SQL tidak valid (kode 1064). Query gagal dijalankan.';
        case 1222: return 'Jumlah kolom pada query gabungan (UNION) tidak sama (kode 1222).';
        case 1054: return 'Kolom yang dimaksud tidak ditemukan (kode 1054).';
        case 1146: return 'Tabel yang dimaksud tidak ditemukan (kode 1146).';
        default:   return 'Terjadi kesalahan pada query (kode ' . $db->errno . ').';
    }
}
