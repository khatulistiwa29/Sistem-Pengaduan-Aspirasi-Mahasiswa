CREATE DATABASE IF NOT EXISTS epengaduan_db;
USE epengaduan_db;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS mahasiswa (
    npm VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    npm VARCHAR(20) NOT NULL,
    kategori_id INT NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255) NOT NULL,
    status ENUM('Menunggu', 'Diproses', 'Selesai') DEFAULT 'Menunggu',
    tanggal_kirim TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (npm) REFERENCES mahasiswa(npm) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tanggapan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengaduan_id INT NOT NULL,
    admin_id INT NOT NULL,
    tanggapan TEXT NOT NULL,
    tanggal_tanggapan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES admin(id) ON DELETE CASCADE
);

-- Seed Data Admin
INSERT IGNORE INTO admin (username, password, nama) VALUES 
('admin', 'admin1234', 'Administrator'); -- password: admin123

-- Seed Data Mahasiswa (Dummy)
INSERT IGNORE INTO mahasiswa (npm, nama, prodi) VALUES 
('1234567890', 'Budi Santoso', 'Teknik Informatika'),
('0987654321', 'Siti Aminah', 'Sistem Informasi'),
('1122334455', 'Andi Darmawan', 'Manajemen'),
('24781051', 'Lynn', 'Teknik Informatika');

-- Seed Data Kategori
INSERT IGNORE INTO kategori (nama_kategori) VALUES 
('AC / Pendingin Ruangan'),
('Proyektor / Elektronik'),
('Meja / Kursi'),
('Lampu / Kelistrikan'),
('Fasilitas Gedung Lainnya');