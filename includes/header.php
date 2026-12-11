<?php // includes/header.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($judul_halaman ?? 'Peminjaman Alat Lab') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body class="bg-light">

<?php if (isset($_SESSION['user_id'])):
    $halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">
            <i class="fa-solid fa-boxes-stacked me-2"></i>peminjaman alat sekolah
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman_aktif === 'peminjaman.php' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>admin/peminjaman.php">Permintaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman_aktif === 'pengembalian.php' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>admin/pengembalian.php">Pengembalian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman_aktif === 'barang.php' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>admin/barang.php">Data Barang</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($halaman_aktif, ['katalog.php', 'ajukan.php']) ? 'active fw-semibold' : '' ?>" href="<?= $base ?>peminjam/katalog.php">Katalog Alat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman_aktif === 'riwayat.php' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>peminjam/riwayat.php">Riwayat</a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">
                    <i class="fa-solid fa-user me-1"></i>
                    <?= h($_SESSION['nama']) ?>
                    <?php if (!empty($_SESSION['kelas'])): ?>
                        <span class="opacity-75">(<?= h($_SESSION['kelas']) ?>)</span>
                    <?php endif; ?>
                </span>
                <a class="btn btn-outline-light btn-sm rounded-pill px-3" href="<?= $base ?>logout.php">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="container pb-5">
<?php if (isset($_SESSION['pesan'])):
    $alertType = $_SESSION['pesan'][0] === 'error' ? 'alert-danger' : 'alert-success';
    $icon = $_SESSION['pesan'][0] === 'error' ? 'fa-triangle-exclamation' : 'fa-circle-check';
?>
    <div class="alert <?= $alertType ?> alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="fa-solid <?= $icon ?> me-2"></i> <?= h($_SESSION['pesan'][1]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan']); ?>
<?php endif; ?>
