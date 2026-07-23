<?php
/**
 * Halaman Admin - Tambah Kategori
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');

    if (empty($namaKategori)) {
        $error = "Nama Kategori tidak boleh kosong.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
            $stmt->execute([$namaKategori]);

            header("Location: kategori.php");
            exit();
        } catch (PDOException $e) {
            $error = "Kategori sudah ada atau terjadi kesalahan.";
        }
    }
}
?>

<div class="content-box">
    <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 20px;">Tambah Kategori</h2>

    <?php if (!empty($error)): ?>
        <div class="alert-danger" style="max-width: 420px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Form Tambah Kategori Sesuai Wireframe 5 -->
    <div style="max-width: 420px; border: 2px solid #334155; border-radius: 6px; padding: 20px; background: #ffffff;">
        <form action="kategori_tambah.php" method="POST">
            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <label for="nama_kategori" style="width: 130px; font-weight: 600; font-size: 14px; white-space: nowrap;">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" required style="flex-grow: 1;">
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 15px;">
                <a href="kategori.php" class="btn-outline">Kembali</a>
                <button type="submit" class="btn btn-secondary" style="border: 2px solid #334155; font-weight: 600;">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
