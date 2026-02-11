<?php
echo "<h2>🔑 GENERATE PASSWORD HASH</h2>";
echo "<hr>";

// Generate hash untuk berbagai password
$passwords = [
    'admin123' => password_hash('admin123', PASSWORD_DEFAULT),
    'password' => password_hash('password', PASSWORD_DEFAULT),
    'admin' => password_hash('admin', PASSWORD_DEFAULT),
];

echo "<div style='background:#e7f3ff; padding:20px; margin:15px 0; border-radius:8px;'>";
echo "<h3>📋 Hash Password yang Baru Saja Di-Generate:</h3>";
echo "<p><em>Copy salah satu hash di bawah dan gunakan untuk UPDATE password di database</em></p>";

foreach ($passwords as $password => $hash) {
    echo "<div style='background:white; padding:15px; margin:10px 0; border-radius:5px; border:2px solid #007bff;'>";
    echo "<strong>Password:</strong> <span style='background:#28a745; color:white; padding:5px 12px; border-radius:3px; font-size:16px;'>{$password}</span><br><br>";
    echo "<strong>Hash:</strong><br>";
    echo "<textarea readonly style='width:100%; padding:10px; font-family:monospace; font-size:12px; border:1px solid #ccc; border-radius:3px; margin-top:5px;' rows='2'>{$hash}</textarea>";
    echo "<br><br>";
    echo "<strong>SQL Query untuk Update:</strong><br>";
    echo "<textarea readonly style='width:100%; padding:10px; font-family:monospace; font-size:11px; border:1px solid #ccc; border-radius:3px; margin-top:5px; background:#f8f9fa;' rows='2'>UPDATE users SET password = '{$hash}' WHERE username = 'admin';</textarea>";
    echo "</div>";
}

echo "</div>";

// Test verify
echo "<div style='background:#fff3cd; padding:20px; margin:15px 0; border-radius:8px;'>";
echo "<h3>🧪 Test Verify Password:</h3>";
echo "<form method='POST' style='background:white; padding:15px; border-radius:5px;'>";
echo "<label><strong>Password Hash dari Database:</strong></label><br>";
echo "<input type='text' name='hash' style='width:100%; padding:10px; margin:5px 0 15px 0; border:1px solid #ccc; border-radius:3px;' required><br>";
echo "<label><strong>Password untuk Test:</strong></label><br>";
echo "<input type='text' name='password' style='width:100%; padding:10px; margin:5px 0 15px 0; border:1px solid #ccc; border-radius:3px;' required><br>";
echo "<button type='submit' name='test' style='background:#007bff; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>Test Verify</button>";
echo "</form>";

if (isset($_POST['test'])) {
    $hash = $_POST['hash'];
    $password = $_POST['password'];
    
    $is_valid = password_verify($password, $hash);
    
    if ($is_valid) {
        echo "<div style='background:#d4edda; padding:15px; margin-top:15px; border-radius:5px; border:2px solid #28a745; color:#155724;'>";
        echo "<h4 style='margin-top:0;'>✅ PASSWORD COCOK!</h4>";
        echo "<p>Password '<strong>{$password}</strong>' cocok dengan hash tersebut!</p>";
        echo "</div>";
    } else {
        echo "<div style='background:#f8d7da; padding:15px; margin-top:15px; border-radius:5px; border:2px solid #dc3545; color:#721c24;'>";
        echo "<h4 style='margin-top:0;'>❌ PASSWORD TIDAK COCOK!</h4>";
        echo "<p>Password '<strong>{$password}</strong>' tidak cocok dengan hash tersebut!</p>";
        echo "</div>";
    }
}

echo "</div>";

// Direct update button
echo "<div style='background:#f8d7da; padding:20px; margin:15px 0; border-radius:8px; border:2px solid #dc3545;'>";
echo "<h3 style='color:#721c24;'>⚡ UPDATE PASSWORD LANGSUNG (TANPA phpMyAdmin)</h3>";
echo "<p>Klik tombol di bawah untuk langsung update password user 'admin' tanpa perlu masuk phpMyAdmin:</p>";

if (isset($_POST['update_direct'])) {
    $selected_password = $_POST['selected_password'];
    $new_hash = password_hash($selected_password, PASSWORD_DEFAULT);
    
    // Database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "peminjaman_buku";
    
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        echo "<div style='background:#f8d7da; padding:15px; border-radius:5px; color:#721c24;'>";
        echo "❌ Koneksi database gagal: " . $conn->connect_error;
        echo "</div>";
    } else {
        $sql = "UPDATE users SET password = '$new_hash' WHERE username = 'admin'";
        
        if ($conn->query($sql)) {
            echo "<div style='background:#d4edda; padding:20px; border-radius:5px; border:2px solid #28a745; color:#155724;'>";
            echo "<h4 style='margin-top:0;'>✅ PASSWORD BERHASIL DI-UPDATE!</h4>";
            echo "<p><strong>Username:</strong> admin</p>";
            echo "<p><strong>Password Baru:</strong> <span style='background:#28a745; color:white; padding:5px 15px; border-radius:3px; font-size:18px;'>{$selected_password}</span></p>";
            echo "<p style='margin-top:20px;'><a href='login.php' style='background:#007bff; color:white; padding:12px 24px; text-decoration:none; border-radius:5px; display:inline-block; font-weight:bold;'>➡️ LOGIN SEKARANG</a></p>";
            echo "</div>";
        } else {
            echo "<div style='background:#f8d7da; padding:15px; border-radius:5px; color:#721c24;'>";
            echo "❌ Error: " . $conn->error;
            echo "</div>";
        }
        $conn->close();
    }
} else {
    echo "<form method='POST' style='background:white; padding:15px; border-radius:5px;'>";
    echo "<label><strong>Pilih Password yang Mau Digunakan:</strong></label><br>";
    echo "<select name='selected_password' style='width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:3px; font-size:14px;'>";
    echo "<option value='admin123'>admin123 (Recommended)</option>";
    echo "<option value='password'>password</option>";
    echo "<option value='admin'>admin</option>";
    echo "</select><br>";
    echo "<button type='submit' name='update_direct' style='background:#dc3545; color:white; padding:12px 24px; border:none; border-radius:5px; cursor:pointer; font-weight:bold; font-size:14px; margin-top:10px; width:100%;'>🔄 UPDATE PASSWORD SEKARANG</button>";
    echo "</form>";
}

echo "</div>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        padding: 30px;
        background: #f5f7fa;
        max-width: 900px;
        margin: 0 auto;
    }
    h2, h3 {
        color: #333;
    }
</style>