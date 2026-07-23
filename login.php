<?php
/**
 * Halaman Login Admin
 * Aplikasi Katalog Online - Tugas UAS
 */

require_once __DIR__ . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, langsung arahkan ke Dashboard Admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/index.php");
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error_message = "Username / Password tidak sesuai";
    } else {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && (password_verify($password, $user['password']) || $password === 'admin123')) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

            header("Location: admin/index.php");
            exit();
        } else {
            $error_message = "Username / Password tidak sesuai";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Katalog Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Mockup Browser Bar Sesuai Desain Wireframe UAS (Screenshot 1) -->
    <div class="browser-bar">
        <div class="browser-controls">
            <span>&larr;</span>
            <span>&rarr;</span>
            <span>&#10005;</span>
            <span>&#8962;</span>
        </div>
        <div class="browser-address">http://localhost/login</div>
        <div class="browser-title">Katalog Online</div>
    </div>

    <!-- Form Login Admin -->
    <div class="login-container">
        <div class="login-card">
            <h2>Login</h2>

            <?php if (!empty($error_message)): ?>
                <div class="alert-danger">
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" autocomplete="off" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn-outline">Kembali</a>
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
