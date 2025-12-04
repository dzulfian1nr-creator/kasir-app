<?php
include 'config.php';

echo "<h2>Debug Login Admin</h2>";
echo "<hr>";

// 1. Cek koneksi
echo "<h3>1. Status Koneksi Database</h3>";
if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Koneksi gagal: " . $conn->connect_error . "</p>";
    die();
} else {
    echo "<p style='color: green;'>✅ Koneksi database berhasil</p>";
}

// 2. Cek tabel admin
echo "<h3>2. Cek Tabel Admin</h3>";
$result = $conn->query("SHOW TABLES LIKE 'admin'");
if ($result->num_rows == 0) {
    echo "<p style='color: red;'>❌ Tabel admin tidak ada</p>";
} else {
    echo "<p style='color: green;'>✅ Tabel admin ada</p>";
}

// 3. Cek struktur tabel admin
echo "<h3>3. Struktur Tabel Admin</h3>";
$result = $conn->query("DESCRIBE admin");
if ($result) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
}

// 4. Cek data admin
echo "<h3>4. Cek Data Admin di Database</h3>";
$result = $conn->query("SELECT * FROM admin");
if ($result) {
    $count = $result->num_rows;
    echo "<p>Total admin: <strong>$count</strong></p>";
    
    if ($count > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Username</th><th>Nama</th><th>Password</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . (isset($row['AdminID']) ? $row['AdminID'] : (isset($row['id']) ? $row['id'] : 'N/A')) . "</td>";
            echo "<td>" . $row['username'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . substr($row['password'], 0, 20) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ Tidak ada data admin</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Error query: " . $conn->error . "</p>";
}

// 5. Test login
echo "<h3>5. Test Login</h3>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    echo "<p>Username yang diinput: <strong>" . htmlspecialchars($username) . "</strong></p>";
    echo "<p>Password yang diinput: <strong>" . str_repeat('*', strlen($password)) . "</strong></p>";
    
    // Query admin
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo "<p>Query result: " . $result->num_rows . " baris ditemukan</p>";
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        echo "<p>✅ Admin ditemukan</p>";
        echo "<p>Username di DB: <strong>" . $admin['username'] . "</strong></p>";
        echo "<p>Password hash di DB: <strong>" . substr($admin['password'], 0, 20) . "...</strong></p>";
        
        // Verify password
        $verify = password_verify($password, $admin['password']);
        echo "<p>Password verify result: <strong>" . ($verify ? 'TRUE (✅)' : 'FALSE (❌)') . "</strong></p>";
        
        if ($verify) {
            echo "<p style='color: green;'>✅ Login berhasil!</p>";
            $_SESSION['admin'] = $username;
            echo "<p><a href='index.php'>Lanjut ke dashboard</a></p>";
        } else {
            echo "<p style='color: red;'>❌ Password salah</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Username tidak ditemukan</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 8px; margin-top: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="mb-4">Test Login Admin</h3>
        
        <form method="POST" class="card p-4">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="admin" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" value="admin123" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Test Login</button>
        </form>
    </div>
</body>
</html>
<?php
// Cek struktur tabel
echo "<h2>Struktur Database</h2>";

// Tabel pelanggan
echo "<h3>Tabel pelanggan</h3>";
 $result = $conn->query("DESCRIBE pelanggan");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// Tabel penjualan
echo "<h3>Tabel penjualan</h3>";
 $result = $conn->query("DESCRIBE penjualan");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// Tabel detailpenjualan
echo "<h3>Tabel detailpenjualan</h3>";
 $result = $conn->query("DESCRIBE detailpenjualan");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// Tabel produk
echo "<h3>Tabel produk</h3>";
 $result = $conn->query("DESCRIBE produk");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// Cek data produk
echo "<h2>Data Produk</h2>";
 $result = $conn->query("SELECT * FROM produk");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>ProdukID</th><th>NamaProduk</th><th>Harga</th><th>Stok</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['ProdukID'] . "</td>";
        echo "<td>" . $row['NamaProduk'] . "</td>";
        echo "<td>" . $row['Harga'] . "</td>";
        echo "<td>" . $row['Stok'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// Cek data pelanggan
echo "<h2>Data Pelanggan</h2>";
 $result = $conn->query("SELECT * FROM pelanggan");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>PelangganID</th><th>NamaPelanggan</th><th>Alamat</th><th>NomorTelepon</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['PelangganID'] . "</td>";
        echo "<td>" . $row['NamaPelanggan'] . "</td>";
        echo "<td>" . $row['Alamat'] . "</td>";
        echo "<td>" . $row['NomorTelepon'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}
?>