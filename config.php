<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = "";
$db = "peminjaman_buku";

// Koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");
?>