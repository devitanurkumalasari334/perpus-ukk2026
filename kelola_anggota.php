<?php
session_start();


// Cek apakah user sudah login (opsional - hapus jika tidak pakai login)
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: login.php");
//     exit();
// }


// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "peminjaman_buku";


$conn = mysqli_connect($host, $user, $pass, $db);


if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


// Proses HAPUS anggota
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query = "DELETE FROM anggota WHERE id_anggota = '$id'";
    if (mysqli_query($conn, $query)) {
        $success_message = "Data anggota berhasil dihapus!";
    } else {
        $error_message = "Gagal menghapus data: " . mysqli_error($conn);
    }
}


// Proses TAMBAH anggota
if (isset($_POST['tambah'])) {
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $username = mysqli_real_escape_string($conn, $_POST['username']); // BARU
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $tanggal_daftar = date('Y-m-d');


    // Hash password
    $password_hash = md5($password);


    // Validasi ID anggota sudah ada atau belum
    $check_query = "SELECT * FROM anggota WHERE id_anggota = '$id_anggota'";
    $check_result = mysqli_query($conn, $check_query);


    if (mysqli_num_rows($check_result) > 0) {
        $error_message = "ID Anggota sudah terdaftar!";
    } else {
        // Validasi username sudah ada atau belum
        $check_username = "SELECT * FROM anggota WHERE username = '$username'";
        $check_username_result = mysqli_query($conn, $check_username);
       
        if (mysqli_num_rows($check_username_result) > 0) {
            $error_message = "Username sudah digunakan!";
        } else {
            $query = "INSERT INTO anggota (id_anggota, username, nama_lengkap, email, no_telepon, alamat, tanggal_lahir, jenis_kelamin, role, password, tanggal_daftar, status)
                      VALUES ('$id_anggota', '$username', '$nama_lengkap', '$email', '$no_telepon', '$alamat', '$tanggal_lahir', '$jenis_kelamin', '$role', '$password_hash', '$tanggal_daftar', '$status')";


            if (mysqli_query($conn, $query)) {
                $success_message = "Data anggota berhasil ditambahkan!";
                // Redirect untuk menghilangkan parameter form
                header("Location: kelola_anggota.php");
                exit();
            } else {
                $error_message = "Gagal menambahkan data: " . mysqli_error($conn);
            }
        }
    }
}


// Proses EDIT anggota
if (isset($_POST['edit'])) {
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $username = mysqli_real_escape_string($conn, $_POST['username']); // BARU
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);


    // Validasi username sudah digunakan user lain atau belum
    $check_username = "SELECT * FROM anggota WHERE username = '$username' AND id_anggota != '$id_anggota'";
    $check_username_result = mysqli_query($conn, $check_username);


    if (mysqli_num_rows($check_username_result) > 0) {
        $error_message = "Username sudah digunakan oleh anggota lain!";
    } else {
        // Cek apakah password diisi
        if (!empty($password)) {
            $password_hash = md5($password);
            $update_query = "UPDATE anggota SET
                             username = '$username',
                             nama_lengkap = '$nama_lengkap',
                             email = '$email',
                             no_telepon = '$no_telepon',
                             alamat = '$alamat',
                             tanggal_lahir = '$tanggal_lahir',
                             jenis_kelamin = '$jenis_kelamin',
                             role = '$role',
                             password = '$password_hash',
                             status = '$status'
                             WHERE id_anggota = '$id_anggota'";
        } else {
            // Jika password kosong, update tanpa password
            $update_query = "UPDATE anggota SET
                             username = '$username',
                             nama_lengkap = '$nama_lengkap',
                             email = '$email',
                             no_telepon = '$no_telepon',
                             alamat = '$alamat',
                             tanggal_lahir = '$tanggal_lahir',
                             jenis_kelamin = '$jenis_kelamin',
                             role = '$role',
                             status = '$status'
                             WHERE id_anggota = '$id_anggota'";
        }


        if (mysqli_query($conn, $update_query)) {
            $success_message = "Data anggota berhasil diupdate!";
            header("Location: kelola_anggota.php");
            exit();
        } else {
            $error_message = "Gagal mengupdate data: " . mysqli_error($conn);
        }
    }
}


// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_query = "SELECT * FROM anggota WHERE id_anggota = '$id'";
    $edit_result = mysqli_query($conn, $edit_query);
    if (mysqli_num_rows($edit_result) > 0) {
        $edit_data = mysqli_fetch_assoc($edit_result);
    }
}


// Ambil semua data anggota
$query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
$result = mysqli_query($conn, $query);


// Query terpisah untuk data modal
$query_modal = "SELECT * FROM anggota ORDER BY id_anggota DESC";
$result_modal = mysqli_query($conn, $query_modal);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Dashboard Admin</title>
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
            align-items: center;
            gap: 20px;
        }


        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }


        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }


        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }


        .breadcrumb {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }


        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
            margin-right: 10px;
        }


        .breadcrumb a:hover {
            text-decoration: underline;
        }


        .content-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }


        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }


        .content-header h2 {
            color: #333;
            font-size: 24px;
        }


        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
            font-size: 14px;
        }


        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }


        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }


        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }


        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }


        /* Form Styles */
        .form-section {
            display: none;
        }


        .form-section.active {
            display: block;
        }


        .form-group {
            margin-bottom: 20px;
        }


        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }


        .form-group label span {
            color: #dc3545;
        }


        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }


        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }


        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }


        .form-group input[readonly] {
            background: #f5f5f5;
            color: #666;
        }


        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }


        .hint {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            display: block;
        }


        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }


        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: transform 0.2s;
        }


        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }


        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.2s;
        }


        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }


        /* Table Styles */
        .search-box {
            margin-bottom: 20px;
        }


        .search-box input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 300px;
            font-size: 14px;
        }


        .search-box input:focus {
            outline: none;
            border-color: #667eea;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }


        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }


        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }


        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
        }


        table tbody tr:hover {
            background: #f8f9ff;
        }


        .action-buttons {
            display: flex;
            gap: 10px;
        }


        .btn-detail {
            background: #17a2b8;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }


        .btn-detail:hover {
            background: #138496;
            transform: translateY(-2px);
        }


        .btn-edit {
            background: #ffc107;
            color: #333;
            padding: 6px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }


        .btn-edit:hover {
            background: #ffca28;
            transform: translateY(-2px);
        }


        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }


        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-2px);
        }


        .role-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            display: inline-block;
            white-space: nowrap;
            font-weight: 500;
        }


        .role-admin {
            background: #dc3545;
            color: white;
        }


        .role-user {
            background: #28a745;
            color: white;
        }


        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
            animation: fadeIn 0.3s;
        }


        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }


        .modal-content {
            background-color: white;
            margin: 3% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: slideDown 0.3s;
            max-height: 90vh;
            overflow-y: auto;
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
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }


        .modal-header h2 {
            margin: 0;
            font-size: 24px;
        }


        .close-modal {
            color: white;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            line-height: 1;
        }


        .close-modal:hover {
            transform: scale(1.2);
        }


        .modal-body {
            padding: 30px;
        }


        .profile-section {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 25px;
        }


        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 40px;
            color: white;
            font-weight: bold;
        }


        .profile-name {
            font-size: 24px;
            color: #333;
            margin-bottom: 8px;
            font-weight: 600;
        }


        .profile-id {
            font-size: 14px;
            color: #666;
            background: #f5f5f5;
            padding: 6px 18px;
            border-radius: 15px;
            display: inline-block;
        }


        .detail-status {
            margin-top: 12px;
        }


        .detail-status span {
            padding: 6px 20px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }


        .detail-section {
            margin-bottom: 25px;
        }


        .detail-section-title {
            font-size: 16px;
            color: #667eea;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
        }


        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }


        .detail-item {
            display: flex;
            flex-direction: column;
        }


        .detail-label {
            font-size: 12px;
            color: #999;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }


        .detail-value {
            font-size: 15px;
            color: #333;
            font-weight: 500;
        }


        .detail-full {
            grid-column: 1 / -1;
        }


        .modal-actions {
            padding: 20px 30px;
            background: #f8f9fa;
            border-radius: 0 0 15px 15px;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }


        .modal-btn {
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }


        .modal-btn-edit {
            background: #ffc107;
            color: #333;
        }


        .modal-btn-edit:hover {
            background: #ffca28;
            transform: translateY(-2px);
        }


        .modal-btn-close {
            background: #6c757d;
            color: white;
        }


        .modal-btn-close:hover {
            background: #5a6268;
        }


        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }


        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }


        .info-box p {
            margin: 5px 0;
            color: #1976D2;
        }


        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
           
            .search-box input {
                width: 100%;
            }
           
            table {
                font-size: 12px;
            }
           
            table th, table td {
                padding: 8px;
            }


            .modal-content {
                width: 95%;
                margin: 5% auto;
            }


            .detail-grid {
                grid-template-columns: 1fr;
            }


            .modal-actions {
                flex-direction: column;
            }


            .modal-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Admin</h1>
        <div class="header-right">
            <span>Selamat datang, Administrator</span>
            <a href="Dashboard.admin.php" class="logout-btn">← Dashboard</a>
        </div>
    </div>


    <div class="container">
        <div class="breadcrumb">
            <a href="Dashboard.admin.php">Dashboard</a> / Kelola Anggota Perpustakaan
        </div>


        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">✓ <?php echo $success_message; ?></div>
        <?php endif; ?>


        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">✗ <?php echo $error_message; ?></div>
        <?php endif; ?>


        <!-- Form Section -->
        <div class="content-box form-section <?php echo (isset($_GET['tambah']) || $edit_data) ? 'active' : ''; ?>" id="formSection">
            <div class="content-header">
                <h2><?php echo $edit_data ? '✏️ Edit Data Anggota' : '➕ Tambah Anggota Baru'; ?></h2>
            </div>


            <?php if ($edit_data): ?>
                <div class="info-box">
                    <p><strong>📋 ID Anggota:</strong> <?php echo htmlspecialchars($edit_data['id_anggota']); ?></p>
                    <p><strong>📅 Tanggal Daftar:</strong> <?php echo date('d/m/Y', strtotime($edit_data['tanggal_daftar'])); ?></p>
                </div>
            <?php endif; ?>


            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label>ID Anggota <span>*</span></label>
                        <input type="text" name="id_anggota" value="<?php echo $edit_data ? htmlspecialchars($edit_data['id_anggota']) : ''; ?>"
                               <?php echo $edit_data ? 'readonly' : 'required'; ?> placeholder="Contoh: AGT001">
                    </div>


                    <div class="form-group">
                        <label>Status <span>*</span></label>
                        <select name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Aktif" <?php echo ($edit_data && $edit_data['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Tidak Aktif" <?php echo ($edit_data && $edit_data['status'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                        </select>
                    </div>
                </div>


                <!-- BARU - FIELD USERNAME -->
                <div class="form-group">
                    <label>Username <span>*</span></label>
                    <input type="text" name="username" value="<?php echo $edit_data ? htmlspecialchars($edit_data['username']) : ''; ?>"
                           required placeholder="Username untuk login" minlength="4" maxlength="50">
                    <small class="hint">Username harus unik, minimal 4 karakter, hanya huruf, angka, dan underscore</small>
                </div>


                <div class="form-group">
                    <label>Nama Lengkap <span>*</span></label>
                    <input type="text" name="nama_lengkap" value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama_lengkap']) : ''; ?>"
                           required placeholder="Masukkan nama lengkap">
                </div>


                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span>*</span></label>
                        <input type="email" name="email" value="<?php echo $edit_data ? htmlspecialchars($edit_data['email']) : ''; ?>"
                               required placeholder="contoh@email.com">
                    </div>


                    <div class="form-group">
                        <label>No. Telepon <span>*</span></label>
                        <input type="tel" name="no_telepon" value="<?php echo $edit_data ? htmlspecialchars($edit_data['no_telepon']) : ''; ?>"
                               required placeholder="08xxxxxxxxxx">
                    </div>
                </div>


                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Lahir <span>*</span></label>
                        <input type="date" name="tanggal_lahir" value="<?php echo $edit_data ? htmlspecialchars($edit_data['tanggal_lahir']) : ''; ?>" required>
                    </div>


                    <div class="form-group">
                        <label>Jenis Kelamin <span>*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" <?php echo ($edit_data && $edit_data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php echo ($edit_data && $edit_data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>


                <div class="form-row">
                    <div class="form-group">
                        <label>Role / Level Akses <span>*</span></label>
                        <select name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="Admin" <?php echo ($edit_data && isset($edit_data['role']) && $edit_data['role'] == 'Admin') ? 'selected' : ''; ?>>👑 Admin</option>
                            <option value="User" <?php echo ($edit_data && isset($edit_data['role']) && $edit_data['role'] == 'User') ? 'selected' : ''; ?>>👤 User</option>
                        </select>
                        <small class="hint">Admin: akses penuh | User: akses terbatas</small>
                    </div>


                    <div class="form-group">
                        <label>Password <?php echo $edit_data ? '' : '<span>*</span>'; ?></label>
                        <input type="password" name="password" placeholder="<?php echo $edit_data ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 6 karakter'; ?>"
                               <?php echo $edit_data ? '' : 'required'; ?> minlength="6">
                        <?php if ($edit_data): ?>
                            <small class="hint">Kosongkan jika tidak ingin mengubah password</small>
                        <?php else: ?>
                            <small class="hint">Password minimal 6 karakter</small>
                        <?php endif; ?>
                    </div>
                </div>


                <div class="form-group">
                    <label>Alamat <span>*</span></label>
                    <textarea name="alamat" required placeholder="Masukkan alamat lengkap"><?php echo $edit_data ? htmlspecialchars($edit_data['alamat']) : ''; ?></textarea>
                </div>


                <div class="button-group">
                    <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn-submit">
                        <?php echo $edit_data ? '💾 Update Data' : '💾 Simpan Data'; ?>
                    </button>
                    <!-- DIPERBAIKI: Button Batal menggunakan history.back() -->
                    <button type="button" class="btn-cancel" onclick="window.history.back()">
                        ✖ Batal
                    </button>
                </div>
            </form>
        </div>


        <!-- Table Section -->
        <div class="content-box">
            <div class="content-header">
                <h2>📋 Data Anggota Perpustakaan</h2>
                <button onclick="showForm()" class="btn-primary">+ Tambah Anggota Baru</button>
            </div>


            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Cari anggota..." onkeyup="searchTable()">
            </div>


            <table id="anggotaTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Anggota</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0):
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['id_anggota']); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['no_telepon']); ?></td>
                        <td>
                            <?php if (isset($row['role'])): ?>
                                <span class="role-badge <?php echo $row['role'] == 'Admin' ? 'role-admin' : 'role-user'; ?>">
                                    <?php echo $row['role'] == 'Admin' ? '👑 Admin' : '👤 User'; ?>
                                </span>
                            <?php else: ?>
                                <span class="role-badge role-user">👤 User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="background: <?php echo $row['status'] == 'Aktif' ? '#28a745' : '#6c757d'; ?>; color: white; padding: 5px 12px; border-radius: 15px; font-size: 11px; display: inline-block; white-space: nowrap; font-weight: 500;">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="javascript:void(0)" onclick="showDetail('<?php echo $row['id_anggota']; ?>')" class="btn-detail">Detail</a>
                                <a href="?edit=<?php echo $row['id_anggota']; ?>" class="btn-edit">Edit</a>
                                <a href="?hapus=<?php echo $row['id_anggota']; ?>" class="btn-delete"
                                   onclick="return confirm('Yakin ingin menghapus anggota <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="9" class="no-data">Tidak ada data anggota</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


    <!-- Modal Detail Anggota -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>👤 Detail Anggota</h2>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body" id="modalBody">
                <div style="text-align: center; padding: 40px;">
                    <p>Loading...</p>
                </div>
            </div>
            <div class="modal-actions">
                <button class="modal-btn modal-btn-close" onclick="closeModal()">Tutup</button>
            </div>
        </div>
    </div>


    <script>
        // Data anggota untuk modal
        const anggotaData = {
            <?php
            $first = true;
            while ($row = mysqli_fetch_assoc($result_modal)):
                if (!$first) echo ",\n            ";
                $first = false;
            ?>
            "<?php echo $row['id_anggota']; ?>": {
                id: "<?php echo htmlspecialchars($row['id_anggota']); ?>",
                username: "<?php echo htmlspecialchars($row['username']); ?>",
                nama: "<?php echo htmlspecialchars($row['nama_lengkap']); ?>",
                email: "<?php echo htmlspecialchars($row['email']); ?>",
                telepon: "<?php echo htmlspecialchars($row['no_telepon']); ?>",
                alamat: "<?php echo htmlspecialchars($row['alamat']); ?>",
                tanggal_lahir: "<?php echo $row['tanggal_lahir']; ?>",
                jenis_kelamin: "<?php echo htmlspecialchars($row['jenis_kelamin']); ?>",
                role: "<?php echo isset($row['role']) ? htmlspecialchars($row['role']) : 'User'; ?>",
                tanggal_daftar: "<?php echo $row['tanggal_daftar']; ?>",
                status: "<?php echo htmlspecialchars($row['status']); ?>",
            }
            <?php endwhile; ?>
        };


        function calculateAge(birthDate) {
            const today = new Date();
            const birth = new Date(birthDate);
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            return age;
        }


        function calculateMembership(registerDate) {
            const today = new Date();
            const register = new Date(registerDate);
            const diffTime = Math.abs(today - register);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
           
            const years = Math.floor(diffDays / 365);
            const months = Math.floor((diffDays % 365) / 30);
            const days = (diffDays % 365) % 30;
           
            let result = "";
            if (years > 0) result += years + " tahun ";
            if (months > 0) result += months + " bulan ";
            if (days > 0) result += days + " hari";
            if (result === "") result = "Hari ini";
           
            return result.trim();
        }


        function formatDate(dateString) {
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                          'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const date = new Date(dateString);
            return date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear();
        }


        function showDetail(id) {
            const modal = document.getElementById('detailModal');
            const modalBody = document.getElementById('modalBody');
            const data = anggotaData[id];
           
            if (!data) {
                alert('Data tidak ditemukan!');
                return;
            }


            const umur = calculateAge(data.tanggal_lahir);
            const durasi = calculateMembership(data.tanggal_daftar);
            const initials = data.nama.substring(0, 2).toUpperCase();
            const genderIcon = data.jenis_kelamin === 'Laki-laki' ? '👨' : '👩';
           
            const roleClass = data.role === 'Admin' ? 'role-admin' : 'role-user';
            const roleIcon = data.role === 'Admin' ? '👑' : '👤';


            modalBody.innerHTML = `
                <div class="profile-section">
                    <div class="profile-avatar">${initials}</div>
                    <div class="profile-name">${data.nama}</div>
                    <div class="profile-id">ID: ${data.id}</div>
                    <div style="font-size: 14px; color: #667eea; margin-top: 5px; font-weight: 600;">
                        @${data.username}
                    </div>
                    <div class="detail-status">
                        <span style="background: ${data.status === 'Aktif' ? '#28a745' : '#6c757d'}; color: white; padding: 6px 20px; border-radius: 15px;">
                            ${data.status === 'Aktif' ? '✓' : '✗'} ${data.status}
                        </span>
                        <span class="role-badge ${roleClass}">
                            ${roleIcon} ${data.role}
                        </span>
                    </div>
                </div>


                <div class="detail-section">
                    <div class="detail-section-title">📋 Informasi Pribadi</div>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">Jenis Kelamin</div>
                            <div class="detail-value">${genderIcon} ${data.jenis_kelamin}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Lahir</div>
                            <div class="detail-value">🎂 ${formatDate(data.tanggal_lahir)} (${umur} tahun)</div>
                        </div>
                    </div>
                </div>


                <div class="detail-section">
                    <div class="detail-section-title">🔐 Informasi Akun</div>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">Username</div>
                            <div class="detail-value">@${data.username}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Level Akses</div>
                            <div class="detail-value">${roleIcon} ${data.role}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status Akun</div>
                            <div class="detail-value">${data.status}</div>
                        </div>
                    </div>
                </div>


                <div class="detail-section">
                    <div class="detail-section-title">📞 Informasi Kontak</div>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">📧 ${data.email}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">No. Telepon</div>
                            <div class="detail-value">📱 ${data.telepon}</div>
                        </div>
                        <div class="detail-item detail-full">
                            <div class="detail-label">Alamat Lengkap</div>
                            <div class="detail-value">📍 ${data.alamat}</div>
                        </div>
                    </div>
                </div>


                <div class="detail-section">
                    <div class="detail-section-title">📅 Informasi Keanggotaan</div>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Daftar</div>
                            <div class="detail-value">📆 ${formatDate(data.tanggal_daftar)}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Lama Menjadi Anggota</div>
                            <div class="detail-value">⏱️ ${durasi}</div>
                        </div>
                    </div>
                </div>
            `;


            modal.style.display = 'block';
        }


        function closeModal() {
            document.getElementById('detailModal').style.display = 'none';
        }


        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target == modal) {
                closeModal();
            }
        }


        function searchTable() {
            var input = document.getElementById("searchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("anggotaTable");
            var tr = table.getElementsByTagName("tr");


            for (var i = 1; i < tr.length; i++) {
                var td = tr[i].getElementsByTagName("td");
                var found = false;
               
                for (var j = 0; j < td.length; j++) {
                    if (td[j]) {
                        var textValue = td[j].textContent || td[j].innerText;
                        if (textValue.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
               
                if (found) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }


        function showForm() {
            document.getElementById('formSection').classList.add('active');
            document.getElementById('formSection').scrollIntoView({ behavior: 'smooth' });
        }


        // FUNGSI INI SUDAH TIDAK DIGUNAKAN LAGI
        // Button batal langsung menggunakan onclick="window.location.href='kelola-anggota.php'"
        function hideForm() {
            window.location.href = 'kelola-anggota.php';
        }


        // Auto show form jika ada parameter tambah atau edit
        <?php if (isset($_GET['tambah']) || $edit_data): ?>
        window.onload = function() {
            document.getElementById('formSection').scrollIntoView({ behavior: 'smooth' });
        };
        <?php endif; ?>
    </script>
</body>
</html>


<?php
mysqli_close($conn);
?>
