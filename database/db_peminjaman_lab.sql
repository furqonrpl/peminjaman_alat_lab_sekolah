
CREATE DATABASE IF NOT EXISTS db_peminjaman_lab
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_peminjaman_lab;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel users
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nis VARCHAR(30) NOT NULL UNIQUE,
    kelas VARCHAR(50) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'peminjam') NOT NULL DEFAULT 'peminjam',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel barang
CREATE TABLE barang (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(150) NOT NULL,
    stok INT(11) NOT NULL DEFAULT 0,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel peminjaman
CREATE TABLE peminjaman (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    barang_id INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    tanggal_dikembalikan DATE DEFAULT NULL,
    keterangan TEXT DEFAULT NULL,
    catatan_admin VARCHAR(255) DEFAULT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'pending',
    denda INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_peminjaman_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_peminjaman_barang
        FOREIGN KEY (barang_id) REFERENCES barang(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO users (id, nama, nis, kelas, password, role, created_at) VALUES
(1, 'Admin Lab', 'admin', 'Pengelola Lab', 'admin', 'admin', '2026-12-11 00:15:37'),
(2, 'Muhammad Furqon', '2024001', 'XI RPL', 'siswa', 'peminjam', '2026-12-11 00:15:37'),
(3, 'kevin', '202020', 'XI RPL', 'kevin123', 'peminjam', '2026-12-11 00:31:52'),
(4, 'Fazli', '888', 'XI RPL', 'fazli123', 'peminjam', '2026-12-11 02:05:45'),
(5, 'akmal', '777', 'X PPLG', 'akmal123', 'peminjam', '2026-12-11 02:08:22');

INSERT INTO barang (id, nama_barang, stok, foto, created_at) VALUES
(1, 'Kamera Canon EOS 100D', 3, '1794240173_3525.jpg', '2026-12-11 00:15:37'),
(2, 'Mikrofon Wireless', 4, '1794240123_1201.jpg', '2026-12-11 00:15:37'),
(3, 'Laptop Praktik', 5, '1794240028_3218.jpg', '2026-12-11 00:15:37'),
(4, 'Mikrokontroler ATmega328P', 6, '1794239923_2583.jpg', '2026-12-11 00:15:37'),
(5, 'Arduino Uno', 5, NULL, '2026-12-11 00:55:00');

INSERT INTO peminjaman (id, user_id, barang_id, jumlah, tanggal_pinjam, tanggal_kembali, tanggal_dikembalikan, keterangan, catatan_admin, status, denda, created_at) VALUES
(1, 2, 1, 1, '2026-12-08', '2026-12-10', '2026-12-11', 'Dokumentasi kegiatan praktik', NULL, 'dikembalikan', 1000, '2026-12-11 00:15:37'),
(2, 2, 4, 2, '2026-12-11', '2026-12-13', '2026-12-11', 'Praktikum elektronika dasar', NULL, 'dikembalikan', 0, '2026-12-11 00:15:37'),
(3, 2, 1, 1, '2026-12-11', '2026-12-12', '2026-12-11', NULL, NULL, 'dikembalikan', 0, '2026-12-11 00:19:15'),
(4, 3, 1, 2, '2026-12-11', '2026-12-12', '2026-12-11', NULL, NULL, 'dikembalikan', 15000, '2026-12-11 00:44:21'),
(5, 2, 5, 1, '2026-12-11', '2026-12-11', '2026-12-11', NULL, 'oke', 'dikembalikan', 0, '2026-12-11 01:01:46'),
(6, 4, 5, 1, '2026-12-12', '2026-12-16', NULL, NULL, NULL, 'disetujui', 0, '2026-12-11 02:06:17'),
(7, 5, 5, 1, '2026-12-11', '2026-12-18', NULL, NULL, NULL, 'disetujui', 0, '2026-12-11 02:08:37');
