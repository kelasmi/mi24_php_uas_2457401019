<?php
/**
 * Halaman Admin - Edit Produk
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$error = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data produk yang akan diedit
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    echo "<div class='content-box'><div class='alert-danger'>Produk tidak ditemukan. <a href='produk.php'>Kembali ke Daftar Produk</a></div></div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}

// Ambil daftar kategori untuk dropdown select
$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeProduk = trim($_POST['kode_produk'] ?? '');
    $namaProduk = trim($_POST['nama_produk'] ?? '');
    $idKategori = (int)($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambar = $produk['gambar'];

    if (empty($kodeProduk) || empty($namaProduk) || $idKategori <= 0) {
        $error = "Kode Produk, Nama Produk, dan Kategori wajib diisi.";
    } else {
        // Upload Gambar baru jika ada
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
                    // Hapus gambar lama jika bukan default
                    if (!empty($produk['gambar']) && $produk['gambar'] !== 'default.jpg' && file_exists($uploadDir . $produk['gambar'])) {
                        unlink($uploadDir . $produk['gambar']);
                    }
                    $gambar = $newFileName;
                }
            }
        }

        try {
            $stmtUpdate = $pdo->prepare("UPDATE produk SET kode_produk = ?, nama_produk = ?, id_kategori = ?, deskripsi = ?, gambar = ? WHERE id = ?");
            $stmtUpdate->execute([$kodeProduk, $namaProduk, $idKategori, $deskripsi, $gambar, $id]);

            header("Location: produk.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal memperbarui produk: " . $e->getMessage();
        }
    }
}
?>

<div class="content-box">
    <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 20px;">Edit Produk</h2>

    <?php if (!empty($error)): ?>
        <div class="alert-danger" style="max-width: 550px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Form Edit Produk Sesuai Wireframe 7 -->
    <div style="max-width: 550px; border: 2px solid #334155; border-radius: 6px; padding: 25px; background: #ffffff;">
        <form action="produk_edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
            
            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 18px;">
                <label for="kode_produk" style="width: 120px; font-weight: 600; font-size: 14px;">Kode Produk</label>
                <input type="text" id="kode_produk" name="kode_produk" class="form-control" value="<?= htmlspecialchars($produk['kode_produk']) ?>" required style="flex-grow: 1;">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 18px;">
                <label for="nama_produk" style="width: 120px; font-weight: 600; font-size: 14px;">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required style="flex-grow: 1;">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 18px;">
                <label for="id_kategori" style="width: 120px; font-weight: 600; font-size: 14px;">Kategori</label>
                <select id="id_kategori" name="id_kategori" class="form-control" required style="flex-grow: 1;">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($kategoriList as $kat): ?>
                        <option value="<?= $kat['id'] ?>" <?= $kat['id'] == $produk['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 18px;">
                <label for="deskripsi" style="width: 120px; font-weight: 600; font-size: 14px; margin-top: 8px;">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" style="flex-grow: 1; min-height: 80px;"><?= htmlspecialchars($produk['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <label for="gambar" style="width: 120px; font-weight: 600; font-size: 14px;">Gambar</label>
                <div style="flex-grow: 1;">
                    <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control">
                    <?php if (!empty($produk['gambar'])): ?>
                        <div style="font-size: 12px; color: #64748b; margin-top: 4px;">File saat ini: <?= htmlspecialchars($produk['gambar']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 15px;">
                <a href="produk.php" class="btn-outline">Kembali</a>
                <button type="submit" class="btn btn-secondary" style="border: 2px solid #334155; font-weight: 600;">Ubah Produk</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
