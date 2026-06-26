const express = require('express');
const router = express.Router();
const db = require('./config/db');

router.get('/', async (req, res) => {
  try {
    const sql = `
      SELECT p.*, k.nama_kategori, m.nama AS nama_mahasiswa 
      FROM pengaduan p 
      JOIN kategori k ON p.kategori_id = k.id 
      JOIN mahasiswa m ON p.npm = m.npm 
      ORDER BY p.tanggal_kirim DESC
    `;
    const complaints = await db.query(sql);
    res.render('index', { complaints });
  } catch (err) {
    console.error(err);
    res.render('index', { complaints: [], error: 'Gagal memuat data pengaduan: ' + err.message });
  }
});

module.exports = router;
