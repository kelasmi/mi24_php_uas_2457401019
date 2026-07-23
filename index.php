<?php
/**
 * NIM   : 2457401019
 * Nama  : Hilman
 * Kelas : MI24
 */

require_once __DIR__ . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = getDBConnection();

// Ambil filter kategori jika ada
$katFilter = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

// Ambil daftar kategori untuk filter
$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();

// Ambil produk
if ($katFilter > 0) {
    $stmtProd = $pdo->prepare("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id WHERE p.id_kategori = ? ORDER BY p.id DESC");
    $stmtProd->execute([$katFilter]);
    $produkList = $stmtProd->fetchAll();
} else {
    $produkList = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id ORDER BY p.id DESC")->fetchAll();
}

$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Online - Beranda</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Mockup Browser Bar -->
    <div class="browser-bar">
        <div class="browser-controls">
            <span>&larr;</span>
            <span>&rarr;</span>
            <span>&#10005;</span>
            <span>&#8962;</span>
        </div>
        <div class="browser-address">http://localhost/index.php</div>
        <div class="browser-title">Katalog Online</div>
    </div>

    <!-- Public Header Nav -->
    <header class="public-header">
        <div>
            <h1 style="font-size: 20px; font-weight: 700;">Katalog Online</h1>
            <p style="font-size: 12px; color: #94a3b8;">NIM: 2457401019 | Nama: Hilman | Kelas: MI24</p>
        </div>
        <div>
            <?php if ($isLoggedIn): ?>
                <a href="admin/index.php" class="btn btn-primary">Ke Halaman Admin &rarr;</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login Admin</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="public-container">
        <!-- Filter Kategori -->
        <div style="margin-bottom: 25px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span style="font-weight: 600; font-size: 14px;">Filter Kategori:</span>
            <a href="index.php" class="btn btn-sm <?= $katFilter === 0 ? 'btn-primary' : 'btn-secondary' ?>">Semua</a>
            <?php foreach ($kategoriList as $kat): ?>
                <a href="index.php?kategori=<?= $kat['id'] ?>" class="btn btn-sm <?= $katFilter == $kat['id'] ? 'btn-primary' : 'btn-secondary' ?>">
                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Catalog Grid -->
        <div class="catalog-grid">
            <?php if (empty($produkList)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 40px; background: white; border-radius: 8px; border: 1px solid #cbd5e1;">
                    <p style="color: #64748b;">Belum ada produk dalam kategori ini.</p>
                </div>
            <?php else: ?>
                <?php foreach ($produkList as $item): ?>
                    <div class="product-card">
                        <?php 
                            $imgSrc = 'assets/images/default.jpg';
                            if (!empty($item['gambar']) && file_exists(__DIR__ . '/uploads/' . $item['gambar'])) {
                                $imgSrc = 'uploads/' . $item['gambar'];
                            }
                        ?>
                        <div style="height: 180px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <?php if (!empty($item['gambar']) && file_exists(__DIR__ . '/uploads/' . $item['gambar'])): ?>
                                <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="text-align: center; color: #64748b;">
                                    <div style="font-size: 32px;">📦</div>
                                    <div style="font-size: 12px; font-weight: 600; text-transform: uppercase;"><?= htmlspecialchars($item['kode_produk']) ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <span class="product-badge"><?= htmlspecialchars($item['nama_kategori'] ?? 'Kategori') ?></span>
                            <h3 class="product-title"><?= htmlspecialchars($item['nama_produk']) ?></h3>
                            <p class="product-desc"><?= htmlspecialchars($item['deskripsi'] ?? '') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>