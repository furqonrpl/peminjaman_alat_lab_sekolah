<?php
// Pengaturan koneksi database MariaDB / MySQL (XAMPP)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'db_peminjaman_lab';

date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_nama);
if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($koneksi, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
