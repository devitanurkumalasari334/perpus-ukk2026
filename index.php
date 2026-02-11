<?php
// Database configuration
$host = 'localhost';
$dbname = 'devita_dbb';
$user = 'root';
$pass = '';

// Sample data (replace with actual DB connection)
$kategori_data = [
    ['id_kategori' => 1, 'nama_kategori' => 'Plastik', 'deskripsi' => 'Sampah berbahan plastik seperti botol, kantong, ke...', 'harga_per_kg' => 3000, 'dapat_didaur_ulang' => 1],
    ['id_kategori' => 2, 'nama_kategori' => 'Kertas', 'deskripsi' => 'Kertas bekas, kardus, koran, majalah', 'harga_per_kg' => 2000, 'dapat_didaur_ulang' => 1],
    ['id_kategori' => 3, 'nama_kategori' => 'Logam', 'deskripsi' => 'Kaleng, besi, aluminium, tembaga', 'harga_per_kg' => 5000, 'dapat_didaur_ulang' => 1],
    ['id_kategori' => 4, 'nama_kategori' => 'Kaca', 'deskripsi' => 'Botol kaca, pecahan kaca yang aman', 'harga_per_kg' => 1500, 'dapat_didaur_ulang' => 1],
    ['id_kategori' => 5, 'nama_kategori' => 'Organik', 'deskripsi' => 'Sisa makanan, daun, ranting', 'harga_per_kg' => 500, 'dapat_didaur_ulang' => 1],
    ['id_kategori' => 6, 'nama_kategori' => 'Elektronik', 'deskripsi' => 'Sampah elektronik seperti HP, kabel, baterai', 'harga_per_kg' => 8000, 'dapat_didaur_ulang' => 1],
];

$sampah_data = [
    ['id_sampah' => 1, 'id_kategori' => 1, 'nama_item' => 'Botol Plastik Minuman', 'berat_kg' => 15.50, 'tanggal_masuk' => '2024-02-01', 'lokasi_pengumpulan' => 'TPS Kelurahan Sukamaju', 'status_pemrosesan' => 'Selesai Didaur Ulang', 'petugas' => 'Budi Santoso', 'catatan' => 'Kondisi bersih dan kering'],
    ['id_sampah' => 2, 'id_kategori' => 2, 'nama_item' => 'Kardus Bekas', 'berat_kg' => 25.00, 'tanggal_masuk' => '2024-02-02', 'lokasi_pengumpulan' => 'TPS Kelurahan Sukamaju', 'status_pemrosesan' => 'Selesai Didaur Ulang', 'petugas' => 'Siti Aminah', 'catatan' => 'Kardus dalam kondisi baik'],
    ['id_sampah' => 3, 'id_kategori' => 1, 'nama_item' => 'Kantong Plastik', 'berat_kg' => 8.30, 'tanggal_masuk' => '2024-02-03', 'lokasi_pengumpulan' => 'TPS Kelurahan Makmur', 'status_pemrosesan' => 'Sedang Diproses', 'petugas' => 'Budi Santoso', 'catatan' => null],
    ['id_sampah' => 4, 'id_kategori' => 3, 'nama_item' => 'Kaleng Minuman', 'berat_kg' => 12.70, 'tanggal_masuk' => '2024-02-03', 'lokasi_pengumpulan' => 'TPS Kelurahan Makmur', 'status_pemrosesan' => 'Dikumpulkan', 'petugas' => 'Ahmad Rizki', 'catatan' => 'Sudah dipisahkan dari tutup'],
    ['id_sampah' => 5, 'id_kategori' => 5, 'nama_item' => 'Sisa Sayuran', 'berat_kg' => 45.00, 'tanggal_masuk' => '2024-02-04', 'lokasi_pengumpulan' => 'Pasar Segar', 'status_pemrosesan' => 'Sedang Diproses', 'petugas' => 'Dewi Lestari', 'catatan' => 'Untuk kompos'],
    ['id_sampah' => 6, 'id_kategori' => 2, 'nama_item' => 'Koran Bekas', 'berat_kg' => 18.50, 'tanggal_masuk' => '2024-02-05', 'lokasi_pengumpulan' => 'TPS Kelurahan Sukamaju', 'status_pemrosesan' => 'Dikumpulkan', 'petugas' => 'Siti Aminah', 'catatan' => null],
];

// Map kategori by id
$kategori_map = [];
foreach ($kategori_data as $k) {
    $kategori_map[$k['id_kategori']] = $k['nama_kategori'];
}

function getStatusClass($status) {
    switch ($status) {
        case 'Selesai Didaur Ulang': return 'status-done';
        case 'Sedang Diproses': return 'status-process';
        case 'Dikumpulkan': return 'status-collected';
        default: return 'status-default';
    }
}

function getKategoriIcon($nama) {
    $icons = [
        'Plastik' => '🧴',
        'Kertas' => '📦',
        'Logam' => '⚙️',
        'Kaca' => '🫙',
        'Organik' => '🌿',
        'Elektronik' => '💻',
    ];
    return $icons[$nama] ?? '♻️';
}

function getKategoriColor($id) {
    $colors = [1 => '#3ecf8e', 2 => '#f59e0b', 3 => '#6366f1', 4 => '#06b6d4', 5 => '#22c55e', 6 => '#f43f5e'];
    return $colors[$id] ?? '#94a3b8';
}

$total_berat = array_sum(array_column($sampah_data, 'berat_kg'));
$total_nilai = 0;
foreach ($sampah_data as $s) {
    $harga = $kategori_data[$s['id_kategori'] - 1]['harga_per_kg'] ?? 0;
    $total_nilai += $s['berat_kg'] * $harga;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Pengelolaan Sampah — devita_dbb</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0a0f0d;
    --surface: #111a14;
    --surface2: #162019;
    --border: #1e2d22;
    --accent: #3ecf8e;
    --accent2: #2fb87b;
    --text: #e8f0ea;
    --muted: #6b8a72;
    --muted2: #4a6350;
    --danger: #f43f5e;
    --warning: #f59e0b;
    --info: #06b6d4;
    --purple: #8b5cf6;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    font-size: 14px;
    line-height: 1.6;
  }

  /* Noise texture overlay */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 9999;
    opacity: 0.4;
  }

  /* ── Header ── */
  header {
    border-bottom: 1px solid var(--border);
    padding: 0 40px;
    background: rgba(10,15,13,0.92);
    backdrop-filter: blur(12px);
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
    max-width: 1400px;
    margin: 0 auto;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 18px;
    letter-spacing: -0.5px;
  }

  .logo-icon {
    width: 32px; height: 32px;
    background: var(--accent);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
  }

  .logo span { color: var(--accent); }

  .header-badge {
    background: var(--surface2);
    border: 1px solid var(--border);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    color: var(--muted);
    font-family: 'DM Mono', monospace;
  }

  /* ── Main ── */
  main {
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 40px 80px;
  }

  /* ── Stats Bar ── */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 48px;
  }

  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 20px 24px;
    position: relative;
    overflow: hidden;
    transition: border-color 0.2s;
  }

  .stat-card:hover { border-color: var(--accent); }

  .stat-card::after {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 80px; height: 80px;
    background: var(--accent);
    border-radius: 50%;
    opacity: 0.05;
  }

  .stat-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--muted);
    margin-bottom: 8px;
  }

  .stat-value {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--text);
    line-height: 1;
  }

  .stat-value span { color: var(--accent); }
  .stat-sub { font-size: 12px; color: var(--muted); margin-top: 6px; }

  /* ── Section Headers ── */
  .section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
  }

  .section-title {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .section-title .icon {
    width: 36px; height: 36px;
    background: rgba(62,207,142,0.12);
    border: 1px solid rgba(62,207,142,0.25);
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
  }

  .section-meta { font-size: 12px; color: var(--muted); }
  .count-badge {
    background: rgba(62,207,142,0.12);
    color: var(--accent);
    border: 1px solid rgba(62,207,142,0.25);
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
  }

  /* ── Kategori Grid ── */
  .kategori-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 60px;
  }

  .kategori-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px;
    position: relative;
    overflow: hidden;
    transition: all 0.25s ease;
    cursor: default;
  }

  .kategori-card:hover {
    transform: translateY(-3px);
    border-color: var(--card-color, var(--accent));
    box-shadow: 0 12px 40px rgba(0,0,0,0.4);
  }

  .kategori-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--card-color, var(--accent));
    border-radius: 14px 14px 0 0;
  }

  .kategori-card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 14px;
  }

  .kategori-icon-wrap {
    width: 44px; height: 44px;
    background: color-mix(in srgb, var(--card-color, var(--accent)) 15%, transparent);
    border: 1px solid color-mix(in srgb, var(--card-color, var(--accent)) 30%, transparent);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
  }

  .kategori-id {
    font-size: 11px;
    color: var(--muted2);
    font-family: 'DM Mono', monospace;
    background: var(--surface2);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid var(--border);
  }

  .kategori-name {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
    color: var(--text);
  }

  .kategori-desc {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 16px;
    line-height: 1.5;
  }

  .kategori-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 14px;
    border-top: 1px solid var(--border);
  }

  .harga-tag {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--card-color, var(--accent));
  }

  .harga-unit { font-size: 11px; color: var(--muted); font-weight: 400; font-family: 'DM Sans', sans-serif; }

  .recycle-badge {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    padding: 4px 9px;
    border-radius: 20px;
    font-weight: 500;
  }

  .recycle-yes {
    background: rgba(62,207,142,0.1);
    color: var(--accent);
    border: 1px solid rgba(62,207,142,0.2);
  }

  /* ── Data Sampah Table ── */
  .table-wrap {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
  }

  .table-scroll { overflow-x: auto; }

  table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
  }

  thead {
    background: var(--surface2);
    border-bottom: 1px solid var(--border);
  }

  th {
    padding: 14px 18px;
    text-align: left;
    font-family: 'Syne', sans-serif;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--muted);
    white-space: nowrap;
  }

  th:first-child { padding-left: 24px; }
  th:last-child { padding-right: 24px; }

  tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
  }

  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: rgba(62,207,142,0.03); }

  td {
    padding: 14px 18px;
    vertical-align: middle;
    color: var(--text);
  }

  td:first-child { padding-left: 24px; }
  td:last-child { padding-right: 24px; }

  .id-cell {
    font-family: 'DM Mono', monospace;
    font-size: 12px;
    color: var(--muted);
    background: var(--surface2);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid var(--border);
    display: inline-block;
  }

  .item-name {
    font-weight: 500;
    font-size: 14px;
  }

  .kategori-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid;
  }

  .berat-cell {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 15px;
  }

  .berat-unit { font-size: 11px; color: var(--muted); font-weight: 400; font-family: 'DM Sans', sans-serif; }

  .date-cell { font-size: 13px; color: var(--muted); white-space: nowrap; }

  .lokasi-cell {
    font-size: 13px;
    max-width: 160px;
    line-height: 1.4;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
  }

  .status-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
  }

  .status-done { background: rgba(62,207,142,0.12); color: #3ecf8e; border: 1px solid rgba(62,207,142,0.25); }
  .status-process { background: rgba(245,158,11,0.12); color: #f59e0b; border: 1px solid rgba(245,158,11,0.25); }
  .status-collected { background: rgba(99,102,241,0.12); color: #818cf8; border: 1px solid rgba(99,102,241,0.25); }

  .petugas-cell {
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .avatar {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--accent);
    color: var(--bg);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .catatan-cell {
    font-size: 12px;
    color: var(--muted);
    max-width: 140px;
    font-style: italic;
  }

  .null-tag { color: var(--muted2); font-style: italic; font-size: 12px; }

  /* ── Section gap ── */
  .section { margin-bottom: 60px; }

  /* ── Responsive ── */
  @media (max-width: 1024px) {
    .kategori-grid { grid-template-columns: repeat(2, 1fr); }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    main { padding: 24px 20px 60px; }
    header { padding: 0 20px; }
  }

  @media (max-width: 640px) {
    .kategori-grid { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
  }

  /* ── Animations ── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .stat-card { animation: fadeUp 0.4s ease both; }
  .stat-card:nth-child(1) { animation-delay: 0.05s; }
  .stat-card:nth-child(2) { animation-delay: 0.1s; }
  .stat-card:nth-child(3) { animation-delay: 0.15s; }
  .stat-card:nth-child(4) { animation-delay: 0.2s; }

  .kategori-card { animation: fadeUp 0.5s ease both; }
  .kategori-card:nth-child(1) { animation-delay: 0.1s; }
  .kategori-card:nth-child(2) { animation-delay: 0.15s; }
  .kategori-card:nth-child(3) { animation-delay: 0.2s; }
  .kategori-card:nth-child(4) { animation-delay: 0.25s; }
  .kategori-card:nth-child(5) { animation-delay: 0.3s; }
  .kategori-card:nth-child(6) { animation-delay: 0.35s; }

  .table-wrap { animation: fadeUp 0.5s 0.2s ease both; }
</style>
</head>
<body>

<header>
  <div class="header-inner">
    <div class="logo">
      <div class="logo-icon">♻️</div>
      Sampah<span>Track</span>
    </div>
    <div class="header-badge">devita_dbb · localhost</div>
  </div>
</header>

<main>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-label">Total Item Sampah</div>
      <div class="stat-value"><?= count($sampah_data) ?><span> item</span></div>
      <div class="stat-sub">Terdaftar dalam sistem</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Total Berat</div>
      <div class="stat-value"><?= number_format($total_berat, 1) ?><span> kg</span></div>
      <div class="stat-sub">Berat keseluruhan sampah</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Estimasi Nilai</div>
      <div class="stat-value">Rp<span><?= number_format($total_nilai / 1000, 0) ?>k</span></div>
      <div class="stat-sub">Berdasarkan harga kategori</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Kategori Aktif</div>
      <div class="stat-value"><?= count($kategori_data) ?><span> jenis</span></div>
      <div class="stat-sub">Semua dapat didaur ulang</div>
    </div>
  </div>

  <!-- Kategori Section -->
  <div class="section">
    <div class="section-header">
      <div class="section-title">
        <div class="icon">🗂️</div>
        Kategori Sampah
      </div>
      <div style="display:flex; align-items:center; gap:10px;">
        <span class="section-meta">Tabel: kategori_sampah</span>
        <span class="count-badge"><?= count($kategori_data) ?> kategori</span>
      </div>
    </div>

    <div class="kategori-grid">
      <?php foreach ($kategori_data as $k):
        $color = getKategoriColor($k['id_kategori']);
        $icon = getKategoriIcon($k['nama_kategori']);
        $harga_fmt = number_format($k['harga_per_kg'], 0, ',', '.');
      ?>
      <div class="kategori-card" style="--card-color: <?= $color ?>">
        <div class="kategori-card-head">
          <div class="kategori-icon-wrap"><?= $icon ?></div>
          <span class="kategori-id">#<?= $k['id_kategori'] ?></span>
        </div>
        <div class="kategori-name"><?= htmlspecialchars($k['nama_kategori']) ?></div>
        <div class="kategori-desc"><?= htmlspecialchars($k['deskripsi']) ?></div>
        <div class="kategori-footer">
          <div>
            <div class="harga-tag">Rp <?= $harga_fmt ?><span class="harga-unit">/kg</span></div>
          </div>
          <span class="recycle-badge recycle-yes">♻️ Dapat Didaur Ulang</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Data Sampah Table -->
  <div class="section">
    <div class="section-header">
      <div class="section-title">
        <div class="icon">🗃️</div>
        Data Sampah
      </div>
      <div style="display:flex; align-items:center; gap:10px;">
        <span class="section-meta">Tabel: data_sampah</span>
        <span class="count-badge"><?= count($sampah_data) ?> record</span>
      </div>
    </div>

    <div class="table-wrap">
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Item</th>
              <th>Kategori</th>
              <th>Berat (kg)</th>
              <th>Tgl Masuk</th>
              <th>Lokasi</th>
              <th>Status</th>
              <th>Petugas</th>
              <th>Catatan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($sampah_data as $s):
              $kat_nama = $kategori_map[$s['id_kategori']] ?? '—';
              $kat_color = getKategoriColor($s['id_kategori']);
              $kat_icon = getKategoriIcon($kat_nama);
              $status_class = getStatusClass($s['status_pemrosesan']);
              $initials = implode('', array_map(fn($w) => strtoupper($w[0]), explode(' ', $s['petugas'])));
              $initials = substr($initials, 0, 2);
              $avatar_colors = ['#3ecf8e','#f59e0b','#6366f1','#06b6d4','#22c55e'];
              $av_color = $avatar_colors[crc32($s['petugas']) % count($avatar_colors)];
              $berat = number_format($s['berat_kg'], 2, '.', '');
            ?>
            <tr>
              <td><span class="id-cell"><?= $s['id_sampah'] ?></span></td>
              <td><div class="item-name"><?= htmlspecialchars($s['nama_item']) ?></div></td>
              <td>
                <span class="kategori-pill" style="background: color-mix(in srgb, <?= $kat_color ?> 12%, transparent); color: <?= $kat_color ?>; border-color: color-mix(in srgb, <?= $kat_color ?> 28%, transparent);">
                  <?= $kat_icon ?> <?= htmlspecialchars($kat_nama) ?>
                </span>
              </td>
              <td>
                <span class="berat-cell"><?= $berat ?><span class="berat-unit"> kg</span></span>
              </td>
              <td><span class="date-cell"><?= date('d M Y', strtotime($s['tanggal_masuk'])) ?></span></td>
              <td><div class="lokasi-cell"><?= htmlspecialchars($s['lokasi_pengumpulan']) ?></div></td>
              <td><span class="status-badge <?= $status_class ?>"><?= htmlspecialchars($s['status_pemrosesan']) ?></span></td>
              <td>
                <div class="petugas-cell">
                  <div class="avatar" style="background: <?= $av_color ?>; color: #0a0f0d;"><?= $initials ?></div>
                  <?= htmlspecialchars($s['petugas']) ?>
                </div>
              </td>
              <td>
                <?php if ($s['catatan']): ?>
                  <span class="catatan-cell"><?= htmlspecialchars($s['catatan']) ?></span>
                <?php else: ?>
                  <span class="null-tag">— kosong</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</main>

</body>
</html>