<?php
/**
 * Header & Sidebar Component untuk Halaman Admin
 */
require_once __DIR__ . '/auth.php';
requireLogin();

$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$currentUrl = "http://localhost/admin/" . ($currentPage === 'index.php' ? '' : str_replace('.php', '', $currentPage));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin - Katalog Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Mockup Browser Bar Sesuai Desain Wireframe UAS -->
    <div class="browser-bar">
        <div class="browser-controls">
            <span>&larr;</span>
            <span>&rarr;</span>
            <span>&#10005;</span>
            <span>&#8962;</span>
        </div>
        <div class="browser-address"><?= htmlspecialchars($currentUrl) ?></div>
        <div class="browser-title">Halaman Admin</div>
    </div>

    <!-- Layout Utama Admin (Sidebar + Main Content) -->
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-brand">
                Katalog Admin
            </div>
            <ul class="sidebar-menu">
                <li class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    <a href="index.php">Beranda</a>
                </li>
                <li class="<?= (strpos($currentPage, 'produk') !== false) ? 'active' : '' ?>">
                    <a href="produk.php">Produk</a>
                </li>
                <li class="<?= (strpos($currentPage, 'kategori') !== false) ? 'active' : '' ?>">
                    <a href="kategori.php">Kategori</a>
                </li>
                <li class="<?= (strpos($currentPage, 'user') !== false) ? 'active' : '' ?>">
                    <a href="user.php">User</a>
                </li>
                <li>
                    <a href="../logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</a>
                </li>
            </ul>
        </aside>

        <main class="main-content">
