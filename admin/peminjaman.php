<?php
require_once __DIR__ . '/../includes/fungsi.php';
$base = '../';
$judul_halaman = 'Permintaan Peminjaman';
wajib_admin($base);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjaman_id = (int)($_POST['peminjaman_id'] ?? 0);
    $keputusan     = $_POST['keputusan'] ?? '';
    $catatan       = trim($_POST['catatan_admin'] ?? '');
    $peminjaman    = ambil_satu("SELECT * FROM peminjaman WHERE id = $peminjaman_id AND status = 'pending'");

    if (!$peminjaman || !in_array($keputusan, ['setujui', 'tolak'], true)) {
        set_pesan('Data pengajuan tidak valid atau sudah diproses.', 'error');
        pindah('peminjaman.php');
    }

    if ($keputusan === 'setujui') {
        $barang = ambil_satu("SELECT stok,
                              (stok - COALESCE((SELECT SUM(jumlah) FROM peminjaman WHERE barang_id = barang.id AND status = 'disetujui'), 0)) AS tersedia
                              FROM barang WHERE id = " . (int)$peminjaman['barang_id']);

        if (!$barang || (int)$barang['tersedia'] < (int)$peminjaman['jumlah']) {
            set_pesan('Stok alat tersedia tidak mencukupi untuk menyetujui pengajuan ini.', 'error');
            pindah('peminjaman.php');
        }

        $catatan_sql = $catatan !== '' ? "'" . esc($catatan) . "'" : "NULL";
        jalankan("UPDATE peminjaman SET status = 'disetujui', catatan_admin = $catatan_sql WHERE id = $peminjaman_id");
        set_pesan('Pengajuan peminjaman berhasil disetujui.');
    } else {
        $catatan_sql = $catatan !== '' ? "'" . esc($catatan) . "'" : "NULL";
        jalankan("UPDATE peminjaman SET status = 'ditolak', catatan_admin = $catatan_sql WHERE id = $peminjaman_id");
        set_pesan('Pengajuan peminjaman telah ditolak.');
    }

    pindah('peminjaman.php');
}

$daftar_peminjaman = ambil_semua("SELECT p.*, b.nama_barang, u.nama AS nama_peminjam, u.nis, u.kelas
                                  FROM peminjaman p
                                  JOIN barang b ON b.id = p.barang_id
                                  JOIN users u ON u.id = p.user_id
                                  ORDER BY FIELD(p.status, 'pending', 'disetujui', 'dikembalikan', 'ditolak'), p.id DESC");

require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4">
    <h2 class="fw-bold m-0">Permintaan Peminjaman</h2>
    <p class="text-muted small m-0">Verifikasi dan setujui pengajuan peminjaman alat dari siswa</p>
</div>

<div class="table-wrapper">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="50">No</th>
                <th>Peminjam</th>
                <th>Barang & Jumlah</th>
                <th>Jadwal Pinjam</th>
                <th>Status</th>
                <th>Denda</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$daftar_peminjaman): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data pengajuan peminjaman.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($daftar_peminjaman as $idx => $p):
                if ($p['status'] === 'pending') {
                    $kelas_badge = 'bg-warning text-dark';
                    $teks_status = 'MENUNGGU';
                } elseif ($p['status'] === 'disetujui') {
                    $kelas_badge = 'bg-primary';
                    $teks_status = 'DISETUJUI';
                } elseif ($p['status'] === 'dikembalikan') {
                    $kelas_badge = 'bg-success';
                    $teks_status = 'DIKEMBALIKAN';
                } else {
                    $kelas_badge = 'bg-danger';
                    $teks_status = 'DITOLAK';
                }
            ?>
            <tr>
                <td><?= $idx + 1 ?></td>
                <td>
                    <b><?= h($p['nama_peminjam']) ?></b><br>
                    <small class="text-muted">NIS: <?= h($p['nis']) ?> &bull; <?= h($p['kelas'] ?? '-') ?></small>
                </td>
                <td>
                    <b><?= h($p['nama_barang']) ?></b> (<?= (int)$p['jumlah'] ?> unit)
                    <?php if (!empty($p['keterangan'])): ?>
                        <br><small class="text-muted">Ket: <?= h($p['keterangan']) ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <small><?= tanggal_indonesia($p['tanggal_pinjam']) ?> s/d <?= tanggal_indonesia($p['tanggal_kembali']) ?></small>
                </td>
                <td>
                    <span class="badge <?= $kelas_badge ?>"><?= $teks_status ?></span>
                </td>
                <td>
                    <?php if ($p['status'] === 'dikembalikan'): ?>
                        <?php if ((int)$p['denda'] > 0): ?>
                            <span class="fw-bold text-danger"><?= format_rupiah($p['denda']) ?></span>
                        <?php else: ?>
                            <span class="text-muted">Rp 0</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($p['status'] === 'pending'): ?>
                        <form method="post" class="d-flex flex-column gap-2">
                            <input type="hidden" name="peminjaman_id" value="<?= $p['id'] ?>">
                            <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Catatan opsional...">
                            <div class="btn-group w-100">
                                <button type="submit" name="keputusan" value="setujui" class="btn btn-sm btn-success fw-semibold">
                                    <i class="fa-solid fa-check me-1"></i> Setujui
                                </button>
                                <button type="submit" name="keputusan" value="tolak" class="btn btn-sm btn-danger fw-semibold">
                                    <i class="fa-solid fa-xmark me-1"></i> Tolak
                                </button>
                            </div>
                        </form>
                    <?php elseif ($p['status'] === 'disetujui'): ?>
                        <a href="pengembalian.php" class="btn btn-sm btn-outline-primary w-100 fw-semibold">
                            <i class="fa-solid fa-rotate-left me-1"></i> Proses Kembali
                        </a>
                    <?php else: ?>
                        <small class="text-muted"><?= h($p['catatan_admin'] ?? '-') ?></small>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
