<?php
include 'config.php';

echo "<h2>Pemeriksaan Struktur Database</h2>";

// Fungsi untuk menampilkan struktur tabel
function tampilkanStrukturTabel($conn, $namaTabel) {
    echo "<h3>Tabel $namaTabel</h3>";
    $result = $conn->query("DESCRIBE $namaTabel");
    
    if ($result) {
        echo "<table class='table table-bordered'>";
        echo "<thead><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr></thead>";
        echo "<tbody>";
        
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
        
        echo "</tbody></table>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
}

// Tampilkan struktur semua tabel
tampilkanStrukturTabel($conn, "pelanggan");
tampilkanStrukturTabel($conn, "penjualan");
tampilkanStrukturTabel($conn, "detailpenjualan");
tampilkanStrukturTabel($conn, "produk");

// Periksa apakah kolom yang diperlukan ada
echo "<h2>Pemeriksaan Kolom Penting</h2>";

// Periksa tabel penjualan
echo "<h3>Tabel penjualan</h3>";
 $result = $conn->query("DESCRIBE penjualan");
 $kolomDiperlukan = ['PenjualanID', 'TanggalPenjualan', 'TotalHarga', 'PelangganID'];
 $kolomAda = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $kolomAda[] = $row['Field'];
    }
    
    foreach ($kolomDiperlukan as $kolom) {
        if (in_array($kolom, $kolomAda)) {
            echo "<p class='text-success'>✓ Kolom $kolom ADA</p>";
        } else {
            echo "<p class='text-danger'>✗ Kolom $kolom TIDAK ADA</p>";
        }
    }
}

// Periksa tabel detailpenjualan
echo "<h3>Tabel detailpenjualan</h3>";
 $result = $conn->query("DESCRIBE detailpenjualan");
 $kolomDiperlukan = ['DetailID', 'PenjualanID', 'ProdukID', 'JumlahProduk', 'Subtotal'];
 $kolomAda = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $kolomAda[] = $row['Field'];
    }
    
    foreach ($kolomDiperlukan as $kolom) {
        if (in_array($kolom, $kolomAda)) {
            echo "<p class='text-success'>✓ Kolom $kolom ADA</p>";
        } else {
            echo "<p class='text-danger'>✗ Kolom $kolom TIDAK ADA</p>";
        }
    }
}

// Periksa tabel produk
echo "<h3>Tabel produk</h3>";
 $result = $conn->query("DESCRIBE produk");
 $kolomDiperlukan = ['ProdukID', 'NamaProduk', 'Harga', 'Stok'];
 $kolomAda = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $kolomAda[] = $row['Field'];
    }
    
    foreach ($kolomDiperlukan as $kolom) {
        if (in_array($kolom, $kolomAda)) {
            echo "<p class='text-success'>✓ Kolom $kolom ADA</p>";
        } else {
            echo "<p class='text-danger'>✗ Kolom $kolom TIDAK ADA</p>";
        }
    }
}

// Periksa tabel pelanggan
echo "<h3>Tabel pelanggan</h3>";
 $result = $conn->query("DESCRIBE pelanggan");
 $kolomDiperlukan = ['PelangganID', 'NamaPelanggan', 'Alamat', 'NomorTelepon'];
 $kolomAda = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $kolomAda[] = $row['Field'];
    }
    
    foreach ($kolomDiperlukan as $kolom) {
        if (in_array($kolom, $kolomAda)) {
            echo "<p class='text-success'>✓ Kolom $kolom ADA</p>";
        } else {
            echo "<p class='text-danger'>✗ Kolom $kolom TIDAK ADA</p>";
        }
    }
}

echo "<div class='mt-4'>";
echo "<a href='perbaiki_database.php' class='btn btn-primary'>Perbaiki Database</a> ";
echo "<a href='index.php' class='btn btn-secondary'>Kembali ke Dashboard</a>";
echo "</div>";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Struktur Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Pemeriksaan Struktur Database</h4>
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