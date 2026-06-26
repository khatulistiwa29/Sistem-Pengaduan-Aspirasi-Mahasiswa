const express = require('express');
const router = express.Router();
const fs = require('fs');
const path = require('path');
const db = require('../config/db');

const authAdmin = (req, res, next) => {
    if (!req.session.admin_id) {
        return res.redirect('/admin/login');
    }
    next();
};

router.get('/hapus/:id', authAdmin, async (req, res) => {
    const id = req.params.id;
    try {
        const row = await db.get("SELECT foto FROM pengaduan WHERE id = ?", [id]);
        if (row && row.foto) {
            const filePath = path.join(__dirname, '../uploads', row.foto);
            if (fs.existsSync(filePath)) {
                fs.unlinkSync(filePath);
            }
        }
        await db.run("DELETE FROM tanggapan WHERE pengaduan_id = ?", [id]);
        await db.run("DELETE FROM pengaduan WHERE id = ?", [id]);
        res.redirect('/admin');
    } catch (err) {
        console.error(err);
        res.status(500).send('Gagal menghapus laporan pengaduan: ' + err.message);
    }
});

module.exports = router;
