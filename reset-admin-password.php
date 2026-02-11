<?php
// File untuk reset password admin
// PENTING: Hapus file ini setelah selesai digunakan untuk keamanan!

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

$message = "";
$message_type = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $message = "Password dan konfirmasi password tidak sama!";
        $message_type = "error";
    } elseif (strlen($new_password) < 6) {
        $message = "Password minimal 6 karakter!";
        $message_type = "error";
    } else {
        // Generate hash
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password
        $sql = "UPDATE users SET password = ? WHERE username = 'admin'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $hashed_password);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "Password admin berhasil direset! Password baru: <strong>" . htmlspecialchars($new_password) . "</strong><br>Silakan login dengan password baru ini.";
                $message_type = "success";
            } else {
                $message = "User 'admin' tidak ditemukan di database!";
                $message_type = "error";
            }
        } else {
            $message = "Error: " . $conn->error;
            $message_type = "error";
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #6B46C1;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #718096;
            font-size: 14px;
        }

        .warning-box {
            background: #FEF3C7;
            border: 2px solid #F59E0B;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 25px;
            color: #92400E;
            font-size: 13px;
        }

        .warning-box strong {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2D3748;
            font-weight: 600;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #E2E8F0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            background: #F7FAFC;
        }

        .form-input:focus {
            outline: none;
            border-color: #6B46C1;
            background: white;
            box-shadow: 0 0 0 3px rgba(107, 70, 193, 0.1);
        }

        .btn-reset {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6B46C1 0%, #8B5CF6 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107, 70, 193, 0.4);
        }

        .btn-reset:active {
            transform: translateY(0);
        }

        .alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            animation: slideDown 0.3s ease-out;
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

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 2px solid #FCA5A5;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border: 2px solid #6EE7B7;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #6B46C1;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
        }

        .back-link a:hover {
            color: #8B5CF6;
            text-decoration: underline;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Reset Password Admin</h1>
            <p>Atur ulang password untuk user admin</p>
        </div>

        <div class="warning-box">
            <strong>⚠️ PERHATIAN KEAMANAN!</strong>
            Setelah password berhasil direset, <strong>HAPUS FILE INI</strong> dari server untuk mencegah akses tidak sah!
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?= $message_type ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="new_password">Password Baru</label>
                <input 
                    type="password" 
                    id="new_password" 
                    name="new_password" 
                    class="form-input" 
                    placeholder="Masukkan password baru"
                    required
                    minlength="6"
                >
                <div class="password-strength">Minimal 6 karakter</div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    class="form-input" 
                    placeholder="Ketik ulang password"
                    required
                    minlength="6"
                >
            </div>

            <button type="submit" class="btn-reset">Reset Password Admin</button>
        </form>

        <div class="back-link">
            <a href="login.php">← Kembali ke halaman login</a>
        </div>
    </div>

    <script>
        // Show/hide password toggle
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        passwordInputs.forEach(input => {
            input.addEventListener('dblclick', function() {
                this.type = this.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
</body>
</html>