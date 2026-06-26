const express = require('express');
const router = express.Router();
const db = require('../config/db');

const authAdmin = (req, res, next) => {
    if (!req.session.admin_id) {
        return res.redirect('/admin/login');
    }
    next();
};

router.get('/kategori', authAdmin, async (req, res) => {
    try {
        const categories = await db.query("SELECT * FROM kategori ORDER BY id DESC");
        let editData = null;
        if (req.query.edit) {
            editData = await db.get("SELECT * FROM kategori WHERE id = ?", [req.query.edit]);
        }
        res.render('admin/kategori', {
            categories,
            editData
        });
    } catch (err) {
        console.error(err);
        res.status(500).send('Kesalahan sistem kelola kategori: ' + err.message);
    }
});

router.post('/kategori', authAdmin, async (req, res) => {
    const { id, nama_kategori } = req.body;
    try {
        if (id && id.trim() !== '') {
            await db.run("UPDATE kategori SET nama_kategori = ? WHERE id = ?", [nama_kategori, id]);
        } else {
            await db.run("INSERT INTO kategori (nama_kategori) VALUES (?)", [nama_kategori]);
        }
        res.redirect('/admin/kategori');
    } catch (err) {
        console.error(err);
        res.status(500).send('Gagal menyimpan kategori: ' + err.message);
    }
});

router.get('/kategori/hapus/:id', authAdmin, async (req, res) => {
    const id = req.params.id;
    try {
        await db.run("DELETE FROM kategori WHERE id = ?", [id]);
        res.redirect('/admin/kategori');
    } catch (err) {
        console.error(err);
        res.status(500).send('Gagal menghapus kategori: ' + err.message);
    }
});

module.exports = router;
