-- ==========================================
-- Database Schema: katalog_online
-- UAS Pemrograman Web / Sistem Informasi
-- ==========================================

CREATE DATABASE IF NOT EXISTS katalog_online;
USE katalog_online;

-- ------------------------------------------
-- 1. Tabel Users (Untuk Autentikasi Admin)
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data Users (password: admin123)
INSERT INTO users (username, password, nama_lengkap) VALUES
('admin', '$2y$10$1eSyp/M1OsqphLPDP0elLuJYMOogxS9Gb7NLUyjtG9IIfrZb4bwsy', 'Administrator Utama'),
('user2', '$2y$10$1eSyp/M1OsqphLPDP0elLuJYMOogxS9Gb7NLUyjtG9IIfrZb4bwsy', 'Admin Kasir')
ON DUPLICATE KEY UPDATE username=username;

-- ------------------------------------------
-- 2. Tabel Kategori
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data Kategori (Sesuai wireframe soal UAS)
INSERT INTO kategori (nama_kategori) VALUES
('Aksesoris'),
('Oli'),
('Sparepart'),
('Helm'),
('Jaket')
ON DUPLICATE KEY UPDATE nama_kategori=nama_kategori;

-- ------------------------------------------
-- 3. Tabel Produk
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(150) NOT NULL,
    id_kategori INT NOT NULL,
    deskripsi TEXT NULL,
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data Produk (Sesuai wireframe soal UAS)
INSERT INTO produk (kode_produk, nama_produk, id_kategori, deskripsi, gambar) VALUES
('P0001', 'Helm Full Face Dark Edition', 4, 'Helm berkualitas tinggi dengan visor anti gores.', 'helm.png'),
('P0002', 'Sarung Tangan Racing Leather', 1, 'Sarung tangan berbahan kulit asli nyaman dipakai.', 'sarung_tangan.png'),
('P0003', 'Oli Matic Synthetic 1L', 2, 'Oli pelumas mesin matic performa tinggi.', 'oli_matic.png')
ON DUPLICATE KEY UPDATE kode_produk=kode_produk;
