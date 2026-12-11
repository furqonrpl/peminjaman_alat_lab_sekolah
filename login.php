<?php // login.php
require_once __DIR__ . '/includes/fungsi.php';
$base = '';
$judul_halaman = 'Login';

if (isset($_SESSION['user_id'])) {
    pindah('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_id = trim($_POST['nis'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login_id === '' || $password === '') {
        $error = 'NIS / Nama dan password wajib diisi.';
    } else {
        $kandidat = ambil_semua("SELECT * FROM users WHERE nis = '" . esc($login_id) . "' OR nama = '" . esc($login_id) . "'");
        $user_valid = null;

        foreach ($kandidat as $u) {
            if ($password === $u['password']) {
                $user_valid = $u;
                break;
            }
        }

        if ($user_valid) {
            $_SESSION['user_id'] = $user_valid['id'];
            $_SESSION['nama']    = $user_valid['nama'];
            $_SESSION['nis']     = $user_valid['nis'];
            $_SESSION['kelas']   = $user_valid['kelas'];
            $_SESSION['role']    = $user_valid['role'];
            pindah('index.php');
        }
        $error = 'NIS / Nama atau password salah.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-boxes-stacked fs-3"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Peminjaman Lab Sekolah</h3>
                    <p class="text-muted small mb-0">Masuk menggunakan NIS atau Nama Lengkap</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= h($error) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIS / Nama</label>
                        <input type="text" name="nis" class="form-control form-control-lg" required value="<?= h($_POST['nis'] ?? '') ?>" placeholder="Contoh: nis atau nama">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="inputPassword" class="form-control form-control-lg" required placeholder="Masukkan password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Masuk</button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Siswa belum punya akun?</span>
                    <a href="register.php" class="text-decoration-none fw-bold">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
