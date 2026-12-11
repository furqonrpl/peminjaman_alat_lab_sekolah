// assets/js/script.js

// 1. Tombol toggle lihat/sembunyikan password di halaman login
const togglePassword = document.getElementById('togglePassword');
if (togglePassword) {
    togglePassword.addEventListener('click', function () {
        const pwd = document.getElementById('inputPassword');
        const icon = this.querySelector('i');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
}

// 2. Tombol tambah (+) dan kurang (-) jumlah pinjam
document.querySelectorAll('.tombol-jumlah').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        const kolomJumlah = document.getElementById(this.dataset.target);
        if (!kolomJumlah) return;

        let nilaiBaru = (parseInt(kolomJumlah.value, 10) || 0) + parseInt(this.dataset.ubah, 10);
        const min = parseInt(kolomJumlah.min, 10) || 1;
        const max = parseInt(kolomJumlah.max, 10) || 999;

        if (nilaiBaru < min) nilaiBaru = min;
        if (nilaiBaru > max) nilaiBaru = max;
        kolomJumlah.value = nilaiBaru;
    });
});

// 3. Validasi batas kembali minimal sama dengan tanggal pinjam
const tglPinjam = document.getElementById('tanggal_pinjam');
const tglKembali = document.getElementById('tanggal_kembali');
if (tglPinjam && tglKembali) {
    tglPinjam.addEventListener('change', function () {
        tglKembali.min = tglPinjam.value;
        if (tglKembali.value && tglKembali.value < tglPinjam.value) {
            tglKembali.value = tglPinjam.value;
        }
    });
}

// 4. Dialog konfirmasi sebelum aksi penting
document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm(this.dataset.konfirmasi)) {
            e.preventDefault();
        }
    });
});
