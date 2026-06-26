const express = require('express');
const router = express.Router();
const multer = require('multer');
const path = require('path');
const db = require('./config/db');

// Konfigurasi Multer untuk Upload Bukti Foto
const storage = multer.diskStorage({
  destination: (req, file, cb) => {
    cb(null, path.join(__dirname, 'uploads'));
  },
  filename: (req, file, cb) => {
    const ext = path.extname(file.originalname);
    cb(null, 'bukti_' + Date.now() + ext);
  }
});

const upload = multer({
  storage: storage,
  fileFilter: (req, file, cb) => {
    const allowedTypes = /jpeg|jpg|png/;
    const extname = allowedTypes.test(path.extname(file.originalname).toLowerCase());
    const mimetype = allowedTypes.test(file.mimetype);
    if (extname && mimetype) {
      return cb(null, true);
    } else {
      cb(new Error('Format file tidak didukung. Harap unggah file dengan format JPG atau PNG.'));
    }
  }
});

router.get('/form_pengaduan', async (req, res) => {
  if (!req.session.user_npm) {
    return res.redirect('/cek_npm');
  }

  try {
    const categories = await db.query("SELECT * FROM kategori");
    res.render('form_pengaduan', {
      nama: req.session.user_nama,
      npm: req.session.user_npm,
      categories,
      msg: '',
      msg_type: ''
    });
  } catch (err) {
    console.error(err);
    res.redirect('/');
  }
});

router.post('/form_pengaduan', (req, res) => {
  if (!req.session.user_npm) {
    return res.redirect('/cek_npm');
  }

  upload.single('foto')(req, res, async (err) => {
    let categories = [];
    try {
      categories = await db.query("SELECT * FROM kategori");
    } catch (e) {
      console.error(e);
    }

    if (err) {
      return res.render('form_pengaduan', {
        nama: req.session.user_nama,
        npm: req.session.user_npm,
        categories,
        msg: err.message,
        msg_type: 'danger'
      });
    }

    if (!req.file) {
      return res.render('form_pengaduan', {
        nama: req.session.user_nama,
        npm: req.session.user_npm,
        categories,
        msg: 'Foto bukti fisik wajib diunggah!',
        msg_type: 'danger'
      });
    }

    const { kategori_id, lokasi, deskripsi } = req.body;
    const filename = req.file.filename;

    try {
      await db.run(
        "INSERT INTO pengaduan (npm, kategori_id, lokasi, deskripsi, foto) VALUES (?, ?, ?, ?, ?)",
        [req.session.user_npm, kategori_id, lokasi, deskripsi, filename]
      );

      res.render('form_pengaduan', {
        nama: req.session.user_nama,
        npm: req.session.user_npm,
        categories,
        msg: 'Pengaduan Anda berhasil dikirim! Silakan kembali ke beranda untuk melihat status.',
        msg_type: 'success'
      });
    } catch (dbErr) {
      console.error(dbErr);
      res.render('form_pengaduan', {
        nama: req.session.user_nama,
        npm: req.session.user_npm,
        categories,
        msg: 'Gagal menyimpan ke database: ' + dbErr.message,
        msg_type: 'danger'
      });
    }
  });
});

module.exports = router;
