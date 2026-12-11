<?php // admin/barang.php
require_once __DIR__ . '/../includes/fungsi.php';
$base = '../';
$judul_halaman = 'Data Barang';
wajib_admin($base);

$folder_upload = __DIR__ . '/../assets/uploads/';

function unggah_foto($folder, &$error) {
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Foto gagal diunggah.';
        return false;
    }
    $eks = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if (!in_array($eks, ['jpg', 'jpeg', 'png', 'webp'])) {
        $error = 'Format foto harus JPG, PNG, atau WEBP.';
        return false;
    }
    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $error = 'Ukuran foto maksimal 2 MB.';
        return false;
    }
    $nama = time() . '_' . mt_rand(1000, 9999) . '.' . $eks;
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama)) {
        $error = 'Gagal menyimpan file foto.';
        return false;
    }
    return $nama;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $id   = (int)($_POST['barang_id'] ?? 0);
        $nama = trim($_POST['nama_barang'] ?? '');
        $stok = (int)($_POST['stok'] ?? 0);
        $error = '';

        $lama = $id ? ambil_satu("SELECT * FROM barang WHERE id = $id") : null;
        if ($nama === '') {
            $error = 'Nama barang wajib diisi.';
        } elseif ($stok < 0) {
            $error = 'Stok tidak boleh kurang dari 0.';
        } elseif ($id && $stok < jumlah_terpakai($id)) {
            $error = 'Stok total tidak boleh kurang dari jumlah barang yang sedang dipinjam (' . jumlah_terpakai($id) . ' unit).';
        }

        $foto = '';
        if ($error === '') {
            $foto = unggah_foto($folder_upload, $error);
        }

        if ($error !== '') {
            set_pesan($error, 'error');
            pindah($id ? "barang.php?ubah=$id" : 'barang.php');
        }

        if ($id) {
            $bag_foto = '';
            if ($foto !== '') {
                $bag_foto = ", foto = '" . esc($foto) . "'";
                if (!empty($lama['foto'])) {
                    @unlink($folder_upload . $lama['foto']);
                }
            }
            jalankan("UPDATE barang SET nama_barang = '" . esc($nama) . "', stok = $stok $bag_foto WHERE id = $id");
            set_pesan('Data barang berhasil diperbarui.');
        } else {
            $f_sql = ($foto === '') ? 'NULL' : "'" . esc($foto) . "'";
            jalankan("INSERT INTO barang (nama_barang, stok, foto) VALUES ('" . esc($nama) . "', $stok, $f_sql)");
            set_pesan('Barang baru berhasil ditambahkan.');
        }
        pindah('barang.php');
    }

    if ($aksi === 'hapus') {
        $id = (int)($_POST['barang_id'] ?? 0);
        $hitung = ambil_satu("SELECT COUNT(*) AS total FROM peminjaman WHERE barang_id = $id");
        if ($hitung['total'] > 0) {
            set_pesan('Barang tidak dapat dihapus karena memiliki riwayat peminjaman.', 'error');
        } else {
            $b = ambil_satu("SELECT foto FROM barang WHERE id = $id");
            if (!empty($b['foto'])) {
                @unlink($folder_upload . $b['foto']);
            }
            jalankan("DELETE FROM barang WHERE id = $id");
            set_pesan('Barang berhasil dihapus.');
        }
        pindah('barang.php');
    }
}

$daftar_barang = ambil_semua("SELECT * FROM barang ORDER BY nama_barang ASC");
$ubah = isset($_GET['ubah']) ? ambil_satu("SELECT * FROM barang WHERE id = " . (int)$_GET['ubah']) : null;
$isi = $ubah ?? ['id' => 0, 'nama_barang' => '', 'stok' => 1, 'foto' => ''];

require __DIR__ . '/../includes/header.php';
?>
<h2 class="fw-bold mb-4">Data Barang Lab</h2>

<div class="card shadow-sm border-0 mb-4 rounded-4">
    <div class="card-header bg-primary text-white fw-bold rounded-top-4">
        <i class="fa-solid fa-<?= $ubah ? 'pen-to-square' : 'plus' ?> me-2"></i>
        <?= $ubah ? 'Ubah Data Barang' : 'Tambah Barang Baru' ?>
    </div>
    <div class="card-body p-4">
        <form method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="barang_id" value="<?= $isi['id'] ?>">

            <div class="col-md-5">
                <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" name="nama_barang" class="form-control" required value="<?= h($isi['nama_barang']) ?>" placeholder="Contoh: Kamera Canon EOS 100D">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Stok Total <span class="text-danger">*</span></label>
                <input type="number" name="stok" class="form-control" min="0" required value="<?= (int)$isi['stok'] ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Foto Barang <small class="text-muted fw-normal">(Opsional, maks 2MB)</small></label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div class="col-12 mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-bold px-4">
                    <i class="fa-solid fa-save me-1"></i> Simpan
                </button>
                <?php if ($ubah): ?>
                    <a href="barang.php" class="btn btn-light border fw-bold px-4">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="table-wrapper">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="50">No</th>
                <th width="80">Foto</th>
                <th>Nama Barang</th>
                <th>Stok Total</th>
                <th>Tersedia</th>
                <th width="130">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_barang as $idx => $b):
                $pakai = jumlah_terpakai($b['id']);
                $sisa  = max(0, $b['stok'] - $pakai);
            ?>
            <tr>
                <td><?= $idx + 1 ?></td>
                <td>
                    <?php if ($b['foto']): ?>
                        <img src="../assets/uploads/<?= h($b['foto']) ?>" class="foto-kecil shadow-sm" alt="<?= h($b['nama_barang']) ?>">
                    <?php else: ?>
                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width:50px; height:50px;">
                            <i class="fa-solid fa-image"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td class="fw-bold"><?= h($b['nama_barang']) ?></td>
                <td><?= (int)$b['stok'] ?> unit</td>
                <td>
                    <span class="badge <?= $sisa > 0 ? 'bg-primary' : 'bg-danger' ?>"><?= $sisa ?> unit</span>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="barang.php?ubah=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary" title="Ubah">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form method="post" data-konfirmasi="Yakin ingin menghapus barang ini?">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="barang_id" value="<?= $b['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; if (!$daftar_barang): ?>
            <tr><td colspan="6" class="text-center text-muted p-4">Belum ada data barang.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
