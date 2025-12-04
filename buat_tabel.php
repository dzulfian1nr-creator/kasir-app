<?php
include 'config.php';

echo "<h2>Membuat Tabel Database</h2>";

// Cek dan buat tabel admin
echo "<h3>Membuat tabel admin</h3>";
 $result = $conn->query("SHOW TABLES LIKE 'admin'");
if ($result->num_rows == 0) {
    $sql = "CREATE TABLE admin (
        AdminID INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        nama VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Tabel admin berhasil dibuat</p>";
        // Tambah admin default
        $defaultPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $conn->query("INSERT INTO admin (username, password, nama) VALUES ('admin', '$defaultPassword', 'Administrator')");
        echo "<p>Admin default berhasil ditambahkan (username: admin, password: admin123)</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Tabel admin sudah ada</p>";
}

// Cek dan buat tabel pelanggan
echo "<h3>Membuat tabel pelanggan</h3>";
 $result = $conn->query("SHOW TABLES LIKE 'pelanggan'");
if ($result->num_rows == 0) {
    $sql = "CREATE TABLE pelanggan (
        PelangganID INT AUTO_INCREMENT PRIMARY KEY,
        NamaPelanggan VARCHAR(100) NOT NULL,
        Alamat TEXT,
        NomorTelepon VARCHAR(15)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Tabel pelanggan berhasil dibuat</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Tabel pelanggan sudah ada</p>";
}

// Cek dan buat tabel penjualan
echo "<h3>Membuat tabel penjualan</h3>";
 $result = $conn->query("SHOW TABLES LIKE 'penjualan'");
if ($result->num_rows == 0) {
    $sql = "CREATE TABLE penjualan (
        PenjualanID INT AUTO_INCREMENT PRIMARY KEY,
        TanggalPenjualan DATETIME NOT NULL,
        TotalHarga INT NOT NULL,
        PelangganID INT,
        FOREIGN KEY (PelangganID) REFERENCES pelanggan(PelangganID)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Tabel penjualan berhasil dibuat</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Tabel penjualan sudah ada</p>";
}

// Cek dan buat tabel detailpenjualan
echo "<h3>Membuat tabel detailpenjualan</h3>";
 $result = $conn->query("SHOW TABLES LIKE 'detailpenjualan'");
if ($result->num_rows == 0) {
    $sql = "CREATE TABLE detailpenjualan (
        DetailID INT AUTO_INCREMENT PRIMARY KEY,
        PenjualanID INT NOT NULL,
        ProdukID INT NOT NULL,
        JumlahProduk INT NOT NULL,
        Subtotal INT NOT NULL,
        FOREIGN KEY (PenjualanID) REFERENCES penjualan(PenjualanID),
        FOREIGN KEY (ProdukID) REFERENCES produk(ProdukID)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Tabel detailpenjualan berhasil dibuat</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Tabel detailpenjualan sudah ada</p>";
}

// Cek dan buat tabel produk
echo "<h3>Membuat tabel produk</h3>";
 $result = $conn->query("SHOW TABLES LIKE 'produk'");
if ($result->num_rows == 0) {
    $sql = "CREATE TABLE produk (
        ProdukID INT AUTO_INCREMENT PRIMARY KEY,
        NamaProduk VARCHAR(100) NOT NULL,
        Harga INT NOT NULL,
        Stok INT NOT NULL DEFAULT 0
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Tabel produk berhasil dibuat</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Tabel produk sudah ada</p>";
}

// Tambahkan data contoh jika tabel kosong
echo "<h3>Menambahkan data contoh</h3>";

// Cek data produk
 $result = $conn->query("SELECT COUNT(*) as total FROM produk");
 $row = $result->fetch_assoc();
if ($row['total'] == 0) {
    $sql = "INSERT INTO produk (NamaProduk, Harga, Stok) VALUES
        ('AQUA', 5000, 100),
        ('Teh Botol', 7000, 50),
        ('Coca-Cola', 8000, 75),
        ('Pocari Sweat', 9000, 60),
        ('Fanta', 7500, 40),
        ('Sprite', 7500, 45)";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Data contoh produk berhasil ditambahkan</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Data produk sudah ada</p>";
}

// Cek data pelanggan
 $result = $conn->query("SELECT COUNT(*) as total FROM pelanggan");
 $row = $result->fetch_assoc();
if ($row['total'] == 0) {
    $sql = "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES
        ('Budi Santoso', 'Jl. Merdeka No. 10', '081234567890'),
        ('Siti Nurhaliza', 'Jl. Sudirman No. 15', '082345678901'),
        ('Ahmad Dahlan', 'Jl. Gatot Subroto No. 20', '083456789012')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>Data contoh pelanggan berhasil ditambahkan</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Data pelanggan sudah ada</p>";
}

echo "<h2>Selesai!</h2>";
echo "<p>Database telah disiapkan. Silakan coba kembali aplikasi Anda.</p>";
echo "<p><a href='index.php'>Kembali ke Dashboard</a></p>";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Tabel Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Pembuatan Tabel Database</h4>
            </div>
            <div class="card-body">
                <?php
                // Kode PHP di atas akan dijalankan di sini
                ?>
            </div>
        </div>
    </div>
</body>
</html>