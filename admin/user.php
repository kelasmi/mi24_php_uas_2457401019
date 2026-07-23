<?php
/**
 * Halaman Admin - Kelola User
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($namaLengkap) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } else {
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
            $stmt->execute([$username, $passHash, $namaLengkap]);
            $message = "User baru berhasil ditambahkan.";
        } catch (PDOException $e) {
            $error = "Username sudah digunakan.";
        }
    }
}

$userList = $pdo->query("SELECT id, username, nama_lengkap, created_at FROM users ORDER BY id ASC")->fetchAll();
?>

<div class="content-box">
    <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 20px;">Kelola User Admin</h2>

    <?php if (!empty($message)): ?>
        <div class="alert-success" style="max-width: 600px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert-danger" style="max-width: 600px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Table User List -->
    <div class="table-responsive" style="max-width: 600px; margin-bottom: 30px;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 35%;">Username</th>
                    <th style="width: 55%;">Nama Lengkap</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($userList as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                        <td><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Form Tambah User Baru -->
    <div style="max-width: 450px; border: 2px solid #334155; border-radius: 6px; padding: 20px; background: #ffffff;">
        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 15px; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px;">Tambah User Admin Baru</h3>
        <form action="user.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div style="text-align: right; margin-top: 15px;">
                <button type="submit" class="btn btn-secondary" style="border: 2px solid #334155; font-weight: 600;">Tambah User</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
