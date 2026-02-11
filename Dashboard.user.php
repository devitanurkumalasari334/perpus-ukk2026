<?php
// dashboard.php - Dashboard Siswa Perpustakaan dengan Style ReadBooks
session_start();

// CEK LOGIN
if (!isset($_SESSION['nama'])) {
    header("Location: register.php");
    exit;
}

// Ambil nama dari session
$nama_user = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - Dashboard Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: white;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 8px 35px 8px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 250px;
            font-size: 14px;
        }

        .search-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .logo-read {
            color: #333;
        }

        .logo-books {
            color: #ff6b6b;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-name {
            font-size: 14px;
            color: #555;
        }

        .menu-btn {
            background: white;
            border: 1px solid #ddd;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Stats Cards */
        .stats-section {
            margin: 30px 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            font-size: 40px;
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
        }

        .stat-info h4 {
            font-size: 14px;
            color: #999;
            margin-bottom: 5px;
        }

        .stat-info .number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        /* Main Content */
        .main-content {
            display: flex;
            gap: 30px;
            margin-top: 30px;
        }

        /* Sidebar */
        .sidebar {
            flex: 0 0 250px;
        }

        .sidebar-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .sidebar-section h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #333;
        }

        .quick-action {
            display: block;
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-action.pinjam {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .quick-action.kembali {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
            color: white;
        }

        .quick-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .borrowed-list {
            list-style: none;
        }

        .borrowed-list li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .borrowed-list li:last-child {
            border-bottom: none;
        }

        .borrowed-item-title {
            font-size: 13px;
            color: #333;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .borrowed-item-due {
            font-size: 11px;
            color: #999;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            margin-top: 5px;
        }

        .status-ok {
            background: #d4edda;
            color: #28a745;
        }

        .status-warning {
            background: #fff3cd;
            color: #856404;
        }

        .status-danger {
            background: #f8d7da;
            color: #721c24;
        }

        /* Book List Section */
        .book-list-section {
            flex: 1;
        }

        .section-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .section-header h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .genre-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .genre-tab {
            padding: 8px 20px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .genre-tab.active {
            background: #333;
            color: white;
            border-color: #333;
        }

        .genre-tab:hover {
            background: #f0f0f0;
        }

        .genre-tab.active:hover {
            background: #333;
        }

        /* Book Grid - UPDATED TO VERTICAL LAYOUT */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        /* Book Card - VERTICAL LAYOUT (Cover di atas, info di bawah) */
        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            transform: translateY(-4px);
        }

        /* Book Cover - Di bagian ATAS */
        .book-cover {
            width: 100%;
            height: 380px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0;
            text-align: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
            line-height: 1.3;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .book-cover.has-image {
            padding: 0;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .book-cover .icon,
        .book-cover > div {
            position: relative;
            z-index: 2;
        }

        .book-cover .icon {
            font-size: 80px;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        /* Different colors for each book */
        .book-card:nth-child(6n+1) .book-cover {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .book-card:nth-child(6n+2) .book-cover {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        }

        .book-card:nth-child(6n+3) .book-cover {
            background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
        }

        .book-card:nth-child(6n+4) .book-cover {
            background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
        }

        .book-card:nth-child(6n+5) .book-cover {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }

        .book-card:nth-child(6n+6) .book-cover {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        }

        /* Book Details - Di bagian BAWAH */
        .book-details {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .book-details h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: #333;
            font-weight: 700;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-details .author {
            font-size: 14px;
            color: #999;
            margin-bottom: 16px;
        }

        .book-info-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
        }

        .book-info-row strong {
            color: #555;
            font-weight: 600;
            min-width: 75px;
        }

        .stock-info {
            color: #28a745;
            font-weight: 700;
        }

        /* Book Actions */
        .book-actions {
            margin-top: auto;
            padding-top: 12px;
        }

        .btn-action {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            transition: all 0.3s;
            text-transform: none;
        }

        .btn-pinjam {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .btn-pinjam:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(40, 167, 69, 0.4);
        }

        .btn-kembalikan {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
            color: white;
        }

        .btn-kembalikan:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 193, 7, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
            background: white;
            border-radius: 10px;
            grid-column: 1 / -1;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: slideDown 0.3s;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .book-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
            }
            
            .sidebar {
                flex: 1;
            }
            
            .header-left .search-box {
                display: none;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-wrap: wrap;
            }

            .user-info {
                order: -1;
                width: 100%;
                justify-content: space-between;
                margin-bottom: 10px;
            }

            .book-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }

            .book-cover {
                height: 320px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="header-left">
                    <div class="search-box">
                        <input type="text" placeholder="Cari Buku..." id="searchInput">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>
                <div class="logo">
                    <span class="logo-read">Perpus</span><span class="logo-books">takaan</span>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo strtoupper(substr($nama_user, 0, 1)); ?></div>
                        <span class="user-name"><?php echo htmlspecialchars($nama_user); ?></span>
                    </div>
                    <button class="logout-btn" onclick="handleLogout()">Logout</button>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Stats Cards -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">📚</div>
                    <div class="stat-info">
                        <h4>Buku Dipinjam</h4>
                        <div class="number" id="countDipinjam">3</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">✅</div>
                    <div class="stat-info">
                        <h4>Total Pinjaman</h4>
                        <div class="number">15</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">📖</div>
                    <div class="stat-info">
                        <h4>Buku Tersedia</h4>
                        <div class="number">247</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <!-- Sidebar -->
            <aside class="sidebar">
                <div class="sidebar-section">
                    <h3>Menu Cepat</h3>
                    <button class="quick-action pinjam" onclick="showAvailableBooks()">
                        📖 Pinjam Buku
                    </button>
                    <button class="quick-action kembali" onclick="showBorrowedBooks()">
                        🔄 Buku Dipinjam
                    </button>
                </div>

                <div class="sidebar-section">
                    <h3>Buku yang Dipinjam</h3>
                    <ul class="borrowed-list" id="borrowedSidebar">
                        <li>
                            <div class="borrowed-item-title">Semoga Saja</div>
                            <div class="borrowed-item-due">Kembali: 20 Jan 2026</div>
                            <span class="status-badge status-ok">✓ 7 hari lagi</span>
                        </li>
                        <li>
                            <div class="borrowed-item-title">Marveluna</div>
                            <div class="borrowed-item-due">Kembali: 22 Jan 2026</div>
                            <span class="status-badge status-ok">✓ 9 hari lagi</span>
                        </li>
                        <li>
                            <div class="borrowed-item-title">Rindu Yang Tak Pernah Sirna</div>
                            <div class="borrowed-item-due">Kembali: 17 Jan 2026</div>
                            <span class="status-badge status-warning">⏰ 4 hari lagi</span>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- Main Book List -->
            <main class="book-list-section">
                <div class="section-header">
                    <h2 id="sectionTitle">Buku Tersedia untuk Dipinjam</h2>
                    <div class="genre-tabs">
                        <button class="genre-tab active" onclick="filterCategory('all', this)">Semua</button>
                        <button class="genre-tab" onclick="filterCategory('fiksi', this)">Fiksi</button>
                        <button class="genre-tab" onclick="filterCategory('nonfiksi', this)">Non-Fiksi</button>
                    </div>
                </div>

                <div id="alertMessage"></div>

                <div class="book-grid" id="bookGrid">
                    <!-- Books will be loaded here by JavaScript -->
                </div>
            </main>
        </div>
    </div>

    <script>
        // Data buku tersedia
        const bukuTersedia = [
            // FIKSI
            {id: 1, judul: 'Semoga Saja', pengarang: 'Anis Sofea', penerbit: 'Republika Penerbit', stok: 5, icon: '🌅', category: 'fiksi', cover: 'semoga saja.jpg'},
            {id: 2, judul: 'Marveluna', pengarang: 'Ita Kurniawati', penerbit: 'PT Akad Media Cakrawala', stok: 3, icon: '📜', category: 'fiksi', cover: 'marveluna.jpg'},
            {id: 3, judul: 'Cantik Itu Luka', pengarang: 'Eka Kurniawan', penerbit: 'Gramedia Pustaka Utama', stok: 7, icon: '🌺', category: 'fiksi', cover: 'cantik itu luka.jpg'},
            {id: 4, judul: 'Mariposa', pengarang: 'Luluk HF', penerbit: 'Coconut Books', stok: 4, icon: '⛵', category: 'fiksi', cover: 'mariposa.jpg'},
            {id: 5, judul: 'See You Again Love', pengarang: 'Auryn Delvina', penerbit: 'Bhuana Ilmu Populer (BIP)', stok: 4, icon: '💕', category: 'fiksi', cover: 'see you again love.jpg'},
            
            
            // NON-FIKSI
            {id: 6, judul: 'Rindu Yang Tak Pernah Sirna', pengarang: 'Henry Manampiring', penerbit: 'Kompas', stok: 6, icon: '🏛️', category: 'nonfiksi', cover: 'rindu yang tak pernah sirna.jpg'},
            {id: 7, judul: 'Filosofi Teras', pengarang: 'Mark Manson', penerbit: 'Gramedia', stok: 8, icon: '🎯', category: 'nonfiksi', cover: 'filosofi teras.jpg'},
            {id: 8, judul: 'Atomic Habits (Kebiasaan Kecil)', pengarang: 'James Clear', penerbit: 'Gramedia', stok: 4, icon: '⚡', category: 'nonfiksi', cover: 'Atomic Habits (Kebiasaan Kecil).jpg'},
            {id: 9, judul: 'Ayahku Bukan Pembohong', pengarang: 'Yuval Noah Harari', penerbit: 'KPG', stok: 5, icon: '🌍', category: 'nonfiksi', cover: 'ayahku bukan pembohong.jpg'},
        ];

        // Data buku yang dipinjam
        let bukuDipinjam = [
            {
                id: 1, 
                judul: 'Semoga Saja', 
                pengarang: 'Anis Sofea',
                penerbit: 'Republika Penerbit',
                tanggalPinjam: '2026-01-13',
                tanggalKembali: '2026-01-20',
                icon: '🌅',
                cover: 'semoga saja.jpg'
            },
            {
                id: 6, 
                judul: 'Mariposa', 
                pengarang: 'Mark Manson',
                penerbit: 'Gramedia',
                tanggalPinjam: '2026-01-15',
                tanggalKembali: '2026-01-22',
                icon: '⛵',
                cover: 'mariposa.jpg'
            },
            {
                id: 10, 
                judul: 'Rindu Yang Tak Pernah Sirna', 
                pengarang: 'Andrea Hirata',
                penerbit: 'Bentang Pustaka',
                tanggalPinjam: '2026-01-10',
                tanggalKembali: '2026-01-17',
                icon: '🏛️',
                cover: 'rindu yang tak pernah sirna.jpg'
            }
        ];

        let currentView = 'available'; // 'available' or 'borrowed'

        // Fungsi menghitung hari tersisa
        function daysRemaining(tanggalKembali) {
            const today = new Date();
            const returnDate = new Date(tanggalKembali);
            const diffTime = returnDate - today;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays;
        }

        // Fungsi format tanggal
        function formatTanggal(tanggal) {
            const date = new Date(tanggal);
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return date.toLocaleDateString('id-ID', options);
        }

        // Show available books
        function showAvailableBooks() {
            currentView = 'available';
            document.getElementById('sectionTitle').textContent = 'Buku Tersedia untuk Dipinjam';
            
            const container = document.getElementById('bookGrid');
            let html = '';
            
            bukuTersedia.forEach(buku => {
                // Generate cover HTML
                let coverHtml = '';
                if (buku.cover) {
                    coverHtml = `<div class="book-cover has-image">
                                    <img src="${buku.cover}" alt="${buku.judul}" onerror="this.parentElement.innerHTML='<div class=\\'icon\\'>${buku.icon}</div>'">
                                 </div>`;
                } else {
                    coverHtml = `<div class="book-cover">
                                    <div class="icon">${buku.icon}</div>
                                 </div>`;
                }
                
                html += `
                    <div class="book-card" data-category="${buku.category}">
                        ${coverHtml}
                        <div class="book-details">
                            <h3>${buku.judul}</h3>
                            <p class="author">by ${buku.pengarang}</p>
                            <div class="book-info-row">
                                <strong>📚 Penerbit:</strong> 
                                <span>${buku.penerbit}</span>
                            </div>
                            <div class="book-info-row">
                                <strong>📦 Stok:</strong> 
                                <span class="stock-info">${buku.stok} buku tersedia</span>
                            </div>
                            <div class="book-actions">
                                <button class="btn-action btn-pinjam" onclick="pinjamBuku(${buku.id}, '${buku.judul}', '${buku.icon}', '${buku.pengarang}', '${buku.penerbit}')">
                                    Pinjam Buku
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
            
            // Reset active tab ke "Semua"
            const tabs = document.querySelectorAll('.genre-tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            tabs[0].classList.add('active');
        }

        // Show borrowed books
        function showBorrowedBooks() {
            currentView = 'borrowed';
            document.getElementById('sectionTitle').textContent = 'Buku yang Sedang Dipinjam';
            
            const container = document.getElementById('bookGrid');
            
            if (bukuDipinjam.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon">📚</div>
                        <h3>Tidak Ada Buku yang Dipinjam</h3>
                        <p>Anda belum meminjam buku apapun saat ini</p>
                    </div>
                `;
                return;
            }
            
            let html = '';
            bukuDipinjam.forEach(buku => {
                const days = daysRemaining(buku.tanggalKembali);
                let statusBadge = '';
                
                if (days < 0) {
                    statusBadge = `<span class="status-badge status-danger">⚠️ Terlambat ${Math.abs(days)} hari</span>`;
                } else if (days <= 2) {
                    statusBadge = `<span class="status-badge status-warning">⏰ ${days} hari lagi</span>`;
                } else {
                    statusBadge = `<span class="status-badge status-ok">✓ ${days} hari lagi</span>`;
                }
                
                // Generate cover HTML
                let coverHtml = '';
                if (buku.cover) {
                    coverHtml = `<div class="book-cover has-image">
                                    <img src="${buku.cover}" alt="${buku.judul}" onerror="this.parentElement.innerHTML='<div class=\\'icon\\'>${buku.icon || '📖'}</div>'">
                                 </div>`;
                } else {
                    coverHtml = `<div class="book-cover">
                                    <div class="icon">${buku.icon || '📖'}</div>
                                 </div>`;
                }
                
                html += `
                    <div class="book-card">
                        ${coverHtml}
                        <div class="book-details">
                            <h3>${buku.judul}</h3>
                            <p class="author">by ${buku.pengarang}</p>
                            <div class="book-info-row">
                                <strong>📅 Tgl Pinjam:</strong> 
                                <span>${formatTanggal(buku.tanggalPinjam)}</span>
                            </div>
                            <div class="book-info-row">
                                <strong>⏰ Batas Kembali:</strong> 
                                <span>${formatTanggal(buku.tanggalKembali)}</span>
                            </div>
                            <div class="book-info-row">
                                ${statusBadge}
                            </div>
                            <div class="book-actions">
                                <button class="btn-action btn-kembalikan" onclick="kembalikanBuku(${buku.id}, '${buku.judul}')">
                                    Kembalikan Buku
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        // Pinjam Buku
        function pinjamBuku(id, judul, icon, pengarang, penerbit) {
            const tanggalPinjam = new Date();
            const tanggalKembali = new Date();
            tanggalKembali.setDate(tanggalKembali.getDate() + 7);
            
            bukuDipinjam.push({
                id: id,
                judul: judul,
                pengarang: pengarang,
                penerbit: penerbit,
                tanggalPinjam: tanggalPinjam.toISOString().split('T')[0],
                tanggalKembali: tanggalKembali.toISOString().split('T')[0],
                icon: icon
            });
            
            // Update counter
            document.getElementById('countDipinjam').textContent = bukuDipinjam.length;
            
            // Show alert
            showAlert(`Berhasil meminjam buku "${judul}"`);
            
            // Update sidebar
            updateBorrowedSidebar();
        }

        // Kembalikan Buku
        function kembalikanBuku(id, judul) {
            if (confirm(`Apakah Anda yakin ingin mengembalikan buku "${judul}"?`)) {
                bukuDipinjam = bukuDipinjam.filter(b => b.id !== id);
                
                // Update counter
                document.getElementById('countDipinjam').textContent = bukuDipinjam.length;
                
                // Show alert
                showAlert(`Berhasil mengembalikan buku "${judul}"`);
                
                // Refresh view
                showBorrowedBooks();
                
                // Update sidebar
                updateBorrowedSidebar();
            }
        }

        // Show alert message
        function showAlert(message) {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.innerHTML = `<div class="alert alert-success">${message}</div>`;
            
            setTimeout(() => {
                alertDiv.innerHTML = '';
            }, 3000);
        }

        // Update borrowed sidebar
        function updateBorrowedSidebar() {
            const sidebar = document.getElementById('borrowedSidebar');
            
            if (bukuDipinjam.length === 0) {
                sidebar.innerHTML = '<li style="color: #999; text-align: center; padding: 20px 0;">Tidak ada buku yang dipinjam</li>';
                return;
            }
            
            let html = '';
            bukuDipinjam.forEach(buku => {
                const days = daysRemaining(buku.tanggalKembali);
                let statusBadge = '';
                
                if (days < 0) {
                    statusBadge = `<span class="status-badge status-danger">⚠️ Terlambat</span>`;
                } else if (days <= 2) {
                    statusBadge = `<span class="status-badge status-warning">⏰ ${days} hari</span>`;
                } else {
                    statusBadge = `<span class="status-badge status-ok">✓ ${days} hari</span>`;
                }
                
                html += `
                    <li>
                        <div class="borrowed-item-title">${buku.judul}</div>
                        <div class="borrowed-item-due">Kembali: ${formatTanggal(buku.tanggalKembali)}</div>
                        ${statusBadge}
                    </li>
                `;
            });
            
            sidebar.innerHTML = html;
        }

        // Filter by category
        function filterCategory(category, element) {
            if (currentView !== 'available') return;
            
            const cards = document.querySelectorAll('.book-card');
            const tabs = document.querySelectorAll('.genre-tab');
            
            // Update active tab
            tabs.forEach(tab => tab.classList.remove('active'));
            if (element) {
                element.classList.add('active');
            }
            
            // Filter cards
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.book-card');
            
            cards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const author = card.querySelector('.author').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || author.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Handle Logout
        function handleLogout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                window.location.href = 'log-out.php';
            }
        }

        // Initialize - show available books on load
        window.addEventListener('DOMContentLoaded', function() {
            showAvailableBooks();
        });
    </script>
</body>
</html>