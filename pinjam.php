<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

// Proses Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM buku WHERE id = $id");
    header("Location: pinjam.php?success=delete");
    exit();
}

// Ambil data buku dengan pencarian multi-kolom
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$query = "SELECT * FROM buku WHERE 1=1";

// Pencarian multi-kolom: mencari di kode_buku, judul, pengarang, penerbit, dan tahun_terbit
if (!empty($search)) {
    $query .= " AND (
        kode_buku LIKE '%$search%' OR 
        judul LIKE '%$search%' OR 
        pengarang LIKE '%$search%' OR 
        penerbit LIKE '%$search%' OR 
        tahun_terbit LIKE '%$search%'
    )";
}

// Filter kategori jika dipilih
if (!empty($kategori)) {
    $query .= " AND kategori = '$kategori'";
}

$query .= " ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: #5B6FED; 
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .header-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header-section h2 {
            color: #333;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        
        .btn-info {
            background: #6f42c1;
            color: white;
            font-size: 12px;
            padding: 6px 12px;
        }
        
        .btn-info:hover {
            background: #5a32a3;
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
            font-size: 12px;
            padding: 6px 12px;
        }
        
        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            font-size: 12px;
            padding: 6px 12px;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        .search-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .search-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .search-section input,
        .search-section select {
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            flex: 1;
            min-width: 200px;
            transition: border 0.3s;
        }

        .search-section input:focus,
        .search-section select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .search-section button {
            padding: 10px 30px;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-fiksi { background: #e3f2fd; color: #1976d2; }
        .badge-nonfiksi { background: #f3e5f5; color: #7b1fa2; }
        .badge-non-fiksi { background: #f3e5f5; color: #7b1fa2; }
        .badge-teknologi { background: #e8f5e9; color: #388e3c; }
        .badge-novel { background: #fff3e0; color: #f57c00; }
        .badge-sains { background: #fff3e0; color: #e65100; }
        .badge-sejarah { background: #fce4ec; color: #c2185b; }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .search-result-info {
            background: #fff3cd;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #856404;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📚 Kelola Data Buku</h1>
        <div>
            <a href="Dashboard.admin.php">Dashboard</a>
            <a href="log-out.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php 
                    if ($_GET['success'] == 'add') echo "✅ Buku berhasil ditambahkan!";
                    if ($_GET['success'] == 'edit') echo "✅ Buku berhasil diupdate!";
                    if ($_GET['success'] == 'delete') echo "✅ Buku berhasil dihapus!";
                ?>
            </div>
        <?php endif; ?>
        
        <div class="header-section">
            <h2>Data Buku Perpustakaan</h2>
            <a href="tambah-buku.php" class="btn btn-primary">+ Tambah Buku Baru</a>
        </div>
        
        <div class="search-section">
            <?php if (!empty($search) || !empty($kategori)): ?>
                <div class="search-result-info">
                    🔍 Menampilkan hasil pencarian
                    <?php if (!empty($search)): ?>
                        untuk: <strong>"<?= htmlspecialchars($search) ?>"</strong>
                    <?php endif; ?>
                    <?php if (!empty($kategori)): ?>
                        kategori: <strong><?= htmlspecialchars($kategori) ?></strong>
                    <?php endif; ?>
                    (<?= mysqli_num_rows($result) ?> hasil ditemukan)
                </div>
            <?php endif; ?>

            <form method="GET" class="search-form">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Cari kode buku, judul, pengarang, penerbit, atau tahun..." 
                    value="<?= htmlspecialchars($search) ?>"
                >
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <option value="Fiksi" <?= $kategori == 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                    <option value="Non-Fiksi" <?= $kategori == 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                    <option value="Teknologi" <?= $kategori == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                    <option value="Novel" <?= $kategori == 'Novel' ? 'selected' : '' ?>>Novel</option>
                    <option value="Sains" <?= $kategori == 'Sains' ? 'selected' : '' ?>>Sains</option>
                    <option value="Sejarah" <?= $kategori == 'Sejarah' ? 'selected' : '' ?>>Sejarah</option>
                </select>
                <button type="submit" class="btn btn-primary">🔍 Cari</button>
                <a href="pinjam.php" class="btn" style="background: #6c757d; color: white;">Reset</a>
            </form>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($row['kode_buku']) ?></strong></td>
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= htmlspecialchars($row['pengarang']) ?></td>
                                <td><?= htmlspecialchars($row['penerbit']) ?></td>
                                <td><?= htmlspecialchars($row['tahun_terbit']) ?></td>
                                <td><span class="badge badge-<?= strtolower(str_replace(' ', '-', $row['kategori'])) ?>"><?= htmlspecialchars($row['kategori']) ?></span></td>
                                <td><strong><?= htmlspecialchars($row['jumlah_stok']) ?></strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detail-buku.php?id=<?= $row['id'] ?>" class="btn btn-info" title="Lihat Detail">Detail</a>
                                        <a href="edit-buku.php?id=<?= $row['id'] ?>" class="btn btn-warning" title="Edit Buku">Edit</a>
                                        <a href="pinjam.php?delete=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?')" title="Hapus Buku">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="no-data">
                                <?php if (!empty($search) || !empty($kategori)): ?>
                                    📚 Tidak ada buku yang sesuai dengan pencarian "<?= htmlspecialchars($search) ?>"
                                    <?php if (!empty($kategori)): ?>
                                        dalam kategori <?= htmlspecialchars($kategori) ?>
                                    <?php endif; ?>
                                    <br><br>
                                    <a href="pinjam.php" class="btn btn-primary">Lihat Semua Buku</a>
                                <?php else: ?>
                                    📚 Belum ada data buku. <a href="tambah-buku.php">Tambah buku baru</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>