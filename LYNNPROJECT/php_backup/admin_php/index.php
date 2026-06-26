<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_nama = $_SESSION['admin_nama'];

// Ambil semua data aduan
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
    <title>Dashboard Admin - E-Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-soft: #5c93d1;
            --primary-soft-dark: #4a7ebb;
            --primary-soft-light: #eef4fc;
            --bg-soft: #f4f7fa;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-soft); }
        .sidebar { min-height: 100vh; background-color: #2c3e50; color: white; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; border-radius: 5px; margin: 0 10px 5px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: var(--primary-soft); color: white; }
        .content { padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(92, 147, 209, 0.05); }
        .badge-status { font-size: 0.8em; padding: 6px 10px; border-radius: 10px; }
        
        /* Soft Blue Overrides */
        .text-primary { color: var(--primary-soft) !important; }
        .btn-primary { background-color: var(--primary-soft) !important; border-color: var(--primary-soft) !important; }
        .btn-primary:hover { background-color: var(--primary-soft-dark) !important; border-color: var(--primary-soft-dark) !important; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar" style="width: 250px;">
            <h4 class="text-center fw-bold mb-4 text-light">Pusat Kendali</h4>
            <a href="index.php" class="active">📊 Dashboard Aduan</a>
            <a href="../index.php" target="_blank">🌐 Lihat Web Publik</a>
            <hr class="mx-3 border-secondary">
            <a href="logout.php" class="text-danger">🚪 Logout</a>
        </div>

        <!-- Content -->
        <div class="content flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0">Dashboard Manajemen Pengaduan</h2>
                <div class="text-muted">Login sebagai: <strong class="text-primary"><?= htmlspecialchars($admin_nama) ?></strong></div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th class="py-3 px-4">Tgl Lapor</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th class="text-center px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td class="px-4 text-muted small"><?= date('d/m/Y H:i', strtotime($row['tanggal_kirim'])) ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_mahasiswa']) ?></div>
                                            <div class="text-muted small">NPM: <?= htmlspecialchars(isset($row['npm']) ? $row['npm'] : (isset($row['nim']) ? $row['nim'] : '')) ?></div>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                        <td>
                                            <?php 
                                                if($row['status'] == 'Menunggu') $badge = 'bg-warning text-dark';
                                                elseif($row['status'] == 'Diproses') $badge = 'bg-info text-white';
                                                else $badge = 'bg-success text-white';
                                            ?>
                                            <span class="badge badge-status <?= $badge ?>"><?= $row['status'] ?></span>
                                        </td>
                                        <td class="text-center px-4">
                                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">Tinjau</a>
                                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="return confirm('Yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data pengaduan yang masuk.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
