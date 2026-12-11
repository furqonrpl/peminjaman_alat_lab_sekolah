<?php
// Pintu masuk utama: arahkan sesuai session login
require_once __DIR__ . '/includes/fungsi.php';

if (!isset($_SESSION['user_id'])) {
    pindah('login.php');
}

pindah($_SESSION['role'] === 'admin' ? 'admin/peminjaman.php' : 'peminjam/katalog.php');
