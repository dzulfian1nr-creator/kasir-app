<?php
include 'config.php';

echo "<h2>Reset Password Admin</h2>";
echo "<hr>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $new_password = $_POST['new_password'];
    
    // Hash password baru
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    
    // Update password
    $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashed_password, $username);
    
    if ($stmt->execute()) {
        echo "<div style='padding: 15px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; color: #155724;'>";
        echo "✅ Password berhasil direset!<br>";
        echo "<strong>Username:</strong> " . htmlspecialchars($username) . "<br>";
        echo "<strong>Password Baru:</strong> " . htmlspecialchars($new_password) . "<br>";
        echo "</div>";
    } else {
        echo "<div style='padding: 15px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; color: #721c24;'>";
        echo "❌ Gagal reset password: " . $stmt->error;
        echo "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 500px;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="mb-4">Reset Password Admin</h3>
        
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username Admin</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Contoh: admin" required>
                <small class="form-text text-muted">Masukkan username yang ingin direset passwordnya</small>
            </div>
            
            <div class="mb-3">
                <label for="new_password" class="form-label">Password Baru</label>
                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Contoh: admin123" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        </form>
        
        <hr>
        <p class="text-muted small">Jika tidak ada admin, akses <a href="setup.php">setup.php</a> untuk membuat admin default terlebih dahulu.</p>
    </div>
</body>
</html>
