<?php
/**
 * Halaman Admin - Kelola Produk
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$message = '';
$messageType = '';

// Handling Hapus Produk (Fitur 5.5)
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Ambil info file gambar sebelum hapus
    $stmtGet = $pdo->prepare("SELECT gambar FROM produk WHERE id = ?");
    $stmtGet->execute([$id]);
    $prod = $stmtGet->fetch();
    if ($prod && !empty($prod['gambar']) && $prod['gambar'] !== 'default.jpg') {
        $imgPath = __DIR__ . '/../uploads/' . $prod['gambar'];
        if (file_exists($imgPath)) {
            unlink($imgPath);
        }
    }

    $stmtDelete = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmtDelete->execute([$id]);
    $message = "Produk berhasil dihapus.";
    $messageType = "alert-success";
}

// 5.2 Ambil data produk beserta nama kategori
$stmt = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id ORDER BY p.id ASC");
$produkList = $stmt->fetchAll();
?>

<div class="content-box">
    <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 20px;">Produk</h2>

    <?php if (!empty($message)): ?>
        <div class="<?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- 5.3 Button Tambah Produk -->
    <div style="margin-bottom: 20px;">
        <a href="produk_tambah.php" class="btn btn-secondary" style="border: 2px solid #334155; font-weight: 600;">Tambah Produk</a>
    </div>

    <!-- Tabel Daftar Produk Sesuai Wireframe 6 -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 15%;">Kode Produk</th>
                    <th style="width: 35%;">Nama Produk</th>
                    <th style="width: 30%;">Kategori</th>
                    <th style="width: 20%; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produkList)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b;">Belum ada data produk.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produkList as $item): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($item['kode_produk']) ?></strong></td>
                            <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($item['nama_kategori'] ?? 'Uncategorized') ?></td>
                            <td style="text-align: center;">
                                <div class="action-btns" style="justify-content: center;">
                                    <!-- Edit Button (Pencil Icon Sesuai Wireframe) -->
                                    <a href="produk_edit.php?id=<?= $item['id'] ?>" class="btn-icon" title="Edit Produk">
                                        ✏️
                                    </a>
                                    <!-- Delete Button (X Icon Sesuai Wireframe) -->
                                    <a href="produk.php?action=hapus&id=<?= $item['id'] ?>" 
                                       class="btn-icon delete" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"
                                       title="Hapus Produk">
                                        ✖
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
