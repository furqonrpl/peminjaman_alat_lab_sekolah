<?php // peminjam/riwayat.php
require_once __DIR__ . '/../includes/fungsi.php';
$base = '../';
$judul_halaman = 'Riwayat Peminjaman';
wajib_peminjam($base);

$user_id = (int)$_SESSION['user_id'];
$daftar_peminjaman = ambil_semua("SELECT p.*, b.nama_barang
                                  FROM peminjaman p
                                  JOIN barang b ON b.id = p.barang_id
                                  WHERE p.user_id = $user_id
                                  ORDER BY p.id DESC");

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0">Riwayat Peminjaman</h2>
        <p class="text-muted small m-0">Pantau status pengajuan dan jadwal pengembalian alat Anda</p>
    </div>
</div>

<?php if (!$daftar_peminjaman): ?>
    <div class="alert alert-info">
        Belum ada riwayat peminjaman. <a href="katalog.php" class="alert-link">Lihat katalog alat</a>
    </div>
<?php else: ?>
<div class="table-wrapper">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="50">No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_peminjaman as $idx => $p):
                [$teks_status, $kelas_badge] = label_status($p['status']);
                // Jika masih dipinjam & melewati batas kembali, tampilkan estimasi denda berjalan
                $denda_tampil = ($p['status'] === 'disetujui')
                    ? hitung_denda($p['tanggal_kembali'])
                    : (int)$p['denda'];
            ?>
            <tr>
                <td><?= $idx + 1 ?></td>
                <td>
                    <span class="fw-bold"><?= h($p['nama_barang']) ?></span>
                    <?php if (!empty($p['keterangan'])): ?>
                        <br><small class="text-muted"><?= h($p['keterangan']) ?></small>
                    <?php endif; ?>
                </td>
                <td><?= (int)$p['jumlah'] ?> unit</td>
                <td><?= tanggal_indonesia($p['tanggal_pinjam']) ?></td>
                <td>
                    <?= tanggal_indonesia($p['tanggal_kembali']) ?>
                    <?php if ($p['status'] === 'dikembalikan' && !empty($p['tanggal_dikembalikan'])): ?>
                        <br><small class="text-success">Kembali: <?= tanggal_indonesia($p['tanggal_dikembalikan']) ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge <?= $kelas_badge ?>"><?= $teks_status ?></span>
                    <?php if (!empty($p['catatan_admin'])): ?>
                        <br><small class="text-muted">Catatan: <?= h($p['catatan_admin']) ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($denda_tampil > 0): ?>
                        <span class="text-danger fw-bold"><?= format_rupiah($denda_tampil) ?></span>
                        <?php if ($p['status'] === 'disetujui'): ?>
                            <br><small class="text-danger">(Berjalan)</small>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted">Rp 0</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; require __DIR__ . '/../includes/footer.php'; ?>
