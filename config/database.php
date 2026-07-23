<?php
/**
 * File Configuration & Database Connection
 * Aplikasi Katalog Online - Tugas UAS
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$dbname = 'katalog_online';
$pdo = null;

// Kredensial MySQL yang umum di XAMPP, Laragon, Ubuntu, dll.
$possible_creds = [
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => 'root'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '123456'],
    ['host' => '127.0.0.1', 'user' => 'admin', 'pass' => 'admin'],
];

foreach ($possible_creds as $cred) {
    try {
        $dsn = "mysql:host={$cred['host']};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $cred['user'], $cred['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        break;
    } catch (PDOException $e) {
        try {
            $dsnNoDb = "mysql:host={$cred['host']};charset=utf8mb4";
            $pdoInit = new PDO($dsnNoDb, $cred['user'], $cred['pass']);
            $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}`");
            $pdo = new PDO("mysql:host={$cred['host']};dbname={$dbname};charset=utf8mb4", $cred['user'], $cred['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            break;
        } catch (PDOException $e2) {
            continue;
        }
    }
}

// Fallback ke FileDB jika koneksi MySQL gagal di lingkungan lokal saat ini
if (!$pdo) {
    require_once __DIR__ . '/file_db.php';
    $pdo = new FileDB(__DIR__ . '/../database/data_store.json');
} else {
    // Inisialisasi tabel & seed data untuk MySQL jika belum ada
    initMySQLSchema($pdo);
}

function initMySQLSchema($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        nama_lengkap VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS kategori (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kategori VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS produk (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kode_produk VARCHAR(20) NOT NULL UNIQUE,
        nama_produk VARCHAR(150) NOT NULL,
        id_kategori INT NOT NULL,
        deskripsi TEXT NULL,
        gambar VARCHAR(255) DEFAULT 'default.jpg',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed Data
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users");
    if ($stmt->fetch()['cnt'] == 0) {
        $passHash = '$2y$10$1eSyp/M1OsqphLPDP0elLuJYMOogxS9Gb7NLUyjtG9IIfrZb4bwsy'; // admin123
        $stmtIns = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
        $stmtIns->execute(['admin', $passHash, 'Administrator Utama']);
        $stmtIns->execute(['user2', $passHash, 'Admin Kasir']);
    }

    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM kategori");
    if ($stmt->fetch()['cnt'] == 0) {
        $kategoriList = ['Aksesoris', 'Oli', 'Sparepart', 'Helm', 'Jaket'];
        $stmtKat = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        foreach ($kategoriList as $kat) {
            $stmtKat->execute([$kat]);
        }
    }

    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM produk");
    if ($stmt->fetch()['cnt'] == 0) {
        $produkList = [
            ['P0001', 'Helm Full Face Dark Edition', 4, 'Helm berkualitas tinggi dengan visor anti gores.', 'helm.png'],
            ['P0002', 'Sarung Tangan Racing Leather', 1, 'Sarung tangan berbahan kulit asli nyaman dipakai.', 'sarung_tangan.png'],
            ['P0003', 'Oli Matic Synthetic 1L', 2, 'Oli pelumas mesin matic performa tinggi.', 'oli_matic.png']
        ];
        $stmtProd = $pdo->prepare("INSERT INTO produk (kode_produk, nama_produk, id_kategori, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
        foreach ($produkList as $prod) {
            $stmtProd->execute($prod);
        }
    }
}

function getDBConnection() {
    global $pdo;
    return $pdo;
}
