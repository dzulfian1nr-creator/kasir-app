<?php
include 'config.php';

echo "<h2>Memperbaiki Struktur Database</h2>";

// Perbaiki tabel penjualan
echo "<h3>Memeriksa tabel penjualan</h3>";
 $result = $conn->query("DESCRIBE penjualan");
 $kolomTanggalPenjualan = false;
 $kolomTotalHarga = false;
 $kolomPelangganID = false;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'TanggalPenjualan') {
            $kolomTanggalPenjualan = true;
        }
        if ($row['Field'] == 'TotalHarga') {
            $kolomTotalHarga = true;
        }
        if ($row['Field'] == 'PelangganID') {
            $kolomPelangganID = true;
        }
    }
}

// Jika kolom tidak ada, tambahkan
if (!$kolomTanggalPenjualan) {
    echo "<p>Menambahkan kolom TanggalPenjualan...</p>";
    $conn->query("ALTER TABLE penjualan ADD COLUMN TanggalPenjualan DATETIME NOT NULL");
}

if (!$kolomTotalHarga) {
    echo "<p>Menambahkan kolom TotalHarga...</p>";
    $conn->query("ALTER TABLE penjualan ADD COLUMN TotalHarga INT NOT NULL");
}

if (!$kolomPelangganID) {
    echo "<p>Menambahkan kolom PelangganID...</p>";
    $conn->query("ALTER TABLE penjualan ADD COLUMN PelangganID INT, ADD FOREIGN KEY (PelangganID) REFERENCES pelanggan(PelangganID)");
}

// Perbaiki tabel detailpenjualan
echo "<h3>Memeriksa tabel detailpenjualan</h3>";
 $result = $conn->query("DESCRIBE detailpenjualan");
 $kolomPenjualanID = false;
 $kolomProdukID = false;
 $kolomJumlahProduk = false;
 $kolomSubtotal = false;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'PenjualanID') {
            $kolomPenjualanID = true;
        }
        if ($row['Field'] == 'ProdukID') {
            $kolomProdukID = true;
        }
        if ($row['Field'] == 'JumlahProduk') {
            $kolomJumlahProduk = true;
        }
        if ($row['Field'] == 'Subtotal') {
            $kolomSubtotal = true;
        }
    }
}

// Jika kolom tidak ada, tambahkan
if (!$kolomPenjualanID) {
    echo "<p>Menambahkan kolom PenjualanID...</p>";
    $conn->query("ALTER TABLE detailpenjualan ADD COLUMN PenjualanID INT NOT NULL, ADD FOREIGN KEY (PenjualanID) REFERENCES penjualan(PenjualanID)");
}

if (!$kolomProdukID) {
    echo "<p>Menambahkan kolom ProdukID...</p>";
    $conn->query("ALTER TABLE detailpenjualan ADD COLUMN ProdukID INT NOT NULL, ADD FOREIGN KEY (ProdukID) REFERENCES produk(ProdukID)");
}

if (!$kolomJumlahProduk) {
    echo "<p>Menambahkan kolom JumlahProduk...</p>";
    $conn->query("ALTER TABLE detailpenjualan ADD COLUMN JumlahProduk INT NOT NULL");
}

if (!$kolomSubtotal) {
    echo "<p>Menambahkan kolom Subtotal...</p>";
    $conn->query("ALTER TABLE detailpenjualan ADD COLUMN Subtotal INT NOT NULL");
}

// Perbaiki tabel produk
echo "<h3>Memeriksa tabel produk</h3>";
 $result = $conn->query("DESCRIBE produk");
 $kolomProdukID = false;
 $kolomNamaProduk = false;
 $kolomHarga = false;
 $kolomStok = false;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'ProdukID') {
            $kolomProdukID = true;
        }
        if ($row['Field'] == 'NamaProduk') {
            $kolomNamaProduk = true;
        }
        if ($row['Field'] == 'Harga') {
            $kolomHarga = true;
        }
        if ($row['Field'] == 'Stok') {
            $kolomStok = true;
        }
    }
}

// Jika kolom tidak ada, tambahkan
if (!$kolomProdukID) {
    echo "<p>Menambahkan kolom ProdukID...</p>";
    $conn->query("ALTER TABLE produk ADD COLUMN ProdukID INT AUTO_INCREMENT PRIMARY KEY");
}

if (!$kolomNamaProduk) {
    echo "<p>Menambahkan kolom NamaProduk...</p>";
    $conn->query("ALTER TABLE produk ADD COLUMN NamaProduk VARCHAR(100) NOT NULL");
}

if (!$kolomHarga) {
    echo "<p>Menambahkan kolom Harga...</p>";
    $conn->query("ALTER TABLE produk ADD COLUMN Harga INT NOT NULL");
}

if (!$kolomStok) {
    echo "<p>Menambahkan kolom Stok...</p>";
    $conn->query("ALTER TABLE produk ADD COLUMN Stok INT NOT NULL DEFAULT 0");
}

// Perbaiki tabel pelanggan
echo "<h3>Memeriksa tabel pelanggan</h3>";
 $result = $conn->query("DESCRIBE pelanggan");
 $kolomPelangganID = false;
 $kolomNamaPelanggan = false;
 $kolomAlamat = false;
 $kolomNomorTelepon = false;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'PelangganID') {
            $kolomPelangganID = true;
        }
        if ($row['Field'] == 'NamaPelanggan') {
            $kolomNamaPelanggan = true;
        }
        if ($row['Field'] == 'Alamat') {
            $kolomAlamat = true;
        }
        if ($row['Field'] == 'NomorTelepon') {
            $kolomNomorTelepon = true;
        }
    }
}

// Jika kolom tidak ada, tambahkan
if (!$kolomPelangganID) {
    echo "<p>Menambahkan kolom PelangganID...</p>";
    $conn->query("ALTER TABLE pelanggan ADD COLUMN PelangganID INT AUTO_INCREMENT PRIMARY KEY");
}

if (!$kolomNamaPelanggan) {
    echo "<p>Menambahkan kolom NamaPelanggan...</p>";
    $conn->query("ALTER TABLE pelanggan ADD COLUMN NamaPelanggan VARCHAR(100) NOT NULL");
}

if (!$kolomAlamat) {
    echo "<p>Menambahkan kolom Alamat...</p>";
    $conn->query("ALTER TABLE pelanggan ADD COLUMN Alamat TEXT");
}

if (!$kolomNomorTelepon) {
    echo "<p>Menambahkan kolom NomorTelepon...</p>";
    $conn->query("ALTER TABLE pelanggan ADD COLUMN NomorTelepon VARCHAR(15)");
}

echo "<h2>Selesai!</h2>";
echo "<p>Struktur database telah diperbaiki. Silakan coba kembali aplikasi Anda.</p>";
echo "<div class='mt-3'>";
echo "<a href='cek_struktur.php' class='btn btn-primary me-2'>Cek Kembali Struktur</a>";
echo "<a href='index.php' class='btn btn-secondary'>Kembali ke Dashboard</a>";
echo "</div>";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbaiki Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Perbaikan Database</h4>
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