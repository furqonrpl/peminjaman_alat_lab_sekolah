<?php // peminjam/ajukan.php
require_once __DIR__ . '/../includes/fungsi.php';
$base = '../';
$judul_halaman = 'Ajukan Peminjaman';
wajib_peminjam($base);

$barang_id = (int)($_GET['id'] ?? $_POST['barang_id'] ?? 0);
$barang = ambil_satu("SELECT * FROM barang WHERE id = $barang_id");
if (!$barang) {
    set_pesan('Alat tidak ditemukan.', 'error');
    pindah('katalog.php');
}

$sedang_kirim = ($_SERVER['REQUEST_METHOD'] === 'POST');
if ($sedang_kirim) {
    mysqli_begin_transaction($koneksi);
    ambil_satu("SELECT id FROM barang WHERE id = $barang_id FOR UPDATE");
}

$sisa = max(0, $barang['stok'] - jumlah_terpakai($barang_id));
$error = '';

if ($sedang_kirim) {
    $jumlah          = (int)($_POST['jumlah'] ?? 0);
    $tanggal_pinjam  = $_POST['tanggal_pinjam'] ?? '';
    $tanggal_kembali = $_POST['tanggal_kembali'] ?? '';
    $keterangan      = trim($_POST['keterangan'] ?? '');
    $pola_tgl        = '/^\d{4}-\d{2}-\d{2}$/';

    if ($jumlah < 1 || $jumlah > $sisa) {
        $error = "Jumlah pinjam harus antara 1 sampai $sisa unit.";
    } elseif (!preg_match($pola_tgl, $tanggal_pinjam) || !preg_match($pola_tgl, $tanggal_kembali)) {
        $error = 'Tanggal pinjam dan batas kembali wajib diisi.';
    } elseif ($tanggal_pinjam < date('Y-m-d')) {
        $error = 'Tanggal pinjam tidak boleh sebelum hari ini.';
    } elseif ($tanggal_kembali < $tanggal_pinjam) {
        $error = 'Batas kembali tidak boleh sebelum tanggal pinjam.';
    }

    if ($error === '') {
        $user_id = (int)$_SESSION['user_id'];
        $ket_sql = $keterangan === '' ? 'NULL' : "'" . esc($keterangan) . "'";
        jalankan("INSERT INTO peminjaman (user_id, barang_id, jumlah, tanggal_pinjam, tanggal_kembali, keterangan, status)
                  VALUES ($user_id, $barang_id, $jumlah, '$tanggal_pinjam', '$tanggal_kembali', $ket_sql, 'pending')");
        mysqli_commit($koneksi);
        set_pesan('Pengajuan peminjaman berhasil dikirim. Silakan tunggu persetujuan admin.');
        pindah('riwayat.php');
    }

    mysqli_rollback($koneksi);
}

require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-primary text-white p-3 rounded-top-4">
                <h5 class="card-title m-0 fw-bold">
                    <i class="fa-solid fa-hand-holding-hand me-2"></i>Form Pengajuan Peminjaman
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border mb-4">
                    <?php if ($barang['foto']): ?>
                        <img src="../assets/uploads/<?= h($barang['foto']) ?>" class="foto-kecil" alt="<?= h($barang['nama_barang']) ?>">
                    <?php else: ?>
                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                            <i class="fa-solid fa-box"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h6 class="fw-bold mb-1"><?= h($barang['nama_barang']) ?></h6>
                        <span class="small text-muted">Sisa stok tersedia: <b class="text-primary"><?= $sisa ?> unit</b></span>
                    </div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= h($error) ?></div>
                <?php endif; ?>

                <?php if ($sisa < 1): ?>
                    <div class="alert alert-warning text-center fw-bold">Stok alat ini sedang habis dipinjam.</div>
                    <a class="btn btn-secondary w-100 fw-bold" href="katalog.php">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Katalog
                    </a>
                <?php else: ?>
                    <form method="post">
                        <input type="hidden" name="barang_id" value="<?= $barang_id ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Pinjam <span class="text-danger">*</span></label>
                            <div class="input-group" style="max-width: 160px;">
                                <button class="btn btn-outline-secondary tombol-jumlah" type="button" data-target="jumlah" data-ubah="-1">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <input type="number" id="jumlah" name="jumlah" class="form-control text-center fw-bold" min="1" max="<?= $sisa ?>" value="<?= h($_POST['jumlah'] ?? 1) ?>" readonly>
                                <button class="btn btn-outline-secondary tombol-jumlah" type="button" data-target="jumlah" data-ubah="1">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" min="<?= date('Y-m-d') ?>" required value="<?= h($_POST['tanggal_pinjam'] ?? date('Y-m-d')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Batas Kembali <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="form-control" min="<?= date('Y-m-d') ?>" required value="<?= h($_POST['tanggal_kembali'] ?? date('Y-m-d')) ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Keterangan <small class="text-muted fw-normal">(Opsional)</small></label>
                            <textarea name="keterangan" rows="3" class="form-control" placeholder="Contoh: Untuk praktik jaringan / dokumentasi kelas..."><?= h($_POST['keterangan'] ?? '') ?></textarea>
                        </div>


                        <div class="d-flex gap-2">
                            <a href="katalog.php" class="btn btn-light border flex-fill fw-bold">Batal</a>
                            <button type="submit" class="btn btn-primary flex-fill fw-bold">
                                <i class="fa-solid fa-paper-plane me-1"></i> Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
