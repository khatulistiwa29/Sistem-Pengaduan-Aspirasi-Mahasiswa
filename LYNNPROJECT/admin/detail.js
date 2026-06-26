const express = require('express');
const router = express.Router();
const db = require('../config/db');

const authAdmin = (req, res, next) => {
    if (!req.session.admin_id) {
        return res.redirect('/admin/login');
    }
    next();
};

router.get('/detail/:id', authAdmin, async (req, res) => {
    const id = req.params.id;
    try {
        const complaintSql = `
      SELECT p.*, k.nama_kategori, m.nama AS nama_mahasiswa 
      FROM pengaduan p 
      JOIN kategori k ON p.kategori_id = k.id 
      JOIN mahasiswa m ON p.npm = m.npm 
      WHERE p.id = ?
    `;
        const aduan = await db.get(complaintSql, [id]);
        if (!aduan) {
            return res.redirect('/admin');
        }

        const tanggapanSql = `
      SELECT t.*, a.nama AS nama_admin 
      FROM tanggapan t 
      JOIN admin a ON t.admin_id = a.id 
      WHERE t.pengaduan_id = ? 
      ORDER BY t.tanggal_tanggapan DESC
    `;
        const responses = await db.query(tanggapanSql, [id]);

        res.render('admin/detail', {
            aduan,
            responses,
            msg: ''
        });
    } catch (err) {
        console.error(err);
        res.status(500).send('Kesalahan memuat rincian laporan: ' + err.message);
    }
});

router.post('/detail/:id/status', authAdmin, async (req, res) => {
    const id = req.params.id;
    const { status } = req.body;
    try {
        await db.run("UPDATE pengaduan SET status = ? WHERE id = ?", [status, id]);
        res.redirect('/admin/detail/' + id);
    } catch (err) {
        console.error(err);
        res.status(500).send('Gagal mengupdate status: ' + err.message);
    }
});

router.post('/detail/:id/tanggapan', authAdmin, async (req, res) => {
    const id = req.params.id;
    const { catatan } = req.body;
    const admin_id = req.session.admin_id;

    try {
        if (catatan && catatan.trim() !== '') {
            await db.run(
                "INSERT INTO tanggapan (pengaduan_id, admin_id, tanggapan) VALUES (?, ?, ?)",
                [id, admin_id, catatan]
            );
        }
        res.redirect('/admin/detail/' + id);
    } catch (err) {
        console.error(err);
        res.status(500).send('Gagal mengirim tanggapan: ' + err.message);
    }
});

module.exports = router;
