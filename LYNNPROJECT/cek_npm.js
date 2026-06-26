const express = require('express');
const router = express.Router();
const db = require('./config/db');

// Redirect cek_nim ke cek_npm
router.get('/cek_nim', (req, res) => {
  res.redirect('/cek_npm');
});

// Halaman validasi
router.get('/cek_npm', (req, res) => {
  res.render('cek_npm', { error: '', success: '' });
});

// Proses validasi NPM / NIM
router.post('/cek_npm', async (req, res) => {
  const { npm, nama } = req.body;
  if (!npm || !nama) {
    return res.render('cek_npm', { error: 'Nama dan NPM/NIM wajib diisi!', success: '' });
  }

  try {
    const mhs = await db.get("SELECT * FROM mahasiswa WHERE npm = ?", [npm]);
    if (mhs) {
      await db.run("UPDATE mahasiswa SET nama = ? WHERE npm = ?", [nama, npm]);
    } else {
      await db.run("INSERT INTO mahasiswa (npm, nama, prodi) VALUES (?, ?, ?)", [npm, nama, 'Umum']);
    }

    req.session.user_npm = npm;
    req.session.user_nama = nama;

    res.redirect('/form_pengaduan');
  } catch (err) {
    console.error(err);
    res.render('cek_npm', { error: 'Terjadi kesalahan sistem: ' + err.message, success: '' });
  }
});

module.exports = router;
