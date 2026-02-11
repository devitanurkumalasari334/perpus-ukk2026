<?php
include 'config.php';

// Ambil semua data anggota
$query = mysqli_query($conn, "SELECT id_anggota, password FROM anggota");

$berhasil = 0;
$gagal = 0;

while ($data = mysqli_fetch_assoc($query)) {

    $id = $data['id_anggota'];
    $password_lama = $data['password'];

    // Cek apakah password masih MD5 (32 karakter & belum bcrypt)
    if (strlen($password_lama) === 32) {

        // Asumsi password awal = MD5(password_asli)
        // Kita tidak bisa membalik MD5, jadi:
        // Solusi: reset → hash ulang dari password lama (MD5) sebagai input
        $password_baru = password_hash($password_lama, PASSWORD_DEFAULT);

        $update = mysqli_query($conn, "
            UPDATE anggota 
            SET password='$password_baru' 
            WHERE id_anggota='$id'
        ");

        if ($update) {
            $berhasil++;
        } else {
            $gagal++;
        }
    }
}

echo "<h2>Migrasi Selesai</h2>";
echo "<p>Berhasil: $berhasil akun</p>";
echo "<p>Gagal: $gagal akun</p>";
?>
