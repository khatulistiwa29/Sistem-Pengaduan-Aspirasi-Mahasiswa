<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "epengaduan_db";

$status = "";
$message = "";

if (isset($_POST['install'])) {
    $conn = @new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        $status = "error";
        $message = "Koneksi ke MySQL gagal: " . $conn->connect_error . ". Pastikan MySQL di XAMPP Control Panel sudah dinyalakan!";
    } else {
        // Buat database jika belum ada
        if ($conn->query("CREATE DATABASE IF NOT EXISTS $db_name")) {
            $conn->select_db($db_name);
            
            // Baca file database.sql
            $sql_file = __DIR__ . '/database.sql';
            if (file_exists($sql_file)) {
                $sql_content = file_get_contents($sql_file);
                
                // Gunakan multi_query untuk menjalankan semua perintah sql
                if ($conn->multi_query($sql_content)) {
                    // Bersihkan semua hasil multi_query agar koneksi bersih kembali
                    do {
                        if ($result = $conn->store_result()) {
                            $result->free();
                        }
                    } while ($conn->next_result());
                    
                    // Paksa update/insert admin dengan hash password_verify yang valid
                    $hash = password_hash('admin123', PASSWORD_DEFAULT);
                    $conn->query("INSERT INTO admin (username, password, nama) VALUES ('admin', '$hash', 'Administrator') 
                                  ON DUPLICATE KEY UPDATE password = '$hash', nama = 'Administrator'");
                    
                    $status = "success";
                    $message = "Database <strong>$db_name</strong> berhasil dibuat dan di-import! Akun admin telah di-reset: username <strong>admin</strong> dan password <strong>admin123</strong>.";
                } else {
                    $status = "error";
                    $message = "Gagal mengimpor database.sql: " . $conn->error;
                }
            } else {
                $status = "error";
                $message = "File database.sql tidak ditemukan di direktori root proyek!";
            }
        } else {
            $status = "error";
            $message = "Gagal membuat database: " . $conn->error;
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - E-Pengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #f4f7fa 0%, #e5eef7 100%);
            --card-bg: rgba(255, 255, 255, 0.85);
            --card-border: rgba(92, 147, 209, 0.15);
            --primary: #5c93d1;
            --primary-hover: #4a7ebb;
            --success: #10b981;
            --danger: #ef4444;
            --text-light: #2c3e50;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 550px;
            perspective: 1000px;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(92, 147, 209, 0.1);
            text-align: center;
            animation: slideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            font-size: 3rem;
            margin-bottom: 15px;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(to right, #2c3e50, #5c93d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .status-box {
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
            font-size: 0.95rem;
            line-height: 1.5;
            animation: fadeIn 0.5s ease forwards;
        }

        .status-box.success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        .status-box.error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 16px 24px;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s ease;
            border: none;
            outline: none;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--text-light);
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.4);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.5);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--text-light);
            margin-top: 12px;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .btn-success-link {
            background: var(--success);
            color: var(--text-light);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }

        .btn-success-link:hover {
            background: #34d399;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 211, 153, 0.5);
        }

        .footer-note {
            margin-top: 30px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="logo">🛠️</div>
        <h1>Instalasi Database</h1>
        <p class="desc">Selamat datang di sistem setup otomatis database E-Pengaduan. Halaman ini membantu Anda membuat database dan mengimpor tabel-tabel yang diperlukan secara otomatis ke MySQL XAMPP.</p>

        <?php if ($status !== ""): ?>
            <div class="status-box <?= $status ?>">
                <?php if ($status === "success"): ?>
                    <strong>Sukses!</strong> <?= $message ?>
                <?php else: ?>
                    <strong>Error!</strong> <?= $message ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($status === "success"): ?>
            <a href="index.php" class="btn btn-success-link">🌐 Buka Halaman Utama (Beranda)</a>
            <a href="admin/" class="btn btn-outline">🔑 Buka Halaman Admin</a>
        <?php else: ?>
            <form method="POST">
                <button type="submit" name="install" class="btn btn-primary">⚡ Mulai Instalasi Database</button>
            </form>
        <?php endif; ?>

        <div class="footer-note">
            E-Pengaduan &bull; Powered by XAMPP Localhost
        </div>
    </div>
</div>

</body>
</html>
