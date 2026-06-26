<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_pengaduan = $_GET['id'];
$admin_id = $_SESSION['admin_id'];

// Ambil detail pengaduan
$query = "SELECT p.*, k.nama_kategori, m.nama AS nama_mahasiswa 
          FROM pengaduan p 
          JOIN kategori k ON p.kategori_id = k.id 
          JOIN mahasiswa m ON p.npm = m.npm 
          WHERE p.id = '$id_pengaduan'";
$result = $conn->query($query);
if ($result === false) {
    // Fallback jika database masih menggunakan skema lama (nim)
    $query = "SELECT p.*, k.nama_kategori, m.nama AS nama_mahasiswa 
              FROM pengaduan p 
              JOIN kategori k ON p.kategori_id = k.id 
              JOIN mahasiswa m ON p.nim = m.nim 
              WHERE p.id = '$id_pengaduan'";
    $result = $conn->query($query);
}

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit();
}
$aduan = $result->fetch_assoc();

// Ambil riwayat tanggapan
$tanggapan_query = "SELECT t.*, a.nama AS nama_admin FROM tanggapan t JOIN admin a ON t.admin_id = a.id WHERE t.pengaduan_id = '$id_pengaduan' ORDER BY t.tanggal_tanggapan DESC";
$tanggapan_result = $conn->query($tanggapan_query);

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        $status = $_POST['status'];
        $conn->query("UPDATE pengaduan SET status = '$status' WHERE id = '$id_pengaduan'");
        $msg = "Status penanganan berhasil diperbarui!";
        $aduan['status'] = $status; // update variable to show
    } elseif (isset($_POST['kirim_tanggapan'])) {
        $catatan = $conn->real_escape_string($_POST['catatan']);
        if (!empty($catatan)) {
            $conn->query("INSERT INTO tanggapan (pengaduan_id, admin_id, tanggapan) VALUES ('$id_pengaduan', '$admin_id', '$catatan')");
            $msg = "Tanggapan berhasil ditambahkan ke riwayat!";
            // refresh data
            $tanggapan_result = $conn->query($tanggapan_query);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - E-Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px;}
        .img-bukti { max-width: 100%; border-radius: 10px; max-height: 400px; object-fit: cover;}
    </style>
</head>
<body class="p-4">
    <div class="container" style="max-width: 1100px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark m-0">Detail Laporan Pengaduan</h3>
            <a href="index.php" class="btn btn-light border px-4 rounded-pill">Kembali ke Dashboard</a>
        </div>

        <?php if($msg): ?>
            <div class="alert alert-success rounded-3 shadow-sm"><?= $msg ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Detail Informasi -->
            <div class="col-lg-8">
                <div class="card p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">Informasi Laporan</h5>
                    <div class="row mb-3">
                        <div class="col-sm-3 text-muted fw-semibold">Pelapor</div>
                        <div class="col-sm-9 fw-bold text-primary"><?= htmlspecialchars($aduan['nama_mahasiswa']) ?> <span class="text-secondary fw-normal">(NPM: <?= htmlspecialchars(isset($aduan['npm']) ? $aduan['npm'] : (isset($aduan['nim']) ? $aduan['nim'] : '')) ?>)</span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 text-muted fw-semibold">Kategori</div>
                        <div class="col-sm-9"><span class="badge bg-secondary"><?= htmlspecialchars($aduan['nama_kategori']) ?></span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 text-muted fw-semibold">Lokasi</div>
                        <div class="col-sm-9"><?= htmlspecialchars($aduan['lokasi']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 text-muted fw-semibold">Waktu Lapor</div>
                        <div class="col-sm-9"><?= date('d F Y, H:i', strtotime($aduan['tanggal_kirim'])) ?></div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-3 text-muted fw-semibold">Deskripsi</div>
                        <div class="col-sm-9"><p class="bg-light p-3 rounded-3 border"><?= nl2br(htmlspecialchars($aduan['deskripsi'])) ?></p></div>
                    </div>
                    <h6 class="fw-bold mb-3">Foto Bukti Fisik:</h6>
                    <?php if($aduan['foto']): ?>
                        <div class="text-center bg-light p-2 rounded border">
                            <img src="../uploads/<?= $aduan['foto'] ?>" alt="Foto Bukti" class="img-bukti shadow-sm">
                        </div>
                    <?php else: ?>
                        <div class="text-muted fst-italic">Tidak ada lampiran foto.</div>
                    <?php endif; ?>
                </div>

                <!-- Riwayat Tanggapan -->
                <div class="card p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">Riwayat Tanggapan Staf</h5>
                    <?php if($tanggapan_result->num_rows > 0): ?>
                        <?php while($tg = $tanggapan_result->fetch_assoc()): ?>
                            <div class="bg-light p-3 mb-3 rounded-3 border-start border-primary border-4 shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-primary"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($tg['nama_admin']) ?></strong>
                                    <small class="text-muted"><?= date('d M Y, H:i', strtotime($tg['tanggal_tanggapan'])) ?></small>
                                </div>
                                <div class="text-dark"><?= nl2br(htmlspecialchars($tg['tanggapan'])) ?></div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-4 bg-light rounded border">Belum ada tanggapan/catatan untuk laporan ini.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Panel Samping: Aksi Admin -->
            <div class="col-lg-4">
                <div class="card p-4 mb-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">Pembaruan Status</h5>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">Ubah Status Laporan</label>
                            <select name="status" class="form-select fw-bold bg-light" required>
                                <option value="Menunggu" <?= $aduan['status']=='Menunggu'?'selected':'' ?>>🟠 Menunggu</option>
                                <option value="Diproses" <?= $aduan['status']=='Diproses'?'selected':'' ?>>🔵 Diproses</option>
                                <option value="Selesai" <?= $aduan['status']=='Selesai'?'selected':'' ?>>🟢 Selesai</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-warning w-100 fw-bold rounded-pill">Simpan Perubahan Status</button>
                    </form>
                </div>

                <div class="card p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">Tulis Tanggapan</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Pesan untuk Publik/Log</label>
                            <textarea name="catatan" class="form-control bg-light" rows="5" placeholder="Berikan estimasi waktu perbaikan, nama teknisi yang ditugaskan, atau alasan penundaan..." required></textarea>
                        </div>
                        <button type="submit" name="kirim_tanggapan" class="btn btn-primary w-100 fw-bold rounded-pill">Kirim Tanggapan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
