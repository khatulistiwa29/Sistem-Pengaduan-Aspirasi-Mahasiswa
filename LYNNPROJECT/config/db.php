<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'epengaduan_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

// Helper untuk absolute URL
function base_url($path = '') {
    $base = "http://" . $_SERVER['HTTP_HOST'] . "/LYNNPROJECT/LYNNPROJECT/";
    return $base . ltrim($path, '/');
}
?>
