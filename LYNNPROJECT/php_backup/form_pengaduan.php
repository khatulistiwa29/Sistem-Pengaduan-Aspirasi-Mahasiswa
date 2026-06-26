<?php
session_start();
require 'config/database.php';

// Cek jika belum validasi NPM
if (!isset($_SESSION['user_npm'])) {
    header("Location: cek_npm.php");
    exit();
}

$npm = $_SESSION['user_npm'];
$nama = $_SESSION['user_nama'];

// Ambil data kategori
$kat_query = "SELECT * FROM kategori";
$kategori_result = $conn->query($kat_query);

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori_id = $_POST['kategori_id'];
    $lokasi = $conn->real_escape_string($_POST['lokasi']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    
    // Upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $ext = pathinfo($foto, PATHINFO_EXTENSION);
    $nama_foto = 'bukti_' . time() . '.' . $ext;
    $path = "uploads/" . $nama_foto;
    
    // Pastikan itu gambar
    $allowed = ['jpg', 'jpeg', 'png'];
    if (in_array(strtolower($ext), $allowed)) {
        if (move_uploaded_file($tmp, $path)) {
            $sql = "INSERT INTO pengaduan (npm, kategori_id, lokasi, deskripsi, foto) VALUES ('$npm', '$kategori_id', '$lokasi', '$deskripsi', '$nama_foto')";
            $query_success = $conn->query($sql);
            
            if (!$query_success) {
                // Jika gagal karena kolom npm tidak ditemukan di database lama, coba gunakan kolom nim
                $sql = "INSERT INTO pengaduan (nim, kategori_id, lokasi, deskripsi, foto) VALUES ('$npm', '$kategori_id', '$lokasi', '$deskripsi', '$nama_foto')";
                $query_success = $conn->query($sql);
            }
            
            if ($query_success) {
                $msg = "Pengaduan Anda berhasil dikirim! Silakan kembali ke beranda untuk melihat status.";
                $msg_type = "success";
            } else {
                $msg = "Terjadi kesalahan pada database: " . $conn->error;
                $msg_type = "danger";
            }
        } else {
            $msg = "Gagal mengunggah foto ke server.";
            $msg_type = "danger";
        }
    } else {
        $msg = "Format file tidak didukung. Harap unggah file dengan format JPG or PNG.";
        $msg_type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan - E-Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-soft: #5c93d1;
            --primary-soft-dark: #4a7ebb;
            --primary-soft-light: #f0f5fc;
            --bg-soft: #f4f7fa;
            --text-main: #2c3e50;
            --text-sub: #7f8c8d;
        }
        body { background-color: var(--bg-soft); font-family: 'Outfit', sans-serif; color: var(--text-main); }
        .form-container { max-width: 800px; margin: 50px auto; background: white; padding: 45px; border-radius: 24px; box-shadow: 0 15px 35px rgba(92, 147, 209, 0.05); border: 1px solid rgba(92, 147, 209, 0.05); }
        .form-control, .form-select { border-radius: 14px; padding: 14px; border: 1px solid #dee2e6; color: var(--text-main); font-size: 0.95rem; transition: all 0.3s ease; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 4px rgba(92, 147, 209, 0.12); border-color: var(--primary-soft); }
        
        /* Soft Blue Overrides */
        .border-primary { border-color: var(--primary-soft) !important; }
        .bg-primary { background-color: var(--primary-soft) !important; }
        .text-primary { color: var(--primary-soft) !important; }
        .btn-primary { background-color: var(--primary-soft) !important; border-color: var(--primary-soft) !important; border-radius: 30px; font-weight: 600; padding: 14px 28px; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: var(--primary-soft-dark) !important; border-color: var(--primary-soft-dark) !important; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(92, 147, 209, 0.2); }
        .alert-primary { background-color: var(--primary-soft-light) !important; border-color: rgba(92, 147, 209, 0.1) !important; color: var(--primary-soft-dark) !important; border-radius: 16px; padding: 20px; }
        .form-label { font-weight: 500; color: var(--text-main); margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="container form-container border-top border-5 border-primary">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark m-0">📝 Form Pengaduan Fasilitas</h3>
            <a href="index.php" class="btn btn-light border btn-sm rounded-pill px-4 py-2 text-secondary fw-semibold">Kembali ke Beranda</a>
        </div>
        
        <div class="alert alert-primary shadow-sm border-0">
            <div class="d-flex align-items-center">
                <span class="fs-4 me-3">👤</span>
                <div>
                    <strong>Halo, <?= htmlspecialchars($nama) ?></strong> (NPM: <?= htmlspecialchars($npm) ?>)<br>
                    <span class="small opacity-80">Silakan isi formulir di bawah ini dengan lengkap untuk melaporkan kerusakan fasilitas.</span>
                </div>
            </div>
        </div>

        <?php if($msg): ?>
            <div class="alert alert-<?= $msg_type ?> rounded-3 shadow-sm border-0"><?= $msg ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold text-secondary">Kategori Fasilitas</label>
                    <select name="kategori_id" class="form-select bg-light" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($row = $kategori_result->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= $row['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold text-secondary">Lokasi Spesifik (Ruang/Gedung)</label>
                    <input type="text" name="lokasi" class="form-control bg-light" placeholder="Contoh: Gedung A Ruang 102" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">Deskripsi Detail Kerusakan</label>
                <textarea name="deskripsi" class="form-control bg-light" rows="5" placeholder="Jelaskan secara detail kondisi kerusakan fasilitas yang Anda temukan di lokasi..." required></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">Unggah Foto Bukti Fisik</label>
                <input type="file" name="foto" class="form-control bg-light" accept="image/jpeg, image/png" required>
                <small class="form-text text-muted mt-2 d-block">Format didukung: JPG, PNG. Pastikan pencahayaan cukup dan foto tidak buram agar tim teknisi mudah menganalisis.</small>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-bold mt-2">KIRIM LAPORAN SEKARANG</button>
        </form>
    </div>
</body>
</html>
