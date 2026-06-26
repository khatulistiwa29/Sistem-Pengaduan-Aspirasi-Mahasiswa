const express = require('express');
const router = express.Router();
const db = require('../config/db');

// ===============================
// Middleware Login Admin
// ===============================
function authAdmin(req, res, next) {
    if (!req.session.admin_id) {
        return res.redirect('/admin/login');
    }
    next();
}

// ===============================
// Dashboard Admin
// ===============================
router.get('/', authAdmin, async (req, res) => {

    try {

        const sql = `
            SELECT
                p.*,
                k.nama_kategori,
                m.nama AS nama_mahasiswa
            FROM pengaduan p
            LEFT JOIN kategori k
                ON p.kategori_id = k.id
            LEFT JOIN mahasiswa m
                ON p.npm = m.npm
            ORDER BY p.tanggal_kirim DESC
        `;

        // Mengambil semua data pengaduan
        const complaints = await db.all(sql);

        res.render('admin/index', {
            complaints,
            admin_nama: req.session.admin_nama
        });

    } catch (err) {

        console.error("Dashboard Error:", err);

        res.status(500).send(
            "Kesalahan mengambil data dashboard : " + err.message
        );

    }

});

module.exports = router;