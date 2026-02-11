<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

// Get book ID from URL
$id_buku = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_buku == 0) {
    header("Location: pinjam.php");
    exit();
}

// Fetch book data
$sql = "SELECT * FROM buku WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: pinjam.php");
    exit();
}

$buku = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - <?= htmlspecialchars($buku['judul']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 30px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 {
            font-size: 24px;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            padding: 8px 20px;
            text-decoration: none;
            color: #667eea;
            border: 2px solid #667eea;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: #667eea;
            color: white;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .back-button:hover {
            transform: translateX(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .detail-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .book-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 3px solid #667eea;
        }

        .book-icon-large {
            font-size: 80px;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }

        .book-title {
            font-size: 32px;
            color: #333;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .book-code {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 15px;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s;
            border-left: 4px solid #667eea;
        }

        .info-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .info-label {
            font-weight: 700;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
        }

        .info-value {
            color: #333;
            display: flex;
            align-items: center;
            font-size: 16px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-available {
            background: #d4edda;
            color: #155724;
        }

        .status-limited {
            background: #fff3cd;
            color: #856404;
        }

        .status-unavailable {
            background: #f8d7da;
            color: #721c24;
        }

        .kategori-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .kategori-fiksi {
            background: #cfe2ff;
            color: #084298;
        }

        .kategori-non-fiksi {
            background: #fff3cd;
            color: #664d03;
        }

        .kategori-novel {
            background: #e7d4ff;
            color: #6f42c1;
        }

        .kategori-other {
            background: #e2e3e5;
            color: #383d41;
        }

        .stok-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stok-number {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
        }

        .stok-bar {
            flex: 1;
            height: 10px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }

        .stok-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.3s;
        }

        .additional-info {
            margin-top: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .additional-info h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .additional-info p {
            color: #666;
            line-height: 1.8;
            font-size: 15px;
        }

        @media (max-width: 768px) {
            .detail-card {
                padding: 25px;
            }

            .book-title {
                font-size: 24px;
            }

            .info-item {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .nav-links a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📚 Detail Buku</h1>
        <div class="nav-links">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="dashboard.admin.php">Dashboard</a>
            <?php else: ?>
                <a href="dashboard.user.php">Dashboard</a>
            <?php endif; ?>
            <a href="log-out.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <a href="pinjam.php" class="back-button">
            ← Kembali ke Daftar Buku
        </a>

        <div class="detail-card">
            <div class="book-header">
                <div class="book-icon-large">📖</div>
                <h1 class="book-title"><?= htmlspecialchars($buku['judul']) ?></h1>
                <div class="book-code"><?= htmlspecialchars($buku['kode_buku']) ?></div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">
                        <span>✍️</span>
                        <span>Pengarang</span>
                    </div>
                    <div class="info-value"><?= htmlspecialchars($buku['pengarang']) ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span>🏢</span>
                        <span>Penerbit</span>
                    </div>
                    <div class="info-value"><?= htmlspecialchars($buku['penerbit']) ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span>📅</span>
                        <span>Tahun Terbit</span>
                    </div>
                    <div class="info-value"><?= htmlspecialchars($buku['tahun_terbit']) ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span>📚</span>
                        <span>Kategori</span>
                    </div>
                    <div class="info-value">
                        <?php
                        $kategori_class = 'kategori-other';
                        if ($buku['kategori'] == 'Fiksi') {
                            $kategori_class = 'kategori-fiksi';
                        } elseif ($buku['kategori'] == 'Non-Fiksi') {
                            $kategori_class = 'kategori-non-fiksi';
                        } elseif ($buku['kategori'] == 'Novel') {
                            $kategori_class = 'kategori-novel';
                        }
                        ?>
                        <span class="kategori-badge <?= $kategori_class ?>">
                            <?= htmlspecialchars($buku['kategori']) ?>
                        </span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span>📦</span>
                        <span>Stok Tersedia</span>
                    </div>
                    <div class="info-value">
                        <div class="stok-info">
                            <span class="stok-number"><?= $buku['jumlah_stok'] ?></span>
                            <div class="stok-bar">
                                <?php
                                // Asumsi stok maksimal 20 untuk perhitungan bar
                                $stok_percentage = min(($buku['jumlah_stok'] / 20) * 100, 100);
                                ?>
                                <div class="stok-fill" style="width: <?= $stok_percentage ?>%"></div>
                            </div>
                            <span>
                                <?php
                                if ($buku['jumlah_stok'] > 5) {
                                    echo '<span class="status-badge status-available">Tersedia</span>';
                                } elseif ($buku['jumlah_stok'] > 0) {
                                    echo '<span class="status-badge status-limited">Terbatas</span>';
                                } else {
                                    echo '<span class="status-badge status-unavailable">Habis</span>';
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="additional-info">
                <h3><span>ℹ️</span> Informasi Tambahan</h3>
                <p>
                    Buku ini tersedia di perpustakaan dengan kode <strong><?= htmlspecialchars($buku['kode_buku']) ?></strong>. 
                    <?php if ($buku['jumlah_stok'] > 0): ?>
                        Saat ini tersedia <strong><?= $buku['jumlah_stok'] ?> eksemplar</strong> yang dapat dipinjam.
                    <?php else: ?>
                        Mohon maaf, buku ini sedang tidak tersedia. Silakan cek kembali nanti.
                    <?php endif; ?>
                </p>
            </div>

            <?php if (!empty($buku['deskripsi'])): ?>
            <div class="additional-info" style="margin-top: 20px; background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%); border-left-color: #ffc107;">
                <h3><span>📖</span> Sinopsis / Deskripsi</h3>
                <p style="white-space: pre-line;"><?= htmlspecialchars($buku['deskripsi']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>