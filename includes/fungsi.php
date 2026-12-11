<?php
require_once __DIR__ . '/../config/koneksi.php';

// Tarif denda keterlambatan: Rp 1.000 per hari
define('TARIF_DENDA_PER_HARI', 1000);

// ===== Helper Database =====
function esc($teks) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, (string)$teks);
}

function ambil_semua($sql) {
    global $koneksi;
    $hasil = mysqli_query($koneksi, $sql);
    if (!$hasil) {
        die('Query gagal: ' . mysqli_error($koneksi));
    }
    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

function ambil_satu($sql) {
    $baris = ambil_semua($sql);
    return $baris ? $baris[0] : null;
}

function jalankan($sql) {
    global $koneksi;
    $hasil = mysqli_query($koneksi, $sql);
    if (!$hasil) {
        die('Query gagal: ' . mysqli_error($koneksi));
    }
    return $hasil;
}

// ===== Helper Tampilan & Format =====
function h($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function tanggal_indonesia($tanggal) {
    if (!$tanggal) {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    $ts = strtotime($tanggal);
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function format_rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function label_status($status) {
    $map = [
        'pending'      => ['MENUNGGU', 'bg-warning text-dark'],
        'disetujui'    => ['DISETUJUI', 'bg-primary'],
        'ditolak'      => ['DITOLAK', 'bg-danger'],
        'dikembalikan' => ['DIKEMBALIKAN', 'bg-success'],
    ];
    return $map[$status] ?? [strtoupper($status), 'bg-secondary'];
}

// ===== Flash Message & Redirect =====
function set_pesan($teks, $jenis = 'sukses') {
    $_SESSION['pesan'] = [$jenis, $teks];
}

function pindah($alamat) {
    header('Location: ' . $alamat);
    exit;
}

// ===== Proteksi Halaman Berdasarkan Role =====
function wajib_login($base) {
    if (!isset($_SESSION['user_id'])) {
        pindah($base . 'login.php');
    }
}

function wajib_peminjam($base) {
    wajib_login($base);
    if ($_SESSION['role'] !== 'peminjam') {
        pindah($base . 'admin/peminjaman.php');
    }
}

function wajib_admin($base) {
    wajib_login($base);
    if ($_SESSION['role'] !== 'admin') {
        pindah($base . 'peminjam/katalog.php');
    }
}

// ===== Logika Stok & Denda =====
// Stok terpakai = jumlah pada transaksi yang masih 'pending' atau 'disetujui'
function jumlah_terpakai($barang_id) {
    $barang_id = (int)$barang_id;
    $row = ambil_satu("SELECT COALESCE(SUM(jumlah), 0) AS total
                       FROM peminjaman
                       WHERE barang_id = $barang_id AND status IN ('pending', 'disetujui')");
    return (int)$row['total'];
}

function hitung_hari_telat($batas_kembali, $tanggal_aktual = null) {
    if ($tanggal_aktual === null) {
        $tanggal_aktual = date('Y-m-d');
    }
    $selisih = (strtotime($tanggal_aktual) - strtotime($batas_kembali)) / 86400;
    return $selisih > 0 ? (int)floor($selisih) : 0;
}

function hitung_denda($batas_kembali, $tanggal_aktual = null) {
    return hitung_hari_telat($batas_kembali, $tanggal_aktual) * TARIF_DENDA_PER_HARI;
}
