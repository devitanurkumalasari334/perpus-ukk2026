<?php
// File untuk test redirect dan session

session_start();

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Redirect & Session</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: blue; }
        h2 { color: #6B46C1; }
    </style>
</head>
<body>
    <h2>🔍 Test Redirect & Session</h2>";

// 1. Cek file dashboard
echo "<div class='box'>";
echo "<h3>1️⃣ Cek File Dashboard</h3>";

$admin_dashboard = "Dashboard.admin.php";
$user_dashboard = "dashboard.user.php";

if (file_exists($admin_dashboard)) {
    echo "<p class='success'>✅ File $admin_dashboard ADA</p>";
} else {
    echo "<p class='error'>❌ File $admin_dashboard TIDAK ADA!</p>";
    echo "<p>File ini diperlukan untuk redirect admin</p>";
}

if (file_exists($user_dashboard)) {
    echo "<p class='success'>✅ File $user_dashboard ADA</p>";
} else {
    echo "<p class='error'>❌ File $user_dashboard TIDAK ADA!</p>";
}

echo "</div>";

// 2. Cek session
echo "<div class='box'>";
echo "<h3>2️⃣ Status Session</h3>";

if (isset($_SESSION['user_id'])) {
    echo "<p class='success'>✅ Session AKTIF</p>";
    echo "<pre>";
    echo "User ID: " . $_SESSION['user_id'] . "\n";
    echo "Nama: " . $_SESSION['nama'] . "\n";
    echo "Username: " . $_SESSION['username'] . "\n";
    echo "Role: " . $_SESSION['role'] . "\n";
    echo "</pre>";
    
    if ($_SESSION['role'] == 'admin') {
        echo "<p class='info'>Seharusnya redirect ke: <strong>Dashboard.admin.php</strong></p>";
    } else {
        echo "<p class='info'>Seharusnya redirect ke: <strong>dashboard.user.php</strong></p>";
    }
} else {
    echo "<p class='error'>❌ Tidak ada session (belum login)</p>";
}

echo "</div>";

// 3. Test redirect manual
echo "<div class='box'>";
echo "<h3>3️⃣ Test Redirect Manual</h3>";
echo "<p>Klik tombol di bawah untuk test redirect:</p>";
echo "<a href='Dashboard.admin.php' style='display: inline-block; padding: 10px 20px; background: #6B46C1; color: white; text-decoration: none; border-radius: 5px; margin: 5px;'>Ke Dashboard Admin</a>";
echo "<a href='dashboard.user.php' style='display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin: 5px;'>Ke Dashboard User</a>";
echo "</div>";

// 4. Test login langsung
echo "<div class='box'>";
echo "<h3>4️⃣ Test Login + Redirect Langsung</h3>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_redirect'])) {
    // Database config
    $conn = new mysqli("localhost", "root", "", "peminjaman_buku");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            echo "<p class='success'>✅ Login berhasil! Session sudah diset.</p>";
            echo "<p>Role: <strong>" . $user['role'] . "</strong></p>";
            
            // Test redirect
            if ($user['role'] == 'admin') {
                $target = "Dashboard.admin.php";
            } else {
                $target = "dashboard.user.php";
            }
            
            echo "<p>Mencoba redirect ke: <strong>$target</strong></p>";
            
            if (file_exists($target)) {
                echo "<p class='info'>⏳ Redirect dalam 3 detik...</p>";
                echo "<script>
                    setTimeout(function() {
                        window.location.href = '$target';
                    }, 3000);
                </script>";
            } else {
                echo "<p class='error'>❌ File $target tidak ditemukan! Redirect gagal.</p>";
            }
        } else {
            echo "<p class='error'>❌ Password salah</p>";
        }
    } else {
        echo "<p class='error'>❌ Username tidak ditemukan</p>";
    }
    
    $conn->close();
}
?>

<form method="POST" style="background: #f0f0f0; padding: 15px; border-radius: 5px;">
    <p><strong>Test login + redirect:</strong></p>
    <label>Username: <input type="text" name="username" value="admin" style="padding: 8px; margin: 5px;"></label><br>
    <label>Password: <input type="text" name="password" value="Admin123" style="padding: 8px; margin: 5px;"></label><br>
    <button type="submit" name="test_redirect" style="padding: 10px 20px; background: #6B46C1; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
        🚀 Test Login & Redirect
    </button>
</form>
</div>

<?php
// 5. Cek headers
echo "<div class='box'>";
echo "<h3>5️⃣ Informasi Header</h3>";
echo "<p>Headers already sent? " . (headers_sent() ? "<span class='error'>YES (ini masalah!)</span>" : "<span class='success'>NO (OK)</span>") . "</p>";

if (headers_sent($file, $line)) {
    echo "<p class='error'>Output dimulai di: $file pada baris $line</p>";
    echo "<p>Ini bisa menyebabkan redirect gagal!</p>";
}
echo "</div>";

echo "</body></html>";
?>