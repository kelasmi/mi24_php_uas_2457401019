<?php
/**
 * Halaman Admin - Dashboard Utama
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();

// 3.3 Jumlah akumulasi produk
$stmt = $pdo->query("SELECT COUNT(*) as total FROM produk");
$totalProduk = $stmt->fetch()['total'] ?? 0;

// 3.4 Jumlah akumulasi kategori
$stmt = $pdo->query("SELECT COUNT(*) as total FROM kategori");
$totalKategori = $stmt->fetch()['total'] ?? 0;

// 3.5 Jumlah akumulasi user
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$totalUser = $stmt->fetch()['total'] ?? 0;

// 3.2 Informasi username yang login
$usernameLoggedIn = getLoggedInUsername();
?>

<div class="content-box">
    <!-- 3.2 Selamat Datang [Username] -->
    <h2 class="content-title" style="font-size: 26px;">Selamat Datang <strong><?= htmlspecialchars(ucfirst($usernameLoggedIn)) ?></strong></h2>

    <!-- Grid Cards Akumulasi Stats (Wireframe 3) -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Produk</h3>
            <div class="stat-number"><?= $totalProduk ?></div>
        </div>

        <div class="stat-card">
            <h3>Kategori</h3>
            <div class="stat-number"><?= $totalKategori ?></div>
        </div>

        <div class="stat-card">
            <h3>User</h3>
            <div class="stat-number"><?= $totalUser ?></div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
