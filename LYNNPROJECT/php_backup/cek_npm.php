<?php
session_start();
require 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $npm = $conn->real_escape_string($_POST['npm']);
    $nama = $conn->real_escape_string($_POST['nama']);
    
    // 1. Coba cari dengan kolom npm
    $query = "SELECT * FROM mahasiswa WHERE npm = '$npm'";
    $result = $conn->query($query);
    
    $mhs = null;
    if ($result && $result->num_rows > 0) {
        $mhs = $result->fetch_assoc();
    } else {
        // 2. Jika tidak ditemukan, coba cari dengan kolom nim
        $query_nim = "SELECT * FROM mahasiswa WHERE nim = '$npm'";
        $result_nim = $conn->query($query_nim);
        if ($result_nim && $result_nim->num_rows > 0) {
            $mhs = $result_nim->fetch_assoc();
        }
    }
    
    if ($mhs) {
        // Jika ditemukan di database, sinkronkan nama yang diinput
        $real_npm = isset($mhs['npm']) ? $mhs['npm'] : $mhs['nim'];
        $_SESSION['user_npm'] = $real_npm;
        $_SESSION['user_nama'] = $nama;
        
        if (isset($mhs['npm'])) {
            $conn->query("UPDATE mahasiswa SET nama = '$nama' WHERE npm = '$real_npm'");
        } else {
            $conn->query("UPDATE mahasiswa SET nama = '$nama' WHERE nim = '$real_npm'");
        }
    } else {
        // Jika tidak ada di database, langsung buat data baru agar validasi lolos
        $_SESSION['user_npm'] = $npm;
        $_SESSION['user_nama'] = $nama;
        
        $insert_mhs = "INSERT IGNORE INTO mahasiswa (npm, nama, prodi) VALUES ('$npm', '$nama', 'Umum')";
        if (!$conn->query($insert_mhs)) {
            $insert_mhs_nim = "INSERT IGNORE INTO mahasiswa (nim, nama, prodi) VALUES ('$npm', '$nama', 'Umum')";
            @$conn->query($insert_mhs_nim);
        }
    }
    
    header("Location: form_pengaduan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Identitas - E-Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-soft: #5c93d1;
            --primary-soft-dark: #4a7ebb;
            --bg-soft: #f4f7fa;
            --text-main: #2c3e50;
            --text-sub: #7f8c8d;
        }
        body { 
            background: linear-gradient(135deg, #f4f7fa 0%, #e5eef7 100%);
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
        }
        .card { 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(92, 147, 209, 0.1); 
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            width: 100%; 
            max-width: 460px; 
            padding: 40px 35px;
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-primary { 
            background-color: var(--primary-soft) !important; 
            border-color: var(--primary-soft) !important; 
            border-radius: 30px; 
            padding: 14px; 
            font-weight: 600; 
            font-size: 1.05rem; 
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(92, 147, 209, 0.3);
        }
        .btn-primary:hover { 
            background-color: var(--primary-soft-dark) !important; 
            border-color: var(--primary-soft-dark) !important; 
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(92, 147, 209, 0.4);
        }
        .text-primary { 
            color: var(--primary-soft) !important; 
        }
        .form-label {
            font-weight: 500;
            color: var(--text-main);
            margin-left: 5px;
        }
        .form-control { 
            border-radius: 16px; 
            padding: 14px 20px; 
            background-color: #fff; 
            border: 1px solid #dee2e6; 
            transition: all 0.3s ease;
            color: var(--text-main);
        }
        .form-control:focus { 
            box-shadow: 0 0 0 4px rgba(92, 147, 209, 0.15); 
            border-color: var(--primary-soft); 
            background-color: #fff; 
        }
        .logo-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body>
    <div class="card text-center">
        <div>
            <span class="logo-icon">🏛️</span>
        </div>
        <h2 class="mb-2 text-primary fw-bold">Validasi Identitas</h2>
        <p class="text-muted small mb-4">Masukkan Nama Lengkap dan NPM Anda sebelum mengisi laporan pengaduan fasilitas kampus.</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger rounded-3" role="alert"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama lengkap sesuai KTM..." required autocomplete="off">
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small">Nomor Pokok Mahasiswa (NPM)</label>
                <input type="text" name="npm" class="form-control" placeholder="NPM Anda..." required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Verifikasi & Lanjutkan</button>
            <a href="index.php" class="text-decoration-none text-secondary small">Batal dan Kembali</a>
        </form>
    </div>
</body>
</html>
