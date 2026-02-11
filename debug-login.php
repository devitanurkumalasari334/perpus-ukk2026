<?php
// File untuk debug login admin
// File ini akan menampilkan informasi detail tentang user admin dan proses login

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

echo "<h2>🔍 Debug Login Admin</h2>";
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    .box { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .success { color: green; }
    .error { color: red; }
    .info { color: blue; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #6B46C1; color: white; }
    code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
    .test-result { margin: 10px 0; padding: 10px; border-left: 4px solid #6B46C1; background: #f9f9f9; }
</style>";

// 1. Cek semua user dengan username 'admin'
echo "<div class='box'>";
echo "<h3>1️⃣ Data User dengan Username 'admin'</h3>";

$sql = "SELECT * FROM users WHERE username = 'admin'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<p class='success'>✅ User admin ditemukan! Total: " . $result->num_rows . " user</p>";
    echo "<table>";
    echo "<tr><th>ID</th><th>Nama</th><th>Username</th><th>Password Hash</th><th>Role</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td><code style='font-size: 10px;'>" . htmlspecialchars(substr($row['password'], 0, 50)) . "...</code></td>";
        echo "<td><strong>" . htmlspecialchars($row['role']) . "</strong></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>❌ User dengan username 'admin' TIDAK DITEMUKAN!</p>";
    echo "<p>Solusi: Tambahkan user admin dulu di database</p>";
}
echo "</div>";

// 2. Test password verify dengan beberapa password umum
echo "<div class='box'>";
echo "<h3>2️⃣ Test Password Verification</h3>";

$sql = "SELECT * FROM users WHERE username = 'admin' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $stored_hash = $user['password'];
    
    echo "<p><strong>Hash tersimpan di database:</strong></p>";
    echo "<code style='font-size: 11px; display: block; padding: 10px; background: #f0f0f0; overflow-wrap: break-word;'>" . htmlspecialchars($stored_hash) . "</code>";
    echo "<br>";
    
    // Test beberapa password umum
    $test_passwords = ['admin', 'admin123', '123456', 'password', 'Admin123'];
    
    echo "<p><strong>Test dengan password umum:</strong></p>";
    
    foreach ($test_passwords as $test_pass) {
        $is_valid = password_verify($test_pass, $stored_hash);
        
        if ($is_valid) {
            echo "<div class='test-result' style='border-color: green; background: #e8f5e9;'>";
            echo "✅ <strong style='color: green;'>PASSWORD COCOK!</strong> → Password: <code>$test_pass</code>";
            echo "</div>";
        } else {
            echo "<div class='test-result' style='border-color: #ddd;'>";
            echo "❌ Password: <code>$test_pass</code> → Tidak cocok";
            echo "</div>";
        }
    }
    
    // Cek apakah hash valid
    echo "<br><p><strong>Validasi Hash:</strong></p>";
    $hash_info = password_get_info($stored_hash);
    
    if ($hash_info['algo'] === PASSWORD_BCRYPT || $hash_info['algo'] === PASSWORD_ARGON2I || $hash_info['algo'] === PASSWORD_ARGON2ID) {
        echo "<p class='success'>✅ Format hash VALID (bcrypt/argon2)</p>";
    } elseif ($hash_info['algo'] === 0) {
        echo "<p class='error'>❌ Format hash TIDAK VALID! Ini bukan hash bcrypt yang benar.</p>";
        echo "<p><strong>Solusi:</strong> Password perlu di-hash ulang dengan <code>password_hash()</code></p>";
    }
    
} else {
    echo "<p class='error'>User admin tidak ditemukan</p>";
}
echo "</div>";

// 3. Simulasi login dengan form
echo "<div class='box'>";
echo "<h3>3️⃣ Test Login Manual</h3>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_login'])) {
    $input_username = $_POST['test_username'];
    $input_password = $_POST['test_password'];
    
    echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Testing login dengan:</strong><br>";
    echo "Username: <code>" . htmlspecialchars($input_username) . "</code><br>";
    echo "Password: <code>" . htmlspecialchars($input_password) . "</code><br><br>";
    
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $input_username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "✅ User ditemukan!<br>";
        $user = $result->fetch_assoc();
        
        if (password_verify($input_password, $user['password'])) {
            echo "<strong style='color: green; font-size: 16px;'>🎉 LOGIN BERHASIL!</strong><br>";
            echo "Role: <strong>" . $user['role'] . "</strong><br>";
            echo "Redirect ke: <strong>" . ($user['role'] == 'admin' ? 'Dashboard.admin.php' : 'dashboard.user.php') . "</strong>";
        } else {
            echo "<strong style='color: red;'>❌ PASSWORD SALAH!</strong><br>";
            echo "Password yang Anda masukkan tidak cocok dengan hash di database.";
        }
    } else {
        echo "<strong style='color: red;'>❌ USERNAME TIDAK DITEMUKAN!</strong>";
    }
    echo "</div>";
}

?>
<form method="POST" style="background: #f0f0f0; padding: 15px; border-radius: 5px;">
    <p><strong>Coba login di sini:</strong></p>
    <label>Username: <input type="text" name="test_username" value="admin" style="padding: 8px; margin: 5px; width: 200px;"></label><br>
    <label>Password: <input type="text" name="test_password" placeholder="Coba: admin123" style="padding: 8px; margin: 5px; width: 200px;"></label><br>
    <button type="submit" name="test_login" style="padding: 10px 20px; background: #6B46C1; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">Test Login</button>
</form>
</div>

<?php
// 4. Solusi cepat - Generate password baru
echo "<div class='box'>";
echo "<h3>4️⃣ Generate Password Baru (Solusi Cepat)</h3>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_new'])) {
    $new_password = $_POST['new_password'];
    
    if (!empty($new_password)) {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE users SET password = ? WHERE username = 'admin'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $new_hash);
        
        if ($stmt->execute()) {
            echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; border: 2px solid #28a745;'>";
            echo "<strong style='color: #155724; font-size: 16px;'>✅ PASSWORD BERHASIL DIUPDATE!</strong><br><br>";
            echo "Username: <code>admin</code><br>";
            echo "Password: <code>" . htmlspecialchars($new_password) . "</code><br><br>";
            echo "<strong>Sekarang coba login dengan kredensial di atas!</strong>";
            echo "</div>";
        } else {
            echo "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
}
?>

<form method="POST" style="background: #e7f3ff; padding: 15px; border-radius: 5px; border: 2px solid #2196F3;">
    <p><strong>Set password baru untuk admin:</strong></p>
    <label>Password Baru: 
        <input type="text" name="new_password" value="admin123" style="padding: 8px; margin: 5px; width: 200px;">
    </label><br>
    <button type="submit" name="generate_new" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
        🔄 Update Password Admin
    </button>
    <p style="font-size: 12px; color: #666; margin-top: 10px;">Klik tombol ini untuk langsung update password admin</p>
</form>
</div>

<?php
$conn->close();
?>

<div class='box' style='background: #fff3cd; border: 2px solid #ffc107;'>
    <h3>📋 Kesimpulan & Langkah Selanjutnya</h3>
    <ol>
        <li>Cek apakah user admin ditemukan di database ✓</li>
        <li>Test password dengan berbagai kemungkinan ✓</li>
        <li>Jika tidak ada yang cocok, gunakan form "Generate Password Baru" di atas</li>
        <li>Setelah password diupdate, coba login di halaman login.php</li>
        <li><strong>HAPUS FILE INI (debug-login.php) setelah selesai!</strong></li>
    </ol>
</div>