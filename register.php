<?php // register.php
require_once __DIR__ . '/includes/fungsi.php';
$base = '';
$judul_halaman = 'Daftar Akun Siswa';

if (isset($_SESSION['user_id'])) {
    pindah('index.php');
}

$error = '';
$daftar_kelas = [
  'Kelas 10 (X)' => ['X PPLG', 'X DKV', 'X MPLB'],  
  'Kelas 11 (XI)' => ['XI RPL', 'XI DKV', 'XI OTKP'],
  'Kelas 12 (XII)' => ['XII RPL', 'XII DKV', 'XII OTKP'],
];
$semua_kelas = array_merge(...array_values($daftar_kelas));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nis = trim($_POST['nis'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang_password = $_POST['ulang_password'] ?? '';

    if ($nama === '') {
        $error = 'Nama lengkap wajib diisi.';
    } elseif ($nis === '') {
        $error = 'NIS wajib diisi.';
    } elseif (strtolower($nis) === 'admin') {
        $error = 'NIS tidak valid.';
    } elseif (!in_array($kelas, $semua_kelas, true)) {
        $error = 'pilih kelas!';
    } elseif (strlen($password) < 4) {
        $error = 'Password minimal 4 karakter.';
    } elseif ($password !== $ulang_password) {
        $error = 'Ulangi password tidak sama.';
    } elseif (ambil_satu("SELECT id FROM users WHERE nis = '" . esc($nis) . "'")) {
        $error = 'NIS sudah terdaftar. Silakan langsung login.';
    } else {
        jalankan("INSERT INTO users (nama, nis, kelas, password, role)
                  VALUES ('" . esc($nama) . "', '" . esc($nis) . "', '" . esc($kelas) . "', '" . esc($password) . "', 'peminjam')");
        set_pesan('Pendaftaran berhasil! Silakan masuk menggunakan NIS dan password Anda.');
        pindah('login.php');
    }
}

require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Registrasi Akun Siswa</h3>
                    <p class="text-muted small mb-0">Lengkapi data diri untuk meminjam peralatan lab</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= h($error) ?></div>
                <?php endif; ?>

                <form method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required value="<?= h($_POST['nama'] ?? '') ?>" placeholder="Contoh: Muhammad Furqon">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NIS</label>
                        <input type="text" name="nis" class="form-control" required value="<?= h($_POST['nis'] ?? '') ?>" placeholder="Contoh: 2024001">
                    </div>


                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Kelas</label>
                      <select name="kelas" class="form-select" required>
                        <option value=""> pilih kelas </option>
                        <?php foreach ($daftar_kelas as $tingkat => $list): ?>
                          <optgroup label="<?= h($tingkat) ?>">
                            <?php foreach ($list as $k): ?>
                              <option value="<?= h($k) ?>" <?= ($_POST['kelas'] ?? '') === $k ? 'selected' : '' ?>>
                                <?= h($k) ?>
                              </option>
                            <?php endforeach; ?>
                          </optgroup>
                        <?php endforeach; ?>
                      </select>
                    </div>                   
                    

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 4 karakter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ulangi Password</label>
                        <input type="password" name="ulang_password" class="form-control" required placeholder="Ketik ulang password">
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Daftar Sekarang</button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Sudah punya akun?</span>
                    <a href="login.php" class="text-decoration-none fw-bold">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
