<?php
/**
 * Halaman Admin - Kelola Kategori
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$message = '';
$messageType = '';

// Handling Hapus Kategori (Fitur 4.4)
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmtDelete = $pdo->prepare("DELETE FROM kategori WHERE id = ?");
    $stmtDelete->execute([$id]);
    $message = "Kategori berhasil dihapus.";
    $messageType = "alert-success";
}

// 4.2 Ambil daftar kategori dari database
$stmt = $pdo->query("SELECT * FROM kategori ORDER BY id ASC");
$kategoriList = $stmt->fetchAll();
?>

<div class="content-box">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="font-size: 22px; font-weight: 700; color: #0f172a;">Kategori</h2>
    </div>

    <?php if (!empty($message)): ?>
        <div class="<?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- 4.3 Button Tambah Kategori -->
    <div style="margin-bottom: 20px;">
        <a href="kategori_tambah.php" class="btn btn-secondary" style="border: 2px solid #334155; font-weight: 600;">Tambah Kategori</a>
    </div>

    <!-- Box Daftar Kategori Sesuai Wireframe 4 -->
    <div style="max-width: 320px; border: 2px solid #334155; border-radius: 6px; padding: 15px; background: #ffffff;">
        <?php if (empty($kategoriList)): ?>
            <p style="color: #64748b; font-size: 14px;">Belum ada kategori.</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <tbody>
                    <?php foreach ($kategoriList as $item): ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 8px 4px; font-weight: 500; font-size: 14px; color: #1e293b;">
                                <?= htmlspecialchars($item['nama_kategori']) ?>
                            </td>
                            <td style="padding: 8px 4px; text-align: right;">
                                <a href="kategori.php?action=hapus&id=<?= $item['id'] ?>" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')" 
                                   style="color: #2563eb; text-decoration: underline; font-size: 14px; font-weight: 500;">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
