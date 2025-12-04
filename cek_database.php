<?php
include 'config.php';

echo "<h2>Struktur Database</h2>";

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

echo "<h2>Data Contoh</h2>";

// Tampilkan data produk
echo "<h3>Data Produk</h3>";
 $result = $conn->query("SELECT * FROM produk LIMIT 5");
if ($result) {
    echo "<table class='table table-bordered'>";
    echo "<thead><tr>";
    
    // Ambil nama kolom
    $fields = $result->fetch_fields();
    foreach ($fields as $field) {
        echo "<th>" . $field->name . "</th>";
    }
    
    echo "</tr></thead><tbody>";
    
    // Tampilkan data
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    
    echo "</tbody></table>";
} else {
    echo "<p>Error: " . $conn->error . "</p>";
}

// Tampilkan data pelanggan
echo "<h3>Data Pelanggan</h3>";
 $result = $conn->query("SELECT * FROM pelanggan LIMIT 5");
if ($result) {
    echo "<table class='table table-bordered'>";
    echo "<thead><tr>";
    
    // Ambil nama kolom
    $fields = $result->fetch_fields();
    foreach ($fields as $field) {
        echo "<th>" . $field->name . "</th>";
    }
    
    echo "</tr></thead><tbody>";
    
    // Tampilkan data
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    
    echo "</tbody></table>";
} else {
    echo "<p>Error: " . $conn->error . "</p>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Informasi Database</h4>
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