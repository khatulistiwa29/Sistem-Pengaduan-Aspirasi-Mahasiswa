const express = require('express');
const router = express.Router();

router.get('/logout', (req, res) => {
    req.session.destroy((err) => {
        if (err) {
            return console.log(err);
        }
        res.redirect('/admin/login');
    });
});

module.exports = router;