<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "epengaduan_db";

// Menonaktifkan exception strict mysqli agar query fallback berfungsi tanpa crash di PHP 8.1+
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
