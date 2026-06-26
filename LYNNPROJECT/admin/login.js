const express = require('express');
const router = express.Router();
const db = require('../config/db');
const bcrypt = require('bcryptjs');

// Tampilkan halaman login
router.get('/login', (req, res) => {
    res.render('admin/login', { error: null });
});

// Proses login
router.post('/login', async (req, res) => {
    const { username, password } = req.body;

    try {
        const admin = await db.get(
            "SELECT * FROM admin WHERE username = ?",
            [username]
        );

        if (!admin) {
            return res.render('admin/login', {
                error: 'Username atau Password salah!'
            });
        }

        const isMatch = await bcrypt.compare(password, admin.password);

        if (!isMatch) {
            return res.render('admin/login', {
                error: 'Username atau Password salah!'
            });
        }

        req.session.admin_id = admin.id;
        req.session.admin_nama = admin.nama;

        return res.redirect('/admin');

    } catch (err) {
        console.error(err);

        return res.render('admin/login', {
            error: 'Terjadi kesalahan sistem.'
        });
    }
});

module.exports = router;