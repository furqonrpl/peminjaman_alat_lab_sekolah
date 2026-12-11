<?php // admin/pengembalian.php
require_once __DIR__ . '/../includes/fungsi.php';
$base = '../';
$judul_halaman = 'Pengembalian Alat';
wajib_admin($base);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjaman_id = (int)($_POST['peminjaman_id'] ?? 0);
    $denda_raw     = $_POST['denda'] ?? '';
    $catatan_baru  = trim($_POST['catatan_admin'] ?? '');
    $peminjaman    = ambil_satu("SELECT * FROM peminjaman WHERE id = $peminjaman_id AND status = 'disetujui'");

    if (!$peminjaman) {
        set_pesan('Data peminjaman tidak ditemukan atau sudah dikembalikan.', 'error');
    } elseif ($denda_raw === '' || !is_numeric($denda_raw) || (int)$denda_raw < 0) {
        set_pesan('Nominal denda tidak valid (minimal Rp 0).', 'error');
    } else {
        $hari_ini   = date('Y-m-d');
        $hari_telat = hitung_hari_telat($peminjaman['tanggal_kembali'], $hari_ini);
        $denda      = (int)$denda_raw;

        $sql_catatan = $catatan_baru !== '' ? ", catatan_admin = '" . esc($catatan_baru) . "'" : '';

        jalankan("UPDATE peminjaman
                  SET status = 'dikembalikan',
                      tanggal_dikembalikan = '$hari_ini',
                      denda = $denda
                      $sql_catatan
                  WHERE id = $peminjaman_id");

        if ($denda > 0 && $hari_telat > 0) {
            set_pesan("Pengembalian dikonfirmasi (telat $hari_telat hari). Denda dibayar langsung: " . format_rupiah($denda));
        } elseif ($denda > 0) {
            set_pesan("Pengembalian dikonfirmasi dengan denda penyesuaian: " . format_rupiah($denda));
        } elseif ($hari_telat > 0) {
            set_pesan("Pengembalian dikonfirmasi (telat $hari_telat hari, denda disesuaikan menjadi Rp 0).");
        } else {
            set_pesan('Pengembalian berhasil dikonfirmasi tepat waktu (Denda Rp 0).');
        }
    }
    pindah('pengembalian.php');
}

$daftar_dipinjam = ambil_semua("SELECT p.*, b.nama_barang, u.nama AS nama_peminjam, u.nis, u.kelas
                                FROM peminjaman p
                                JOIN barang b ON b.id = p.barang_id
                                JOIN users u ON u.id = p.user_id
                                WHERE p.status = 'disetujui'
                                ORDER BY p.tanggal_kembali ASC");

require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4">
    <h2 class="fw-bold m-0">Pengembalian Alat</h2>
    <p class="text-muted small m-0">Konfirmasi pengembalian alat secara langsung (face-to-face) & sesuaikan denda jika diperlukan</p>
</div>

<div class="table-wrapper">
    <?php if (!$daftar_dipinjam): ?>
        <div class="p-5 text-center text-muted">
            <i class="fa-solid fa-circle-check fs-2 text-success mb-2 d-block"></i>
            Tidak ada alat yang sedang dipinjam saat ini.
        </div>
    <?php else: ?>
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="50">No</th>
                <th>Peminjam</th>
                <th>Barang & Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Kembali</th>
                <th width="220">Denda & Catatan</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_dipinjam as $idx => $p):
                $hari_telat     = hitung_hari_telat($p['tanggal_kembali']);
                $denda_otomatis = $hari_telat * TARIF_DENDA_PER_HARI;
            ?>
            <tr>
                <td><?= $idx + 1 ?></td>
                <td>
                    <b><?= h($p['nama_peminjam']) ?></b><br>
                    <small class="text-muted">NIS: <?= h($p['nis']) ?> &bull; <?= h($p['kelas'] ?? '-') ?></small>
                </td>
                <td>
                    <b><?= h($p['nama_barang']) ?></b> (<?= (int)$p['jumlah'] ?> unit)
                </td>
                <td><?= tanggal_indonesia($p['tanggal_pinjam']) ?></td>
                <td>
                    <?= tanggal_indonesia($p['tanggal_kembali']) ?>
                    <?php if ($hari_telat > 0): ?>
                        <br><span class="badge bg-danger mt-1">Telat <?= $hari_telat ?> Hari</span>
                    <?php else: ?>
                        <br><span class="badge bg-success mt-1">Aman</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="input-group input-group-sm mb-1">
                        <span class="input-group-text">Rp</span>
                        <input type="number"
                               name="denda"
                               form="form-kembali-<?= $p['id'] ?>"
                               class="form-control fw-bold <?= $denda_otomatis > 0 ? 'text-danger' : '' ?>"
                               min="0"
                               value="<?= $denda_otomatis ?>"
                               required>
                    </div>
                    <input type="text"
                           name="catatan_admin"
                           form="form-kembali-<?= $p['id'] ?>"
                           class="form-control form-control-sm"
                           placeholder="Alasan denda / catatan (opsional)">
                </td>
                <td>
                    <form id="form-kembali-<?= $p['id'] ?>" method="post" onsubmit="return konfirmasiKembali(this);">
                        <input type="hidden" name="peminjaman_id" value="<?= $p['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success w-100 fw-bold">
                            <i class="fa-solid fa-check me-1"></i> Konfirmasi Kembali
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>
function konfirmasiKembali(form) {
    const inputDenda = document.querySelector('input[name="denda"][form="' + form.id + '"]');
    const nominal = inputDenda ? (parseInt(inputDenda.value, 10) || 0) : 0;
    const formatRp = 'Rp ' + nominal.toLocaleString('id-ID');
    if (nominal > 0) {
        return confirm('Konfirmasi pengembalian alat ini? Pastikan siswa telah membayar denda sebesar ' + formatRp + '.');
    }
    return confirm('Konfirmasi pengembalian alat ini tanpa denda (Rp 0)?');
}
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
