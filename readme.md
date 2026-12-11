ini panduan cara mengaktifkan web ini dan database

untuk os windows 
donwload file ujian_peminjaman_lab.rar setelah diDownlod ekstraks file 'here' tersebut dan akan mendapatkan output berupa folder ujian_peminjaman_lab, setelah itu klik folder tersebut dan akan mendapatkan folder 'peminjaman_sekolah'

*folder peminjaman_sekolah itu berupa isi struktur folder codingan seperti assets, login.php dll*

copy atau cut folder 'peminjaman_sekolah' ke direktori xampp,  dan klik folder htdocs,
dan tempel atau CTRL + V folder 'peminjaman_sekolah' tersebut 

karena website tersebut ada database sql kita perlu menginport database tersebut.

*cara pertama lewat phpmyadmin*

buka chrome atau browser kalian ketik di url : http://localhost/phpmyadmin 
setelah masuk ke halaman, cari tombol import dan setelah ketemu cari Choose File dan klik, (file sql terdapat didalam folder \ujian_peminjaman_lab\peminjaman_sekolah\database.  dan tekan tombol import pada bawah halaman 

*setelah berhasil harusnya berhasil sih.*

jika file sql sudah di import status berhasil sekarang tahap mencoba website peminjaman alat sekolah 

buka new tab atau CTRL + T ketik http://localhost/peminjaman_sekolah/
dan jika web berhasil muncul akan ada halaman login pertama 

disini anda bisa daftar siswa baru atau langsung login menggunakan login default
dibagian isi input nama boleh menggunakan nama dan nis 
isi data siswa default 

- bagian input nama : Muhammad Furqon atau isi nis 2024001
- password : siswa 

login default admin 
- input nama : admin 
- password : admin 
*kenapa admin tidak bisa daftar agar siswa tidak mencoba membuat akun admin dan mencoba jahil




cara import database UNTUK OS WINDOWS TAPI MENGGUNAKAN POWERSHELL

pertama buka terminal POWERSHELL setelah di layar hitam ketik perintah ini untuk mengaktifkan mariadb cd C:\xampp\mysql\bin
setelah masuk di direktori tersebut ketik perintah ini untuk mengaktifkan mariadb :  .\mysql -u root 
jika berhasil akan  seperti ini : Welcome to the MariaDB monitor.  Commands end with ; or \g.
Your MariaDB connection id is 268
Server version: 10.4.28-MariaDB mariadb.org binary distribution

Copyright (c) 2000, 2018, Oracle, MariaDB Corporation Ab and others.

Type 'help;' or '\h' for help. Type '\c' to clear the current input statement.

MariaDB [(none)]>

setelah itu untuk import database ketik perintah ini di MariaDB (none)> SOURCE C:/xampp/htdocs/ujian_peminjaman_lab/peminjaman_sekolah/database/db_peminjaman_lab.sql;

jika berhasil akan muncul query ok ok 
dan ini perintah yang bisa di cek 
MariaDB [(none)]> use db_peminjaman_lab;
Database changed
MariaDB [db_peminjaman_lab]> show tables;
+-----------------------------+
| Tables_in_db_peminjaman_lab |
+-----------------------------+
| barang                      |
| peminjaman                  |
| users                       |
+-----------------------------+
3 rows in set (0.001 sec)

MariaDB [db_peminjaman_lab]>

untuk mengecek table ketik : DESC barang; atau peminjaman atau users 
untuk mengecek isi bisa dengan perintah : SELECT * FROM barang atau peminjaman atau users 

dan terakhir mencoba cek lewat web muncul sama dengan cara diatas 
