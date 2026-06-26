const express = require('express');
const session = require('express-session');
const path = require('path');
const fs = require('fs');

const app = express();
const PORT = process.env.PORT || 3000;

// ==============================
// Folder Upload
// ==============================
const uploadDir = path.join(__dirname, 'uploads');

if (!fs.existsSync(uploadDir)) {
    fs.mkdirSync(uploadDir, { recursive: true });
}

// ==============================
// View Engine
// ==============================
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

// ==============================
// Middleware
// ==============================
app.use(express.urlencoded({ extended: true }));
app.use(express.json());

app.use(express.static(path.join(__dirname, 'public')));
app.use('/uploads', express.static(uploadDir));

// ==============================
// Session
// ==============================
app.use(session({
    secret: 'epengaduan_secret_key_12345',
    resave: false,
    saveUninitialized: true,
    cookie: {
        maxAge: 24 * 60 * 60 * 1000
    }
}));

// ==============================
// Helper EJS
// ==============================
app.locals.formatDate = (dateStr) => {
    if (!dateStr) return "-";

    const d = new Date(dateStr);

    if (isNaN(d.getTime())) return dateStr;

    const bulan = [
        "Jan","Feb","Mar","Apr","Mei","Jun",
        "Jul","Agu","Sep","Okt","Nov","Des"
    ];

    return `${String(d.getDate()).padStart(2,"0")} ${bulan[d.getMonth()]} ${d.getFullYear()} ${String(d.getHours()).padStart(2,"0")}:${String(d.getMinutes()).padStart(2,"0")}`;
};

app.locals.truncateText = (text, length) => {
    if (!text) return "";
    return text.length > length
        ? text.substring(0, length) + "..."
        : text;
};

// ==============================
// Fungsi Load Route
// ==============================
function loadRoute(url, file) {

    try {

        const route = require(file);

        if (typeof route !== "function") {

            console.error("\n====================================");
            console.error("ROUTE ERROR");
            console.error("File :", file);
            console.error("Harus export express.Router()");
            console.error("module.exports = router;");
            console.error("====================================\n");

            process.exit(1);
        }

        app.use(url, route);

        console.log("✓", file);

    } catch (err) {

        console.error("\n====================================");
        console.error("Gagal memuat :", file);
        console.error(err.message);
        console.error("====================================\n");

        process.exit(1);
    }

}

// ==============================
// ROUTE USER
// ==============================
loadRoute("/", "./index");
loadRoute("/", "./cek_npm");
loadRoute("/", "./form_pengaduan");

// ==============================
// ROUTE ADMIN
// ==============================
loadRoute("/admin", "./admin/login");
loadRoute("/admin", "./admin/logout");
loadRoute("/admin", "./admin/index");
loadRoute("/admin", "./admin/detail");
loadRoute("/admin", "./admin/kategori");
loadRoute("/admin", "./admin/hapus");

// ==============================
// 404
// ==============================
app.use((req, res) => {
    res.status(404).send("404 - Halaman tidak ditemukan");
});

// ==============================
// Error Handler
// ==============================
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).send("Internal Server Error");
});

// ==============================
// Start Server
// ==============================
app.listen(PORT, () => {
    console.log("\n=================================");
    console.log(`Server berjalan di http://localhost:${PORT}`);
    console.log("=================================\n");
});