<?php
/**
 * Halaman Admin - Tambah Produk
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$error = '';

// Ambil daftar kategori untuk dropdown select
$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeProduk = trim($_POST['kode_produk'] ?? '');
    $namaProduk = trim($_POST['nama_produk'] ?? '');
    $idKategori = (int)($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambar = 'default.jpg';

    if (empty($kodeProduk) || empty($namaProduk) || $idKategori <= 0) {
        $error = "Kode Produk, Nama Produk, dan Kategori wajib diisi.";
    } else {
        // Upload Gambar
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['gambar']['tmp_name'];
            $fileName = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($ext, $allowedExts)) {
                $newFileName = 'prod_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                if (move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
                    $gambar = $newFileName;
                }
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO produk (kode_produk, nama_produk, id_kategori, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$kodeProduk, $namaProduk, $idKategori, $deskripsi, $gambar]);

            header("Location: produk.php");
            exit();
        } catch (PDOException $e) {
            $error = "Kode produk sudah digunakan atau terjadi kesalahan.";
        }
    }
}
?>

<div class="content-box">
    <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 20px;">Tambah Produk</h2>

    <?php if (!empty($error)): ?>
        <div class="alert-danger" style="max-width: 550px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Form Tambah Produk Sesuai Wireframe 6 -->
    <div style="max-width: 550px; border: 2px solid #334155; border-radius: 6px; padding: 25px; background: #ffffff;">
        <form action="produk_tambah.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 18px;">
                <label for="kode_produk" style="width: 120px; font-weight: 600; font-size: 14px;">Kode Produk</label>
                <input type="text" id="kode_produk" name="kode_produk" class="form-control" required style="flex-grow: 1;" placeholder="Contoh: P0004">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 18px;">
                <label for="nama_produk" style="width: 120px; font-weight: 600; font-size: 14px;">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" class="form-control" required style="flex-grow: 1;">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 18px;">
                <label for="id_kategori" style="width: 120px; font-weight: 600; font-size: 14px;">Kategori</label>
                <select id="id_kategori" name="id_kategori" class="form-control" required style="flex-grow: 1;">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($kategoriList as $kat): ?>
                        <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 18px;">
                <label for="deskripsi" style="width: 120px; font-weight: 600; font-size: 14px; margin-top: 8px;">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" style="flex-grow: 1; min-height: 80px;"></textarea>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <label for="gambar" style="width: 120px; font-weight: 600; font-size: 14px;">Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control" style="flex-grow: 1;">
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 15px;">
                <a href="produk.php" class="btn-outline">Kembali</a>
                <button type="submit" class="btn btn-secondary" style="border: 2px solid #334155; font-weight: 600;">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
