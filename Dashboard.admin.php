<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Larang browser simpan cache — mencegah tombol Back setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Paksa Chrome tidak cache halaman ini -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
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
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 20px;
            border: 1px solid white;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .welcome-card h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .welcome-card p {
            color: #666;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            color: #333;
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid #667eea;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .menu-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #667eea;
        }
        
        .menu-card p {
            color: #666;
            font-size: 14px;
        }
        
        .menu-card.data-buku {
            border-left-color: #667eea;
        }
        
        .menu-card.data-buku h3 {
            color: #667eea;
        }
        
        .menu-card.transaksi {
            border-left-color: #f093fb;
        }
        
        .menu-card.transaksi h3 {
            color: #f093fb;
        }
        
        .menu-card.kelola-anggota {
            border-left-color: #4facfe;
        }
        
        .menu-card.kelola-anggota h3 {
            color: #4facfe;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Dashboard Admin</h1>
        <div class="user-info">
            <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
            <a href="log-out.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Selamat Datang di Panel Admin</h2>
            <p>Pilih menu di bawah ini untuk mengelola sistem</p>
        </div>
        
        <h3 style="margin-bottom: 15px; color: #333;">Pilih Menu</h3>
        <div class="menu-grid">
            <a href="pinjam.php" class="menu-card data-buku">
                <h3>📚 Kelola Data Buku</h3>
                <p>Tambah, edit, hapus, dan lihat data buku dalam sistem</p>
            </a>
            
            <a href="transaksi.php" class="menu-card transaksi">
                <h3>💳 Transaksi</h3>
                <p>Kelola transaksi peminjaman dan pengembalian buku</p>
            </a>
            
            <a href="kelola_anggota.php" class="menu-card kelola-anggota">
                <h3>👥 Kelola Anggota</h3>
                <p>Manajemen data anggota perpustakaan</p>
            </a>
        </div>
    </div>

    <script>
        // Chrome menggunakan "bfcache" (back-forward cache)
        // Event pageshow mendeteksi saat halaman dimuat dari cache tombol Back
        window.addEventListener("pageshow", function(event) {
            // persisted = true artinya halaman dari cache (tombol Back ditekan)
            if (event.persisted) {
                // Paksa reload dari server, bukan dari cache
                window.location.reload();
            }
        });
    </script>
</body>
</html>