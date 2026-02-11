<?php
session_start();

// Uncomment jika sudah ada sistem login
// if (!isset($_SESSION['user_logged_in'])) {
//     header("Location: login.php");
//     exit();
// }

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "peminjaman_buku";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// ===== HANDLE CETAK PDF =====
if (isset($_GET['cetak_pdf'])) {
    require_once('fpdf/fpdf.php');
    
    // Ambil semua filter
    $filter_status = isset($_GET['filter_status']) && $_GET['filter_status'] != '' ? $_GET['filter_status'] : '';
    $filter_tanggal_pinjam = isset($_GET['filter_tanggal_pinjam']) && $_GET['filter_tanggal_pinjam'] != '' ? $_GET['filter_tanggal_pinjam'] : '';
    $filter_tanggal_kembali = isset($_GET['filter_tanggal_kembali']) && $_GET['filter_tanggal_kembali'] != '' ? $_GET['filter_tanggal_kembali'] : '';
    $filter_anggota = isset($_GET['filter_anggota']) && $_GET['filter_anggota'] != '' ? $_GET['filter_anggota'] : '';
    $filter_buku = isset($_GET['filter_buku']) && $_GET['filter_buku'] != '' ? $_GET['filter_buku'] : '';
    
    class PDF extends FPDF
    {
        private $filters;
        
        function __construct($orientation='P', $unit='mm', $size='A4', $filters=array())
        {
            parent::__construct($orientation, $unit, $size);
            $this->filters = $filters;
        }
        
        function Header()
        {
            $this->SetFont('Arial', 'B', 16);
            $this->Cell(0, 10, 'LAPORAN DATA TRANSAKSI PEMINJAMAN BUKU', 0, 1, 'C');
            
            $this->SetFont('Arial', '', 10);
            $this->Cell(0, 5, 'Perpustakaan', 0, 1, 'C');
            
            // Tampilkan filter yang aktif
            if (!empty($this->filters)) {
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(0, 5, 'Filter: ' . implode(', ', $this->filters), 0, 1, 'C');
            }
            
            $this->SetFont('Arial', 'I', 9);
            $this->Cell(0, 5, 'Dicetak pada: ' . date('d F Y, H:i:s'), 0, 1, 'C');
            
            $this->Ln(3);
            $this->SetLineWidth(0.5);
            $this->Line(10, $this->GetY(), 200, $this->GetY());
            $this->Ln(5);
        }
        
        function Footer()
        {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'C');
        }
    }
    
    // Build filter info untuk header
    $filter_info = array();
    if ($filter_status) {
        $status_label = $filter_status == 'dipinjam' ? 'Sedang Dipinjam' 
                      : ($filter_status == 'dikembalikan' ? 'Dikembalikan' : 'Terlambat');
        $filter_info[] = "Status: $status_label";
    }
    if ($filter_tanggal_pinjam) {
        $filter_info[] = "Tgl Pinjam: " . date('d M Y', strtotime($filter_tanggal_pinjam));
    }
    if ($filter_tanggal_kembali) {
        $filter_info[] = "Tgl Kembali: " . date('d M Y', strtotime($filter_tanggal_kembali));
    }
    if ($filter_anggota) {
        $anggota_query = "SELECT nama FROM users WHERE id = " . intval($filter_anggota);
        $anggota_res = $conn->query($anggota_query);
        if ($anggota_res && $anggota_res->num_rows > 0) {
            $anggota_data = $anggota_res->fetch_assoc();
            $filter_info[] = "Anggota: " . $anggota_data['nama'];
        }
    }
    if ($filter_buku) {
        $buku_query = "SELECT judul FROM buku WHERE id = " . intval($filter_buku);
        $buku_res = $conn->query($buku_query);
        if ($buku_res && $buku_res->num_rows > 0) {
            $buku_data = $buku_res->fetch_assoc();
            $filter_info[] = "Buku: " . $buku_data['judul'];
        }
    }
    
    $pdf = new PDF('P', 'mm', 'A4', $filter_info);
    $pdf->AliasNbPages();
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->AddPage();
    
    // Build query dengan filter
    $where_conditions = array();
    
    if ($filter_status) {
        if ($filter_status == 'terlambat') {
            $where_conditions[] = "t.status = 'dipinjam' AND t.tanggal_kembali_target < CURDATE()";
        } else {
            $where_conditions[] = "t.status = '" . $conn->real_escape_string($filter_status) . "'";
        }
    }
    
    if ($filter_tanggal_pinjam) {
        $where_conditions[] = "DATE(t.tanggal_pinjam) = '" . $conn->real_escape_string($filter_tanggal_pinjam) . "'";
    }
    
    if ($filter_tanggal_kembali) {
        $where_conditions[] = "(DATE(t.tanggal_kembali_aktual) = '" . $conn->real_escape_string($filter_tanggal_kembali) . "' OR (t.tanggal_kembali_aktual IS NULL AND DATE(t.tanggal_kembali_target) = '" . $conn->real_escape_string($filter_tanggal_kembali) . "'))";
    }
    
    if ($filter_anggota) {
        $where_conditions[] = "t.id_anggota = " . intval($filter_anggota);
    }
    
    if ($filter_buku) {
        $where_conditions[] = "t.id_buku = " . intval($filter_buku);
    }
    
    $query = "SELECT t.*, 
            u.nama as nama_anggota, 
            u.username,
            b.judul as judul_buku, 
            b.pengarang,
            b.kode_buku,
            CASE 
                WHEN t.status = 'dipinjam' AND t.tanggal_kembali_target < CURDATE() THEN 'terlambat'
                ELSE t.status
            END as status_display,
            CASE 
                WHEN t.status = 'dipinjam' AND t.tanggal_kembali_target < CURDATE() 
                THEN DATEDIFF(CURDATE(), t.tanggal_kembali_target) * 3000
                ELSE t.denda
            END as denda_calculated
            FROM transaksi t
            LEFT JOIN users u ON t.id_anggota = u.id
            LEFT JOIN buku b ON t.id_buku = b.id";
    
    if (count($where_conditions) > 0) {
        $query .= " WHERE " . implode(" AND ", $where_conditions);
    }
    
    $query .= " ORDER BY t.id DESC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $no = 1;
        
        while ($row = $result->fetch_assoc()) {
            if ($pdf->GetY() > 250) {
                $pdf->AddPage();
            }
            
            $pdf->SetFillColor(230, 230, 250);
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Cell(0, 7, 'TRANSAKSI #' . $no . ' - TRX' . str_pad($row['id'], 3, '0', STR_PAD_LEFT), 1, 1, 'L', true);
            
            $pdf->SetFont('Arial', '', 10);
            $col1_width = 45;
            $col2_width = 145;
            $line_height = 6;
            
            // ID Transaksi
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'ID Transaksi', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell($col2_width, $line_height, ': TRX' . str_pad($row['id'], 3, '0', STR_PAD_LEFT), 1, 1);
            
            // Nama Anggota
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Nama Anggota', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell($col2_width, $line_height, ': ' . $row['nama_anggota'], 1, 1);
            
            // Username
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Username', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell($col2_width, $line_height, ': @' . $row['username'], 1, 1);
            
            // Judul Buku
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Judul Buku', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell($col2_width, $line_height, ': ' . $row['judul_buku'], 1, 1);
            
            // Pengarang
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Pengarang', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell($col2_width, $line_height, ': ' . $row['pengarang'], 1, 1);
            
            // Kode Buku
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Kode Buku', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell($col2_width, $line_height, ': ' . $row['kode_buku'], 1, 1);
            
            // Tanggal Pinjam
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Tanggal Pinjam', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            $tanggal_pinjam = date('d F Y', strtotime($row['tanggal_pinjam']));
            $pdf->Cell($col2_width, $line_height, ': ' . $tanggal_pinjam, 1, 1);
            
            // Tanggal Kembali
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Tanggal Kembali', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            if ($row['tanggal_kembali_aktual']) {
                $tanggal_kembali = date('d F Y', strtotime($row['tanggal_kembali_aktual']));
            } else {
                $tanggal_kembali = date('d F Y', strtotime($row['tanggal_kembali_target'])) . ' (Target)';
            }
            $pdf->Cell($col2_width, $line_height, ': ' . $tanggal_kembali, 1, 1);
            
            // Status
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Status', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            
            if ($row['status_display'] == 'dikembalikan') {
                $pdf->SetTextColor(0, 128, 0);
                $status_text = 'Dikembalikan';
            } elseif ($row['status_display'] == 'dipinjam') {
                $pdf->SetTextColor(255, 140, 0);
                $status_text = 'Sedang Dipinjam';
            } else {
                $pdf->SetTextColor(255, 0, 0);
                $status_text = 'Terlambat';
            }
            $pdf->Cell($col2_width, $line_height, ': ' . $status_text, 1, 1);
            $pdf->SetTextColor(0, 0, 0);
            
            // Denda
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($col1_width, $line_height, 'Denda', 1, 0);
            $pdf->SetFont('Arial', '', 10);
            
            $denda_text = $row['denda_calculated'] ? 'Rp ' . number_format($row['denda_calculated'], 0, ',', '.') : '-';
            if ($row['denda_calculated'] > 0) {
                $pdf->SetTextColor(255, 0, 0);
            }
            $pdf->Cell($col2_width, $line_height, ': ' . $denda_text, 1, 1);
            $pdf->SetTextColor(0, 0, 0);
            
            // Catatan jika ada
            if (!empty($row['catatan'])) {
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->Cell($col1_width, $line_height, 'Catatan', 1, 0);
                $pdf->SetFont('Arial', '', 10);
                $pdf->Cell($col2_width, $line_height, ': ' . $row['catatan'], 1, 1);
            }
            
            $pdf->Ln(5);
            $no++;
        }
        
        // Ringkasan
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 7, 'RINGKASAN', 0, 1, 'L');
        $pdf->SetFont('Arial', '', 10);
        
        $result->data_seek(0);
        $total = $result->num_rows;
        $dipinjam = 0;
        $dikembalikan = 0;
        $terlambat = 0;
        $total_denda = 0;
        
        while ($row = $result->fetch_assoc()) {
            if ($row['status_display'] == 'dipinjam') $dipinjam++;
            if ($row['status_display'] == 'dikembalikan') $dikembalikan++;
            if ($row['status_display'] == 'terlambat') $terlambat++;
            $total_denda += $row['denda_calculated'];
        }
        
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(95, 6, 'Total Transaksi', 1, 0, 'L', true);
        $pdf->Cell(95, 6, ': ' . $total . ' transaksi', 1, 1, 'L');
        
        if (!$filter_status || $filter_status == 'dipinjam') {
            $pdf->Cell(95, 6, 'Sedang Dipinjam', 1, 0, 'L', true);
            $pdf->Cell(95, 6, ': ' . $dipinjam . ' transaksi', 1, 1, 'L');
        }
        
        if (!$filter_status || $filter_status == 'dikembalikan') {
            $pdf->Cell(95, 6, 'Dikembalikan', 1, 0, 'L', true);
            $pdf->Cell(95, 6, ': ' . $dikembalikan . ' transaksi', 1, 1, 'L');
        }
        
        if (!$filter_status || $filter_status == 'terlambat') {
            $pdf->Cell(95, 6, 'Terlambat', 1, 0, 'L', true);
            $pdf->Cell(95, 6, ': ' . $terlambat . ' transaksi', 1, 1, 'L');
        }
        
        $pdf->Cell(95, 6, 'Total Denda', 1, 0, 'L', true);
        $pdf->Cell(95, 6, ': Rp ' . number_format($total_denda, 0, ',', '.'), 1, 1, 'L');
        
    } else {
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Tidak ada data transaksi' . ($filter_status ? ' dengan filter yang dipilih' : ''), 0, 1, 'C');
    }
    
    $conn->close();
    
    // Generate filename berdasarkan filter
    $filename = 'Laporan_Transaksi';
    if (!empty($filter_info)) {
        $filename .= '_' . str_replace(array(' ', ':', ','), '_', implode('_', $filter_info));
    }
    $filename .= '_' . date('Y-m-d') . '.pdf';
    
    $pdf->Output('I', $filename);
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_transaction':
                $id_anggota = $_POST['id_anggota'];
                $id_buku = $_POST['id_buku'];
                $tanggal_pinjam = $_POST['tanggal_pinjam'];
                $tanggal_kembali_target = $_POST['tanggal_kembali_target'];
                $catatan = $_POST['catatan'];
                
                $sql = "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali_target, status, catatan) 
                        VALUES (?, ?, ?, ?, 'dipinjam', ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iisss", $id_anggota, $id_buku, $tanggal_pinjam, $tanggal_kembali_target, $catatan);
                
                if ($stmt->execute()) {
                    $update_sql = "UPDATE buku SET jumlah_stok = jumlah_stok - 1 WHERE id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("i", $id_buku);
                    $update_stmt->execute();
                    
                    $success_message = "Transaksi berhasil ditambahkan!";
                } else {
                    $error_message = "Gagal menambahkan transaksi: " . $conn->error;
                }
                break;

            case 'edit_transaction':
                $transaksi_id = (int)$_POST['transaksi_id'];
                $tanggal_pinjam = $_POST['tanggal_pinjam'];
                $tanggal_kembali_target = $_POST['tanggal_kembali_target'];
                $catatan = $_POST['catatan'];

                $sql = "UPDATE transaksi SET tanggal_pinjam = ?, tanggal_kembali_target = ?, catatan = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssi", $tanggal_pinjam, $tanggal_kembali_target, $catatan, $transaksi_id);

                if ($stmt->execute()) {
                    $success_message = "Transaksi berhasil diedit!";
                } else {
                    $error_message = "Gagal mengedit transaksi: " . $conn->error;
                }
                break;
                
            case 'return_book':
                $transaksi_id = $_POST['transaksi_id'];
                $tanggal_kembali_aktual = date('Y-m-d');
                
                $get_trans = "SELECT id_buku, tanggal_kembali_target FROM transaksi WHERE id = ?";
                $stmt = $conn->prepare($get_trans);
                $stmt->bind_param("i", $transaksi_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $trans = $result->fetch_assoc();
                
                $denda = 0;
                $target_date = new DateTime($trans['tanggal_kembali_target']);
                $return_date = new DateTime($tanggal_kembali_aktual);
                $diff = $target_date->diff($return_date);
                
                if ($return_date > $target_date) {
                    $days_late = $diff->days;
                    $denda = $days_late * 3000;
                }
                
                $sql = "UPDATE transaksi SET status = 'dikembalikan', tanggal_kembali_aktual = ?, denda = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sii", $tanggal_kembali_aktual, $denda, $transaksi_id);
                
                if ($stmt->execute()) {
                    $update_sql = "UPDATE buku SET jumlah_stok = jumlah_stok + 1 WHERE id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("i", $trans['id_buku']);
                    $update_stmt->execute();
                    
                    $success_message = "Buku berhasil dikembalikan!" . ($denda > 0 ? " Denda: Rp " . number_format($denda, 0, ',', '.') : "");
                } else {
                    $error_message = "Gagal memproses pengembalian: " . $conn->error;
                }
                break;
                
            case 'delete_transaction':
                $transaksi_id = $_POST['transaksi_id'];
                
                $sql = "DELETE FROM transaksi WHERE id = ? AND status = 'dikembalikan'";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $transaksi_id);
                
                if ($stmt->execute()) {
                    $success_message = "Transaksi berhasil dihapus!";
                } else {
                    $error_message = "Gagal menghapus transaksi: " . $conn->error;
                }
                break;
        }
    }
}

// Get statistics
$stats_sql = "SELECT 
    COUNT(*) as total_transaksi,
    SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) as sedang_dipinjam,
    SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) as sudah_dikembalikan,
    SUM(CASE WHEN status = 'dipinjam' AND tanggal_kembali_target < CURDATE() THEN 1 ELSE 0 END) as terlambat
FROM transaksi";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Get transactions with filters
$where_clauses = [];
$params = [];
$types = "";

if (isset($_GET['status']) && $_GET['status'] != '') {
    if ($_GET['status'] == 'terlambat') {
        $where_clauses[] = "t.status = 'dipinjam' AND t.tanggal_kembali_target < CURDATE()";
    } else {
        $where_clauses[] = "t.status = ?";
        $params[] = $_GET['status'];
        $types .= "s";
    }
}

if (isset($_GET['search']) && $_GET['search'] != '') {
    $where_clauses[] = "(u.nama LIKE ? OR u.username LIKE ? OR b.judul LIKE ? OR b.pengarang LIKE ? OR b.kode_buku LIKE ? OR CONCAT('TRX', LPAD(t.id, 3, '0')) LIKE ?)";
    $search_param = "%" . $_GET['search'] . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ssssss";
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

$sql = "SELECT t.*, 
        u.nama as nama_anggota, 
        u.username,
        b.judul as judul_buku, 
        b.pengarang,
        b.kode_buku,
        CASE 
            WHEN t.status = 'dipinjam' AND t.tanggal_kembali_target < CURDATE() THEN 'terlambat'
            ELSE t.status
        END as status_display,
        CASE 
            WHEN t.status = 'dipinjam' AND t.tanggal_kembali_target < CURDATE() 
            THEN DATEDIFF(CURDATE(), t.tanggal_kembali_target) * 3000
            ELSE t.denda
        END as denda_calculated
        FROM transaksi t
        LEFT JOIN users u ON t.id_anggota = u.id
        LEFT JOIN buku b ON t.id_buku = b.id
        $where_sql
        ORDER BY t.id DESC";

if (count($params) > 0) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

$users_sql = "SELECT id, nama, username FROM users ORDER BY nama";
$users_result = $conn->query($users_sql);

$buku_sql = "SELECT id, kode_buku, judul, pengarang, jumlah_stok FROM buku WHERE jumlah_stok > 0 ORDER BY judul";
$buku_result = $conn->query($buku_sql);

$all_rows = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $all_rows[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - Dashboard Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #5B6FED;
            min-height: 100vh;
        }

        .header {
            background: #5B6FED;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-logout {
            background-color: white;
            color: #5a67d8;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .card-header h2 {
            color: #2d3748;
            font-size: 22px;
        }

        .btn-primary {
            background-color: #5a67d8;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background-color: #4c51bf;
            transform: translateY(-2px);
        }

        /* Tombol Cetak PDF */
        .pdf-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-pdf {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-pdf:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .btn-pdf.dipinjam {
            background-color: #ffc107;
            color: black;
        }

        .btn-pdf.dipinjam:hover {
            background-color: #e0a800;
        }

        .btn-pdf.dikembalikan {
            background-color: #17a2b8;
        }

        .btn-pdf.dikembalikan:hover {
            background-color: #138496;
        }

        .btn-pdf.terlambat {
            background-color: #dc3545;
        }

        .btn-pdf.terlambat:hover {
            background-color: #c82333;
        }

        /* Modal Cetak PDF */
        .filter-group {
            margin-bottom: 20px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 14px;
        }

        .filter-group select,
        .filter-group input[type="date"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 14px;
        }

        .filter-group select:focus,
        .filter-group input[type="date"]:focus {
            outline: none;
            border-color: #5a67d8;
        }

        .filter-info {
            background: #e6f7ff;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #1890ff;
            font-size: 13px;
            color: #0050b3;
        }

        .btn-cetak-pdf {
            background-color: #28a745;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-cetak-pdf:hover {
            background-color: #218838;
        }

        .filter-chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .chip {
            background: #e2e8f0;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            color: #2d3748;
            cursor: pointer;
            transition: all 0.3s;
        }

        .chip:hover {
            background: #cbd5e0;
        }

        .chip.active {
            background: #5a67d8;
            color: white;
        }

        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 14px;
        }

        .search-box input:focus {
            outline: none;
            border-color: #5a67d8;
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
        }

        .filter-select {
            padding: 12px 15px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 14px;
            min-width: 180px;
            cursor: pointer;
        }

        .filter-select:focus {
            outline: none;
            border-color: #5a67d8;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #8B5CF6;   
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .stat-card.warning {
           background: #EC4899;
        }

        .stat-card.success {
             background: #06B6D4; 
        }

        .stat-card.info {
              background: #10B981; 
        }

        .stat-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f7fafc;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2d3748;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #4a5568;
        }

        tbody tr:hover {
            background-color: #f7fafc;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .status-badge.dipinjam {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-badge.dikembalikan {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-badge.terlambat {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
            color: white;
        }

        .btn-return  { background-color: #10b981; }
        .btn-delete  { background-color: #ef4444; }
        .btn-detail  { background-color: #5a67d8; }
        .btn-print   { background-color: #f6ad55; }
        .btn-edit    { background-color: #48bb78; }

        .btn-action:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-box {
            background: white;
            border-radius: 10px;
            padding: 30px;
            width: 90%;
            max-width: 620px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        .modal-header h2 { color: #2d3748; }
        .close-modal {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #718096;
            line-height: 1;
        }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 500;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-group input:disabled,
        .form-group select:disabled {
            background-color: #f0f0f0;
            color: #718096;
            cursor: not-allowed;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }
        .btn-cancel {
            background-color: #e2e8f0;
            color: #2d3748;
            padding: 10px 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
        }
        .btn-save {
            background-color: #48bb78;
            color: white;
            padding: 10px 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
        }
        .btn-save:hover {
            background-color: #38a169;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }

        .detail-section { margin-bottom: 18px; }
        .detail-section-title {
            font-size: 13px;
            font-weight: 600;
            color: #5a67d8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: #718096; font-size: 14px; min-width: 150px; }
        .detail-value { color: #2d3748; font-size: 14px; font-weight: 500; text-align: right; }

        .detail-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 22px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
        }
        .btn-modal-print {
            background-color: #f6ad55;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
        }
        .btn-modal-print:hover { background-color: #ed8936; }

        .print-area { display: none; }

        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area {
                display: block !important;
                position: absolute;
                top: 0; left: 0;
                width: 100%;
                padding: 40px;
            }
            .print-header {
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 3px solid #5a67d8;
                padding-bottom: 15px;
            }
            .print-header h1 { font-size: 22px; color: #2d3748; }
            .print-header p { color: #718096; font-size: 13px; }
            .print-title {
                text-align: center;
                font-size: 18px;
                font-weight: 700;
                color: #5a67d8;
                margin: 20px 0;
            }
            .print-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            .print-table td {
                padding: 10px 14px;
                border-bottom: 1px solid #e2e8f0;
                font-size: 13px;
                color: #2d3748;
            }
            .print-table tr:nth-child(even) td { background-color: #f7fafc; }
            .print-footer { margin-top: 40px; display: flex; justify-content: space-between; }
            .print-signature .sig-line {
                width: 180px;
                border-bottom: 1px solid #2d3748;
                margin-top: 50px;
                margin-bottom: 5px;
            }
            .print-signature p { font-size: 12px; color: #4a5568; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="header no-print">
    <h1>📚 Dashboard Admin - Kelola Transaksi</h1>
    <div class="header-right">
        <span>Selamat datang, Administrator</span>
        <a href="dashboard.admin.php" class="btn-logout">Kembali</a>
    </div>
</div>

<div class="container no-print">
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
        <div class="alert alert-error"><?= $error_message ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Transaksi</h3>
            <div class="number"><?= $stats['total_transaksi'] ?? 0 ?></div>
        </div>
        <div class="stat-card warning">
            <h3>Sedang Dipinjam</h3>
            <div class="number"><?= $stats['sedang_dipinjam'] ?? 0 ?></div>
        </div>
        <div class="stat-card success">
            <h3>Dikembalikan</h3>
            <div class="number"><?= $stats['sudah_dikembalikan'] ?? 0 ?></div>
        </div>
        <div class="stat-card info">
            <h3>Terlambat</h3>
            <div class="number"><?= $stats['terlambat'] ?? 0 ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>📋 Daftar Transaksi Peminjaman</h2>
            <button class="btn-primary" onclick="openModal()">+ Tambah Transaksi Baru</button>
        </div>

        <!-- TOMBOL CETAK PDF -->
        <div class="pdf-buttons">
            <button onclick="openCetakModal()" class="btn-pdf">
                📄 Cetak Transaksi (PDF)
            </button>
        </div>

        <form method="GET" action="">
            <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                <div class="search-result-info">
                    🔍 Menampilkan hasil pencarian
                    <?php if (!empty($_GET['search'])): ?>
                        untuk: <strong>"<?= htmlspecialchars($_GET['search']) ?>"</strong>
                    <?php endif; ?>
                    <?php if (!empty($_GET['status'])): ?>
                        status: <strong><?= $_GET['status'] == 'dipinjam' ? 'Sedang Dipinjam' : ($_GET['status'] == 'dikembalikan' ? 'Dikembalikan' : 'Terlambat') ?></strong>
                    <?php endif; ?>
                    (<?= count($all_rows) ?> hasil ditemukan)
                </div>
            <?php endif; ?>

            <div class="search-filter">
                <div class="search-box">
                    <input type="text" name="search" placeholder="Cari nama anggota, username, judul buku, pengarang, kode buku, atau ID transaksi..."
                           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <span class="search-icon">🔍</span>
                </div>
                <select class="filter-select" name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="dipinjam"      <?= isset($_GET['status']) && $_GET['status']=='dipinjam'      ? 'selected':'' ?>>Sedang Dipinjam</option>
                    <option value="dikembalikan"  <?= isset($_GET['status']) && $_GET['status']=='dikembalikan'  ? 'selected':'' ?>>Sudah Dikembalikan</option>
                    <option value="terlambat"     <?= isset($_GET['status']) && $_GET['status']=='terlambat'     ? 'selected':'' ?>>Terlambat</option>
                </select>
            </div>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Status</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($all_rows) > 0): ?>
                        <?php foreach ($all_rows as $row): ?>
                            <tr>
                                <td>TRX<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_anggota']) ?></strong><br>
                                    <small style="color:#718096;">@<?= htmlspecialchars($row['username']) ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($row['judul_buku']) ?></strong><br>
                                    <small style="color:#718096;"><?= htmlspecialchars($row['pengarang']) ?> • <?= htmlspecialchars($row['kode_buku']) ?></small>
                                </td>
                                 <td>
                                    <span class="status-badge <?= $row['status_display'] ?>">
                                        <?= $row['status_display']=='dipinjam' ? 'Sedang Dipinjam' : ($row['status_display']=='dikembalikan' ? 'Dikembalikan' : 'Terlambat') ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></td>
                                <td><?= $row['tanggal_kembali_aktual'] ? date('d M Y', strtotime($row['tanggal_kembali_aktual'])) : date('d M Y', strtotime($row['tanggal_kembali_target'])) ?></td>
                                <td><?= $row['denda_calculated'] > 0 ? 'Rp '.number_format($row['denda_calculated'],0,',','.') : '-' ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($row['status'] == 'dipinjam'): ?>
                                            <button type="button" class="btn-action btn-edit"
                                                    onclick="openEditModal(<?= (int)$row['id'] ?>)">Edit</button>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="return_book">
                                                <input type="hidden" name="transaksi_id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn-action btn-return"
                                                        onclick="return confirm('Apakah buku sudah dikembalikan?')">Kembalikan</button>
                                            </form>
                                        <?php else: ?>
                                            <button type="button" class="btn-action btn-print"
                                                    onclick="printBukti(<?= (int)$row['id'] ?>)">Cetak</button>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="delete_transaction">
                                                <input type="hidden" name="transaksi_id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn-action btn-delete"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">Hapus</button>
                                            </form>

                                            <button type="button" class="btn-action btn-detail"
                                                onclick="openDetailModal(<?= (int)$row['id'] ?>)">Detail</button>

                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                                        <h3>📭 Tidak Ada Hasil</h3>
                                        <p>Tidak ada transaksi yang sesuai dengan pencarian Anda.</p>
                                        <br>
                                        <a href="transaksi.php" class="btn-primary" style="text-decoration:none;">Lihat Semua Transaksi</a>
                                    <?php else: ?>
                                        <h3>📭 Belum Ada Transaksi</h3>
                                        <p>Silakan tambah transaksi baru dengan klik tombol "Tambah Transaksi Baru" di atas.</p>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Tambah Transaksi Peminjaman</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add_transaction">
            <div class="form-group">
                <label>Pilih Anggota *</label>
                <select name="id_anggota" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php if ($users_result && $users_result->num_rows > 0) { $users_result->data_seek(0); while($user=$users_result->fetch_assoc()): ?>
                        <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['nama']) ?> (@<?= htmlspecialchars($user['username']) ?>)</option>
                    <?php endwhile; } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Pilih Buku *</label>
                <select name="id_buku" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php if ($buku_result && $buku_result->num_rows > 0) { $buku_result->data_seek(0); while($buku=$buku_result->fetch_assoc()): ?>
                        <option value="<?= $buku['id'] ?>"><?= htmlspecialchars($buku['judul']) ?> - <?= htmlspecialchars($buku['pengarang']) ?> (Stok: <?= $buku['jumlah_stok'] ?>)</option>
                    <?php endwhile; } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam *</label>
                <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kembali (Target) *</label>
                <input type="date" name="tanggal_kembali_target" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-primary">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalEdit">
    <div class="modal-box">
        <div class="modal-header">
            <h2>✏️ Edit Transaksi</h2>
            <button class="close-modal" onclick="closeEditModal()">&times;</button>
        </div>
        <form method="POST" action="" id="formEdit">
            <input type="hidden" name="action" value="edit_transaction">
            <input type="hidden" name="transaksi_id" id="editTransaksiId" value="">

            <div class="form-group">
                <label>Nama Anggota</label>
                <input type="text" id="editNamaAnggota" value="" disabled>
            </div>
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" id="editJudulBuku" value="" disabled>
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam *</label>
                <input type="date" name="tanggal_pinjam" id="editTanggalPinjam" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kembali (Target) *</label>
                <input type="date" name="tanggal_kembali_target" id="editTanggalKembali" required>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" id="editCatatan" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ========== MODAL: Cetak PDF ========== -->
<div class="modal-overlay" id="modalCetak">
    <div class="modal-box">
        <div class="modal-header">
            <h2>📄 Cetak Transaksi (PDF)</h2>
            <button class="close-modal" onclick="closeCetakModal()">&times;</button>
        </div>
        
        <div class="filter-info">
            💡 Pilih filter di bawah untuk mencetak data sesuai kebutuhan. Kosongkan semua filter untuk mencetak semua transaksi.
        </div>

        <form id="formCetakPDF" method="GET" action="" target="_blank">
            <input type="hidden" name="cetak_pdf" value="1">
            
            <div class="filter-group">
                <label>Filter berdasarkan Status</label>
                <select name="filter_status" id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="dipinjam">Sedang Dipinjam</option>
                    <option value="dikembalikan">Dikembalikan</option>
                    <option value="terlambat">Terlambat</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Filter berdasarkan Tanggal Pinjam</label>
                <input type="date" name="filter_tanggal_pinjam" id="filterTanggalPinjam">
                <small style="color: #718096; display: block; margin-top: 5px;">Kosongkan jika ingin semua tanggal</small>
            </div>

            <div class="filter-group">
                <label>Filter berdasarkan Tanggal Kembali</label>
                <input type="date" name="filter_tanggal_kembali" id="filterTanggalKembali">
                <small style="color: #718096; display: block; margin-top: 5px;">Kosongkan jika ingin semua tanggal</small>
            </div>

            <div class="filter-group">
                <label>Filter berdasarkan Nama Anggota</label>
                <select name="filter_anggota" id="filterAnggota">
                    <option value="">Semua Anggota</option>
                    <?php 
                    // Get unique anggota from transactions
                    $anggota_sql = "SELECT DISTINCT u.id, u.nama, u.username 
                                   FROM transaksi t 
                                   LEFT JOIN users u ON t.id_anggota = u.id 
                                   WHERE u.nama IS NOT NULL
                                   ORDER BY u.nama";
                    $anggota_result = $conn->query($anggota_sql);
                    if ($anggota_result && $anggota_result->num_rows > 0) {
                        while($anggota = $anggota_result->fetch_assoc()) {
                            echo '<option value="'.$anggota['id'].'">'.htmlspecialchars($anggota['nama']).' (@'.htmlspecialchars($anggota['username']).')</option>';
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="filter-group">
                <label>Filter berdasarkan Buku</label>
                <select name="filter_buku" id="filterBuku">
                    <option value="">Semua Buku</option>
                    <?php 
                    // Get unique books from transactions
                    $buku_sql = "SELECT DISTINCT b.id, b.judul, b.pengarang 
                                FROM transaksi t 
                                LEFT JOIN buku b ON t.id_buku = b.id 
                                WHERE b.judul IS NOT NULL
                                ORDER BY b.judul";
                    $buku_result = $conn->query($buku_sql);
                    if ($buku_result && $buku_result->num_rows > 0) {
                        while($buku = $buku_result->fetch_assoc()) {
                            echo '<option value="'.$buku['id'].'">'.htmlspecialchars($buku['judul']).' - '.htmlspecialchars($buku['pengarang']).')</option>';
                        }
                    }
                    ?>
                </select>
            </div>

            <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 5px; border-left: 4px solid #ffc107;">
                <small style="color: #856404; font-size: 13px;">
                    <strong>Tips:</strong> Anda bisa menggabungkan beberapa filter. Contoh: Status "Dikembalikan" + Tanggal Pinjam "09 Jan 2026"
                </small>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="closeCetakModal()">Batal</button>
                <button type="submit" class="btn-cetak-pdf">📄 Cetak PDF</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalDetail">
    <div class="modal-box">
        <div class="modal-header">
            <h2>📄 Detail Transaksi</h2>
            <button class="close-modal" onclick="closeDetailModal()">&times;</button>
        </div>
        <div id="detailBody"></div>
        <div class="detail-actions">
            <button class="btn-modal-print" id="btnPrintFromDetail" style="display:none;">Cetak Bukti</button>
            <button class="btn-cancel" onclick="closeDetailModal()">Tutup</button>
        </div>
    </div>
</div>

<div class="print-area" id="printArea">
    <div class="print-header">
        <h1>📚 Perpustakaan</h1>
        <p>Bukti Transaksi Peminjaman Buku</p>
    </div>
    <div class="print-title" id="printTitle"></div>
    <table class="print-table">
        <tbody id="printBody"></tbody>
    </table>
    <div class="print-footer">
        <div class="print-signature">
            <div class="sig-line"></div>
            <p>Petugas Perpustakaan</p>
        </div>
        <div class="print-signature" style="text-align:right;">
            <div class="sig-line" style="margin-left:auto;"></div>
            <p>Anggota Perpustakaan</p>
        </div>
    </div>
</div>

<script>
var transData = <?php
    $jsArr = [];
    foreach ($all_rows as $r) {
        $jsArr[] = [
            'id'                    => (int)$r['id'],
            'trx_id'                => 'TRX' . str_pad($r['id'], 3, '0', STR_PAD_LEFT),
            'nama_anggota'          => $r['nama_anggota'],
            'username'              => $r['username'],
            'judul_buku'            => $r['judul_buku'],
            'pengarang'             => $r['pengarang'],
            'kode_buku'             => $r['kode_buku'],
            'tanggal_pinjam'        => $r['tanggal_pinjam'],
            'tanggal_pinjam_display'=> date('d M Y', strtotime($r['tanggal_pinjam'])),
            'tanggal_kembali_target'=> $r['tanggal_kembali_target'],
            'tanggal_kembali_target_display' => date('d M Y', strtotime($r['tanggal_kembali_target'])),
            'tanggal_kembali_aktual'=> $r['tanggal_kembali_aktual'] ? date('d M Y', strtotime($r['tanggal_kembali_aktual'])) : '-',
            'status'                => $r['status'],
            'status_display'        => $r['status_display'],
            'denda'                 => $r['denda_calculated'] > 0 ? 'Rp ' . number_format($r['denda_calculated'], 0, ',', '.') : 'Tidak ada denda',
            'catatan'               => isset($r['catatan']) && $r['catatan'] ? $r['catatan'] : '',
        ];
    }
    echo json_encode($jsArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>;

function openModal() {
    document.getElementById('modalTambah').classList.add('active');
}
function closeModal() {
    document.getElementById('modalTambah').classList.remove('active');
}

// ===== Modal Cetak PDF =====
function openCetakModal() {
    document.getElementById('modalCetak').classList.add('active');
}
function closeCetakModal() {
    document.getElementById('modalCetak').classList.remove('active');
}

function openEditModal(id) {
    var trx = transData.find(function(t){ return t.id == id; });
    if (!trx) return;

    document.getElementById('editTransaksiId').value   = trx.id;
    document.getElementById('editNamaAnggota').value   = trx.nama_anggota + ' (@' + trx.username + ')';
    document.getElementById('editJudulBuku').value     = trx.judul_buku + ' - ' + trx.pengarang;
    document.getElementById('editTanggalPinjam').value = trx.tanggal_pinjam;
    document.getElementById('editTanggalKembali').value= trx.tanggal_kembali_target;
    document.getElementById('editCatatan').value       = trx.catatan;

    document.getElementById('modalEdit').classList.add('active');
}
function closeEditModal() {
    document.getElementById('modalEdit').classList.remove('active');
}

function openDetailModal(id) {
    var trx = transData.find(function(t){ return t.id == id; });
    if (!trx) return;

    var statusLabel = trx.status_display === 'dipinjam' ? 'Sedang Dipinjam'
                    : trx.status_display === 'dikembalikan' ? 'Dikembalikan' : 'Terlambat';

    document.getElementById('detailBody').innerHTML =
        '<div class="detail-section">' +
            '<div class="detail-section-title">Identitas Transaksi</div>' +
            '<div class="detail-row"><span class="detail-label">ID Transaksi</span><span class="detail-value">' + trx.trx_id + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="status-badge ' + trx.status_display + '">' + statusLabel + '</span></span></div>' +
        '</div>' +
        '<div class="detail-section">' +
            '<div class="detail-section-title">Data Anggota</div>' +
            '<div class="detail-row"><span class="detail-label">Nama</span><span class="detail-value">' + trx.nama_anggota + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Username</span><span class="detail-value">@' + trx.username + '</span></div>' +
        '</div>' +
        '<div class="detail-section">' +
            '<div class="detail-section-title">Data Buku</div>' +
            '<div class="detail-row"><span class="detail-label">Judul Buku</span><span class="detail-value">' + trx.judul_buku + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Pengarang</span><span class="detail-value">' + trx.pengarang + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Kode Buku</span><span class="detail-value">' + trx.kode_buku + '</span></div>' +
        '</div>' +
        '<div class="detail-section">' +
            '<div class="detail-section-title">Tanggal & Denda</div>' +
            '<div class="detail-row"><span class="detail-label">Tanggal Pinjam</span><span class="detail-value">' + trx.tanggal_pinjam_display + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Target Kembali</span><span class="detail-value">' + trx.tanggal_kembali_target_display + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Aktual Kembali</span><span class="detail-value">' + trx.tanggal_kembali_aktual + '</span></div>' +
            '<div class="detail-row"><span class="detail-label">Denda</span><span class="detail-value">' + trx.denda + '</span></div>' +
        '</div>' +
        '<div class="detail-section">' +
            '<div class="detail-section-title">Catatan</div>' +
            '<div style="padding:8px 0;color:#4a5568;font-size:14px;">' + (trx.catatan || '-') + '</div>' +
        '</div>';

    var btnPrint = document.getElementById('btnPrintFromDetail');
    if (trx.status === 'dikembalikan') {
        btnPrint.style.display = 'inline-block';
        btnPrint.onclick = function() {
            closeDetailModal();
            printBukti(trx.id);
        };
    } else {
        btnPrint.style.display = 'none';
    }

    document.getElementById('modalDetail').classList.add('active');
}
function closeDetailModal() {
    document.getElementById('modalDetail').classList.remove('active');
}

function printBukti(id) {
    var trx = transData.find(function(t){ return t.id == id; });
    if (!trx) return;

    document.getElementById('printTitle').textContent = 'Bukti Pengembalian Buku \u2014 ' + trx.trx_id;

    document.getElementById('printBody').innerHTML =
        '<tr><td style="font-weight:600;width:180px;">ID Transaksi</td><td>' + trx.trx_id + '</td></tr>' +
        '<tr><td style="font-weight:600;">Nama Anggota</td><td>' + trx.nama_anggota + ' (@' + trx.username + ')</td></tr>' +
        '<tr><td style="font-weight:600;">Judul Buku</td><td>' + trx.judul_buku + '</td></tr>' +
        '<tr><td style="font-weight:600;">Pengarang</td><td>' + trx.pengarang + '</td></tr>' +
        '<tr><td style="font-weight:600;">Kode Buku</td><td>' + trx.kode_buku + '</td></tr>' +
        '<tr><td style="font-weight:600;">Tanggal Pinjam</td><td>' + trx.tanggal_pinjam_display + '</td></tr>' +
        '<tr><td style="font-weight:600;">Target Kembali</td><td>' + trx.tanggal_kembali_target_display + '</td></tr>' +
        '<tr><td style="font-weight:600;">Aktual Kembali</td><td>' + trx.tanggal_kembali_aktual + '</td></tr>' +
        '<tr><td style="font-weight:600;">Denda</td><td>' + trx.denda + '</td></tr>' +
        '<tr><td style="font-weight:600;">Status</td><td>✅ Dikembalikan</td></tr>';

    window.print();
}

document.addEventListener('click', function(e) {
    if (e.target === document.getElementById('modalTambah'))  closeModal();
    if (e.target === document.getElementById('modalEdit'))    closeEditModal();
    if (e.target === document.getElementById('modalDetail'))  closeDetailModal();
    if (e.target === document.getElementById('modalCetak'))   closeCetakModal();
});

setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(el){ el.style.display='none'; });
}, 5000);
</script>

</body>
</html>

<?php $conn->close(); ?>