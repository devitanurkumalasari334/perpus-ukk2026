<?php
// ===============================
// KONEKSI DATABASE
// ===============================
$conn = mysqli_connect("localhost", "root", "", "peminjaman_buku");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ===============================
// AMBIL ID DARI URL
// ===============================
if (!isset($_GET['id'])) {
    echo "ID buku tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

// ===============================
// AMBIL DATA BUKU
// ===============================
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data buku tidak ditemukan!";
    exit;
}

// ===============================
// PROSES UPDATE
// ===============================
if (isset($_POST['update'])) {

    $judul        = $_POST['judul'];
    $pengarang    = $_POST['pengarang'];
    $penerbit     = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $kategori     = $_POST['kategori'];
    $jumlah_stok  = $_POST['jumlah_stok'];
    $deskripsi    = $_POST['deskripsi'];

    $update = mysqli_query($conn, "
        UPDATE buku SET
            judul='$judul',
            pengarang='$pengarang',
            penerbit='$penerbit',
            tahun_terbit='$tahun_terbit',
            kategori='$kategori',
            jumlah_stok='$jumlah_stok',
            deskripsi='$deskripsi',
            updated_at=NOW()
        WHERE id='$id'
    ");

    if ($update) {
        echo "<script>
                alert('Data buku berhasil diperbarui');
                window.location='pinjam.php';
              </script>";
    } else {
        echo "Gagal memperbarui data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
        }
        .card {
            width: 550px;
            margin: 50px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 9px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        textarea {
            resize: vertical;
        }
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-save {
            background: #6c63ff;
            color: #fff;
        }
        .btn-back {
            background: #aaa;
            color: #fff;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Data Buku</h2>

    <form method="POST">

        <label>Kode Buku</label>
        <input type="text" value="<?= $data['kode_buku']; ?>" disabled>

        <label>Judul</label>
        <input type="text" name="judul" value="<?= $data['judul']; ?>" required>

        <label>Pengarang</label>
        <input type="text" name="pengarang" value="<?= $data['pengarang']; ?>" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="<?= $data['penerbit']; ?>" required>

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="<?= $data['tahun_terbit']; ?>" required>

        <label>Kategori</label>
        <select name="kategori">
            <option value="Novel" <?= $data['kategori']=="Novel"?'selected':''; ?>>Novel</option>
            <option value="Fiksi" <?= $data['kategori']=="Fiksi"?'selected':''; ?>>Fiksi</option>
            <option value="Non-Fiksi" <?= $data['kategori']=="Non-Fiksi"?'selected':''; ?>>Non-Fiksi</option>
        </select>

        <label>Jumlah Stok</label>
        <input type="number" name="jumlah_stok" value="<?= $data['jumlah_stok']; ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4"><?= $data['deskripsi']; ?></textarea>

        <button type="submit" name="update" class="btn btn-save">Simpan</button>
        <a href="pinjam.php" class="btn btn-back">Batal</a>

    </form>
</div>

</body>
</html>
