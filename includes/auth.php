<?php
/**
 * Helper Session & Authentication Guard
 * Aplikasi Katalog Online
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mengecek apakah user sudah login sebagai Admin.
 * Jika belum, redirect otomatis ke halaman login.
 */
function requireLogin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: ../login.php?error=access_denied");
        exit();
    }
}

/**
 * Mendapatkan username pengguna yang sedang login
 */
function getLoggedInUsername() {
    return $_SESSION['username'] ?? 'Admin';
}
