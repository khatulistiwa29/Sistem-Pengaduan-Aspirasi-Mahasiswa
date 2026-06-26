<?php
require 'config/database.php';

// Ambil data aduan
$query = "SELECT p.*, k.nama_kategori, m.nama AS nama_mahasiswa 
          FROM pengaduan p 
          JOIN kategori k ON p.kategori_id = k.id 
          JOIN mahasiswa m ON p.npm = m.npm 
          ORDER BY p.tanggal_kirim DESC";
$result = $conn->query($query);
if ($result === false) {
    // Fallback jika database masih menggunakan skema lama (nim)
    $query = "SELECT p.*, k.nama_kategori, m.nama AS nama_mahasiswa 
              FROM pengaduan p 
              JOIN kategori k ON p.kategori_id = k.id 
              JOIN mahasiswa m ON p.nim = m.nim 
              ORDER BY p.tanggal_kirim DESC";
    $result = $conn->query($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Pengaduan | Fasilitas Kampus</title>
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
        .navbar { padding: 15px 0; background-color: var(--primary-soft) !important; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .hero { background: linear-gradient(135deg, #7fb0e8, #5c93d1); color: white; padding: 75px 0; border-radius: 0 0 40px 40px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(92, 147, 209, 0.08); }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(92, 147, 209, 0.04); border: 1px solid rgba(92, 147, 209, 0.03); }
        .table-responsive { border-radius: 16px; overflow: hidden; }
        .table { margin-bottom: 0; }
        .table th { font-weight: 600; padding: 16px; }
        .table td { padding: 16px; color: var(--text-main); }
        .badge-status { font-size: 0.85em; padding: 8px 14px; border-radius: 30px; font-weight: 500; }
        .btn-lapor { padding: 14px 35px; font-weight: 600; border-radius: 30px; transition: all 0.3s ease; box-shadow: 0 10px 25px rgba(255,255,255,0.2); }
        .btn-lapor:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(255,255,255,0.3); }
        
        /* Soft Blue Overrides */
        .bg-primary { background-color: var(--primary-soft) !important; }
        .text-primary { color: var(--primary-soft) !important; }
        .btn-primary { background-color: var(--primary-soft) !important; border-color: var(--primary-soft) !important; border-radius: 30px; font-weight: 600; }
        .btn-primary:hover { background-color: var(--primary-soft-dark) !important; border-color: var(--primary-soft-dark) !important; }
        .btn-light.text-primary { color: var(--primary-soft) !important; }
        .table-primary { --bs-table-bg: var(--primary-soft-light) !important; --bs-table-color: var(--primary-soft-dark) !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🏛️ E-Pengaduan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cek_npm.php">Buat Laporan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light btn-sm ms-lg-3 px-3 rounded-pill" href="admin/login.php">Login Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Layanan Pengaduan Fasilitas Kampus</h1>
        <p class="lead mb-4">Mari bersama-sama menjaga kenyamanan dan kelengkapan fasilitas kampus. Laporkan kerusakan fasilitas di sekitar Anda dengan cepat dan transparan.</p>
        <a href="cek_npm.php" class="btn btn-light text-primary btn-lg btn-lapor">AJUKAN PENGADUAN SEKARANG</a>
    </div>
</div>

<div class="container mb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold border-bottom pb-2">📋 Monitoring Status Pengaduan Publik</h3>
            <p class="text-muted">Pantau daftar aduan terbaru beserta status penanganannya secara real-time.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Lokasi</th>
                            <th class="py-3">Deskripsi Singkat</th>
                            <th class="py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="px-4 fw-bold text-muted"><?= $no++ ?></td>
                                <td><?= date('d M Y H:i', strtotime($row['tanggal_kirim'])) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 50)) ?>...</td>
                                <td>
                                    <?php 
                                        if($row['status'] == 'Menunggu') $badge = 'bg-warning text-dark';
                                        elseif($row['status'] == 'Diproses') $badge = 'bg-info text-white';
                                        else $badge = 'bg-success text-white';
                                    ?>
                                    <span class="badge badge-status <?= $badge ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php elseif ($result === false): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-danger">Gagal memuat data pengaduan: <strong><?= htmlspecialchars($conn->error) ?></strong>. Silakan buka halaman <a href="setup.php" class="alert-link">setup.php</a> untuk memperbarui database Anda.</td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengaduan saat ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
