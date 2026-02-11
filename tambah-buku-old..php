<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Proses form ketika di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Handle upload gambar
    $gambar = "";
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "png" => "image/png");
        $filename = $_FILES['gambar']['name'];
        $filetype = $_FILES['gambar']['type'];
        $filesize = $_FILES['gambar']['size'];
    
        // Verify file extension
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!array_key_exists($ext, $allowed)) {
            $error = "Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.";
        }
        
        // Verify file size - 5MB maximum
        elseif ($filesize > 5 * 1024 * 1024) {
            $error = "Ukuran file terlalu besar. Maksimal 5MB.";
        }
        
        // Verify MYME type of the file
        elseif (!in_array($filetype, $allowed)) {
            $error = "Tipe file tidak valid.";
        }
        
        else {
            // Generate unique filename
            $gambar = uniqid() . "_" . $filename;
            $target_file = "uploads/" . $gambar;
            
            // Buat folder uploads jika belum ada
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                $error = "Gagal mengupload gambar.";
            }
        }
    }
    
    // Insert data jika tidak ada error
    if (!isset($error)) {
        $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, stok, deskripsi, gambar) 
                VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$kategori', '$stok', '$deskripsi', '$gambar')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Buku berhasil ditambahkan!";
            header("Location: Dashboard.user.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku Baru</title>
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
        
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }
        
        button {
            flex: 1;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-cancel {
            background: #f5f5f5;
            color: #333;
            border: 2px solid #e0e0e0;
        }
        
        .btn-cancel:hover {
            background: #e0e0e0;
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #c62828;
        }
        
        .required {
            color: #e74c3c;
        }
        
        .file-input-wrapper {
            position: relative;
        }
        
        input[type="file"] {
            cursor: pointer;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 25px;
                margin: 20px auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📚 Tambah Buku Baru</h2>
        <p class="subtitle">Lengkapi formulir di bawah untuk menambahkan buku baru ke perpustakaan</p>
        
        <?php if (isset($error)): ?>
            <div class="error">
                <strong>⚠️ Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="judul">Judul Buku <span class="required">*</span></label>
                <input type="text" id="judul" name="judul" placeholder="Masukkan judul buku" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="penulis">Penulis <span class="required">*</span></label>
                    <input type="text" id="penulis" name="penulis" placeholder="Nama penulis" required>
                </div>
                
                <div class="form-group">
                    <label for="penerbit">Penerbit <span class="required">*</span></label>
                    <input type="text" id="penerbit" name="penerbit" placeholder="Nama penerbit" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" placeholder="2024" required>
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok <span class="required">*</span></label>
                    <input type="number" id="stok" name="stok" min="0" placeholder="Jumlah stok" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="kategori">Kategori <span class="required">*</span></label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Fiksi">Fiksi</option>
                    <option value="Non-Fiksi">Non-Fiksi</option>
                    <option value="Novel">Novel</option>
                    <option value="Komik">Komik</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Biografi">Biografi</option>
                    <option value="Sejarah">Sejarah</option>
                    <option value="Teknologi">Teknologi</option>
                    <option value="Agama">Agama</option>
                    <option value="Sains">Sains</option>
                    <option value="Psikologi">Psikologi</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi Buku</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi singkat tentang buku ini..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="gambar">Cover Buku (JPG, JPEG, PNG - Maksimal 5MB)</label>
                <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/jpg,image/png">
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn-submit">💾 Simpan Buku</button>
                <button type="button" class="btn-cancel" onclick="window.location.href='Dashboard.user.php'">❌ Batal</button>
            </div>
        </form>
    </div>
</body>
</html>