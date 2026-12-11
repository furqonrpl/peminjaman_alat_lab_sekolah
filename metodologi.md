
METODOLOGI PENGEMBANGAN & PENGUJIAN SISTEM

web peminjaman alat sekolah 



1. METODOLOGI YANG DIPAKAI: WATERFALL 

saya pakai metode Waterfall karena proses bikin Diagram contex hingga diagram lain dan web urut 

dari atas ke bawah, tahap demi tahap sampai jadi:



a. Tahap Analisis Kebutuhan

   - Ngumpulin masalah yang ada di lab sekolah (peminjaman alat 

     masih manual/ribet).

   - Nentuin siapa aja penggunanya (Siswa sebagai peminjam, dan 

     Admin/Petugas Lab sebagai pengelola).

   - Nentuin aturan login : siswa daftar pakai NIS dan pilih kelas :
   admin tidak membuat akun melainkan langsung login agar saat siswa mengunjungi webnya tidak ada yang nakal mencoba menjadi admin.

b. Tahap Perancangan (Design)

   - Bikin alur data pakai Context Diagram & DFD Level 1 biar jelas 

     data lari dari mana ke mana.

   - Bikin rancangan database pakai ERD (3 tabel inti: users, barang, 

     peminjaman) biar antar tabel nyambung rapi.

   - Bikin sketsa tampilan 8 halaman UI (Login, Register, Katalog, 

     Ajukan Pinjam, Riwayat Siswa, Permintaan Admin, Pengembalian, 

     dan Data Barang) dengan tema warna biru yang selaras.



c. Tahap Implementasi (Coding)

   - Bangun database `db_peminjaman_lab` di MariaDB lewat terminal.

   - Ngoding logika sistem pakai PHP native

     HTML, CSS, Bootstrap, sama sedikit JavaScript.



d. Tahap Pengujian (Testing)

   - Ngecek langsung jalan atau enggaknya aplikasi di browser 

     localhost (XAMPP).



--------------------------------------------------------------------



2. METODOLOGI PENGUJIAN: BLACK-BOX TESTING

Buat ngetes webnya di localhost, kita pakai metode Black-Box Testing.

Intinya, kita ngetes fitur dari luar (tampilan & tombol-tombolnya) 

tanpa ngintip daleman kode programnya, buat mastiin input dan 

output-nya sesuai harapan:



- Tes Register & Login: Daftar akun siswa pakai pilihan dropdown 

  kelas -> berhasil masuk database, lalu coba login pakai NIS atau 

  Nama -> berhasil masuk ke katalog.

- Tes Ajukan Peminjaman: Siswa pilih alat & tanggal pinjam -> stok 

  otomatis berkurang dan muncul di riwayat status MENUNGGU.

- Tes Persetujuan Admin: Admin login -> klik Setujui atau Tolak -> 

  status di riwayat siswa ikut berubah.

- Tes Pengembalian & Denda: Admin klik Konfirmasi Kembali -> sistem 

  otomatis ngitung denda kalau telat (atau bisa diubah manual) -> 

  stok barang balik lagi normal.

- Tes CRUD Barang: Admin tambah, ubah, dan hapus data alat lab + 

  fotonya -> tampil rapi di halaman katalog siswa.


- Untuk sistem dendanya pakai konsep semi-otomatis berbasis face-to-face. Begitu siswa datang mengembalikan alat ke lab, sistem otomatis menghitung keterlambatannya—kalau lewat dari batas kembali, kolom denda langsung terisi otomatis kelipatan Rp 1.000 per hari. Tapi angka itu sengaja dibikin fleksibel supaya bisa diedit langsung sama admin sebelum klik Konfirmasi Kembali, karena pembayaran dendanya dilakukan tunai langsung di depan admin misal pak bas ."
