<?php
session_start();
require '../config/database.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admin WHERE username = '$username'");
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header("Location: index.php");
            exit();
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Username tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - E-Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-soft: #5c93d1;
            --primary-soft-dark: #4a7ebb;
            --primary-soft-light: #eef4fc;
            --bg-soft: #f4f7fa;
        }
        body { background-color: var(--bg-soft); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; color: #2c3e50; padding: 40px; border-radius: 15px; width: 100%; max-width: 400px; box-shadow: 0 10px 30px rgba(92, 147, 209, 0.05); }
        .form-control { background-color: #f8f9fa; border: 1px solid #dee2e6; color: #2c3e50; border-radius: 10px; padding: 12px; }
        .form-control:focus { background-color: #fff; color: #2c3e50; border-color: var(--primary-soft); box-shadow: 0 0 0 0.25rem rgba(92, 147, 209, 0.15); }
        .btn-login { background-color: var(--primary-soft) !important; border-color: var(--primary-soft) !important; border-radius: 20px; font-weight: bold; padding: 12px; }
        .btn-login:hover { background-color: var(--primary-soft-dark) !important; border-color: var(--primary-soft-dark) !important; }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <h3 class="mb-2 fw-bold text-primary">Pusat Kendali Admin</h3>
        <p class="text-muted mb-4">E-Pengaduan Fasilitas Kampus</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger py-2"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-4 text-start">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-login mb-3">LOGIN MASUK</button>
            <a href="../index.php" class="text-decoration-none text-secondary small">Kembali ke Web Publik</a>
        </form>
    </div>
</body>
</html>
