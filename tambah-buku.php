<?php
session_start();

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "peminjaman_buku";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success_message = "";
$error_message = "";

// Handle Tambah Buku (untuk admin)
if (isset($_POST['tambah_buku']) && $_SESSION['role'] == 'admin') {
    $kode_buku = trim($_POST['kode_buku']);
    $judul = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);
    $kategori = trim($_POST['kategori']);
    $jumlah_stok = intval($_POST['jumlah_stok']);
    $deskripsi = trim($_POST['deskripsi']);
    
    $sql = "INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun_terbit, kategori, jumlah_stok, deskripsi) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssis", $kode_buku, $judul, $pengarang, $penerbit, $tahun_terbit, $kategori, $jumlah_stok, $deskripsi);
    
    if ($stmt->execute()) {
        $success_message = "Buku berhasil ditambahkan!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Handle Edit Buku (untuk admin)
if (isset($_POST['edit_buku']) && $_SESSION['role'] == 'admin') {
    $id = intval($_POST['id']);
    $kode_buku = trim($_POST['kode_buku']);
    $judul = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);
    $kategori = trim($_POST['kategori']);
    $jumlah_stok = intval($_POST['jumlah_stok']);
    $deskripsi = trim($_POST['deskripsi']);
    
    $sql = "UPDATE buku SET kode_buku=?, judul=?, pengarang=?, penerbit=?, tahun_terbit=?, kategori=?, jumlah_stok=?, deskripsi=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssisi", $kode_buku, $judul, $pengarang, $penerbit, $tahun_terbit, $kategori, $jumlah_stok, $deskripsi, $id);
    
    if ($stmt->execute()) {
        $success_message = "Buku berhasil diupdate!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Handle Hapus Buku (untuk admin)
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = intval($_GET['hapus']);
    $sql = "DELETE FROM buku WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = "Buku berhasil dihapus!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Fetch books dengan search dan filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

$sql = "SELECT * FROM buku WHERE 1=1";
if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (judul LIKE '%$search_escaped%' OR pengarang LIKE '%$search_escaped%' OR kode_buku LIKE '%$search_escaped%')";
}
if ($kategori_filter) {
    $sql .= " AND kategori = '" . $conn->real_escape_string($kategori_filter) . "'";
}
$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-title {
            color: white;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-links {
            display: flex;
            gap: 15px;
        }

        .navbar-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            background: rgba(255,255,255,0.1);
        }

        .navbar-links a:hover {
            background: rgba(255,255,255,0.2);
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-section h2 {
            color: #2c3e50;
            font-size: 24px;
        }

        .btn-tambah {
            background: #6366f1;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-tambah:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
        }

        .search-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 12px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }

        .select-kategori {
            padding: 12px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            min-width: 200px;
        }

        .btn-cari {
            background: #6366f1;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-cari:hover {
            background: #4f46e5;
        }

        .btn-reset {
            background: #6b7280;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-reset:hover {
            background: #4b5563;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }

        th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
            color: #6b7280;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-fiksi {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-non-fiksi {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-novel {
            background: #fce7f3;
            color: #9f1239;
        }

        .badge-komik {
            background: #dcfce7;
            color: #166534;
        }

        .btn-action {
            padding: 7px 14px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 3px;
            transition: all 0.2s;
        }

        .btn-detail {
            background: #8b5cf6;
            color: white;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-hapus {
            background: #ef4444;
            color: white;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background: white;
            margin: 40px auto;
            padding: 0;
            border-radius: 16px;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 16px 16px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 20px;
            font-weight: 600;
        }

        .close {
            color: white;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
            line-height: 1;
        }

        .close:hover {
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 30px;
            max-height: calc(90vh - 80px);
            overflow-y: auto;
        }

        /* Custom Scrollbar */
        .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #5568d3;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102,126,234,0.4);
        }

        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">
            📚 Kelola Data Buku
        </div>
        <div class="navbar-links">
            <a href="<?= $_SESSION['role'] == 'admin' ? 'Dashboard.admin.php' : 'dashboard.user.php' ?>">Dashboard</a>
            <a href="log-out.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success">✅ <?= $success_message ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">❌ <?= $error_message ?></div>
        <?php endif; ?>

        <div class="header-section">
            <h2>Data Buku Perpustakaan</h2>
            <?php if ($_SESSION['role'] == 'admin'): ?>
            <button class="btn-tambah" onclick="openModal('addModal')">
                + Tambah Buku Baru
            </button>
            <?php endif; ?>
        </div>

        <div class="search-section">
            <input type="text" class="search-input" id="searchInput" placeholder="Cari judul, pengarang, atau kode buku..." value="<?= htmlspecialchars($search) ?>">
            <select class="select-kategori" id="kategoriFilter">
                <option value="">Semua Kategori</option>
                <option value="Fiksi" <?= $kategori_filter == 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                <option value="Non-Fiksi" <?= $kategori_filter == 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                <option value="Novel" <?= $kategori_filter == 'Novel' ? 'selected' : '' ?>>Novel</option>
                <option value="Komik" <?= $kategori_filter == 'Komik' ? 'selected' : '' ?>>Komik</option>
            </select>
            <button class="btn-cari" onclick="searchBooks()">🔍 Cari</button>
            <button class="btn-reset" onclick="resetSearch()">Reset</button>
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
                    <?php 
                    if ($result && $result->num_rows > 0) {
                        $no = 1;
                        while ($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['kode_buku']) ?></strong></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['pengarang']) ?></td>
                        <td><?= htmlspecialchars($row['penerbit']) ?></td>
                        <td><?= htmlspecialchars($row['tahun_terbit']) ?></td>
                        <td>
                            <span class="badge badge-<?= strtolower(str_replace(' ', '-', $row['kategori'])) ?>">
                                <?= htmlspecialchars($row['kategori']) ?>
                            </span>
                        </td>
                        <td><strong><?= $row['jumlah_stok'] ?></strong></td>
                        <td>
                            <button class="btn-action btn-detail" onclick="window.location.href='detail-buku.php?id=<?= $row['id'] ?>'">Detail</button>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <button class="btn-action btn-edit" onclick='editBook(<?= json_encode($row) ?>)'>Edit</button>
                            <button class="btn-action btn-hapus" onclick="hapusBuku(<?= $row['id'] ?>)">Hapus</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='9' style='text-align:center; padding:40px; color:#9ca3af;'>Tidak ada data buku</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Buku -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>📚 Tambah Buku Baru</h3>
                <span class="close" onclick="closeModal('addModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Kode Buku *</label>
                        <input type="text" name="kode_buku" class="form-control" placeholder="Contoh: BK001" required>
                    </div>
                    <div class="form-group">
                        <label>Judul Buku *</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Pengarang *</label>
                            <input type="text" name="pengarang" class="form-control" placeholder="Nama pengarang" required>
                        </div>
                        <div class="form-group">
                            <label>Penerbit *</label>
                            <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun Terbit *</label>
                            <input type="number" name="tahun_terbit" class="form-control" placeholder="2024" min="1900" max="2100" required>
                        </div>
                        <div class="form-group">
                            <label>Kategori *</label>
                            <select name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Fiksi">Fiksi</option>
                                <option value="Non-Fiksi">Non-Fiksi</option>
                                <option value="Novel">Novel</option>
                                <option value="Komik">Komik</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Stok *</label>
                        <input type="number" name="jumlah_stok" class="form-control" placeholder="0" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" placeholder="Masukkan deskripsi atau sinopsis buku..."></textarea>
                    </div>
                    <button type="submit" name="tambah_buku" class="btn-submit">Tambah Buku</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>✏️ Edit Buku</h3>
                <span class="close" onclick="closeModal('editModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Kode Buku *</label>
                        <input type="text" name="kode_buku" id="edit_kode_buku" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Judul Buku *</label>
                        <input type="text" name="judul" id="edit_judul" class="form-control" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Pengarang *</label>
                            <input type="text" name="pengarang" id="edit_pengarang" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Penerbit *</label>
                            <input type="text" name="penerbit" id="edit_penerbit" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun Terbit *</label>
                            <input type="number" name="tahun_terbit" id="edit_tahun_terbit" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Kategori *</label>
                            <select name="kategori" id="edit_kategori" class="form-control" required>
                                <option value="Fiksi">Fiksi</option>
                                <option value="Non-Fiksi">Non-Fiksi</option>
                                <option value="Novel">Novel</option>
                                <option value="Komik">Komik</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Stok *</label>
                        <input type="number" name="jumlah_stok" id="edit_jumlah_stok" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                    </div>
                    <button type="submit" name="edit_buku" class="btn-submit">Update Buku</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'block';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function editBook(book) {
            document.getElementById('edit_id').value = book.id;
            document.getElementById('edit_kode_buku').value = book.kode_buku;
            document.getElementById('edit_judul').value = book.judul;
            document.getElementById('edit_pengarang').value = book.pengarang;
            document.getElementById('edit_penerbit').value = book.penerbit;
            document.getElementById('edit_tahun_terbit').value = book.tahun_terbit;
            document.getElementById('edit_kategori').value = book.kategori;
            document.getElementById('edit_jumlah_stok').value = book.jumlah_stok;
            document.getElementById('edit_deskripsi').value = book.deskripsi || '';
            openModal('editModal');
        }

        function hapusBuku(id) {
            if (confirm('Yakin ingin menghapus buku ini?')) {
                window.location.href = `?hapus=${id}`;
            }
        }

        function searchBooks() {
            const search = document.getElementById('searchInput').value;
            const kategori = document.getElementById('kategoriFilter').value;
            window.location.href = `?search=${encodeURIComponent(search)}&kategori=${encodeURIComponent(kategori)}`;
        }

        function resetSearch() {
            window.location.href = 'pinjam.php';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Enter key to search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchBooks();
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>