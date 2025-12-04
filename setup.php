<?php
include 'config.php';

echo "<h2>Setup Aplikasi Kasir</h2>";
echo "<hr>";

// 1. Cek koneksi database
echo "<h3>1. Cek Koneksi Database</h3>";
if ($conn->connect_error) {
    die("<p style='color: red;'>❌ Koneksi gagal: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color: green;'>✅ Koneksi database berhasil</p>";
}

// 2. Cek dan buat tabel admin
echo "<h3>2. Setup Tabel Admin</h3>";
$result = $conn->query("SHOW TABLES LIKE 'admin'");
if ($result->num_rows == 0) {
    echo "<p>Membuat tabel admin...</p>";
    $sql = "CREATE TABLE admin (
        AdminID INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        nama VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Tabel admin berhasil dibuat</p>";
        
        // Tambah admin default
        echo "<p>Menambahkan admin default...</p>";
        $defaultPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO admin (username, password, nama) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $nama);
        
        $username = 'admin';
        $password = $defaultPassword;
        $nama = 'Administrator';
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Admin default berhasil ditambahkan</p>";
            echo "<p><strong>Username:</strong> admin</p>";
            echo "<p><strong>Password:</strong> admin123</p>";
        } else {
            echo "<p style='color: red;'>❌ Gagal menambah admin: " . $stmt->error . "</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Tabel admin sudah ada</p>";
    
    // Cek apakah ada admin
    $result = $conn->query("SELECT COUNT(*) as total FROM admin");
    $row = $result->fetch_assoc();
    if ($row['total'] == 0) {
        echo "<p>Menambahkan admin default...</p>";
        $defaultPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO admin (username, password, nama) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $nama);
        
        $username = 'admin';
        $password = $defaultPassword;
        $nama = 'Administrator';
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Admin default berhasil ditambahkan</p>";
            echo "<p><strong>Username:</strong> admin</p>";
            echo "<p><strong>Password:</strong> admin123</p>";
        } else {
            echo "<p style='color: red;'>❌ Gagal menambah admin: " . $stmt->error . "</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Admin sudah ada (" . $row['total'] . " admin)</p>";
    }
}

echo "<hr>";
echo "<h3>Setup Selesai!</h3>";
echo "<p><a href='login.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; display: inline-block;'>Klik di sini untuk login</a></p>";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Aplikasi Kasir</title>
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
            max-width: 600px;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Output PHP di atas -->
    </div>
</body>
</html>
