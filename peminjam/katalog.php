<?php // peminjam/katalog.php
require_once __DIR__ . '/../includes/fungsi.php';
$base = '../';
$judul_halaman = 'Katalog Alat Lab';
wajib_peminjam($base);

$kata_cari = trim($_GET['cari'] ?? '');
$where = $kata_cari !== '' ? "WHERE nama_barang LIKE '%" . esc($kata_cari) . "%'" : '';
$daftar_barang = ambil_semua("SELECT * FROM barang $where ORDER BY nama_barang ASC");

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold m-0">Katalog Alat Lab</h2>
        <p class="text-muted small m-0">Pilih peralatan yang tersedia untuk diajukan peminjaman</p>
    </div>
</div>

<form method="get" class="card shadow-sm border-0 mb-4 p-3">
    <div class="row g-2">
        <div class="col-md-10">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama alat..." value="<?= h($kata_cari) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
            </button>
        </div>
    </div>
</form>

<?php if (!$daftar_barang): ?>
    <div class="alert alert-warning">Alat tidak ditemukan.</div>
<?php endif; ?>

<div class="row g-4">
<?php foreach ($daftar_barang as $barang):
    $terpakai = jumlah_terpakai($barang['id']);
    $sisa = max(0, $barang['stok'] - $terpakai);
?>
    <div class="col-md-4 col-sm-6">
        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
            <?php if ($barang['foto']): ?>
                <img src="../assets/uploads/<?= h($barang['foto']) ?>" class="card-img-top foto-barang" alt="<?= h($barang['nama_barang']) ?>">
            <?php else: ?>
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center foto-barang">
                    <i class="fa-solid fa-image fs-1 opacity-50"></i>
                </div>
            <?php endif; ?>

            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <h5 class="card-title fw-bold m-0"><?= h($barang['nama_barang']) ?></h5>
                    <span class="badge <?= $sisa > 0 ? 'bg-success' : 'bg-danger' ?>">
                        <?= $sisa > 0 ? 'Tersedia' : 'Habis' ?>
                    </span>
                </div>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Total Stok</span>
                        <b><?= (int)$barang['stok'] ?> unit</b>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Tersedia Sekarang</span>
                        <b class="<?= $sisa > 0 ? 'text-primary' : 'text-danger' ?>"><?= $sisa ?> unit</b>
                    </li>
                </ul>
            </div>

            <div class="card-footer bg-white border-0 p-3 pt-0">
                <?php if ($sisa > 0): ?>
                    <a href="ajukan.php?id=<?= $barang['id'] ?>" class="btn btn-primary w-100 fw-bold">
                        <i class="fa-solid fa-hand-holding-hand me-1"></i> Ajukan Pinjam
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary w-100 fw-bold" disabled>Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
