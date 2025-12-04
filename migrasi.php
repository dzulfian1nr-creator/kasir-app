<?php
include 'config.php';

echo "<h2>Migrasi Database - Tambah Kolom HargaBeli</h2>";
echo "<hr>";

// Cek apakah kolom HargaBeli sudah ada
$result = $conn->query("SHOW COLUMNS FROM produk LIKE 'HargaBeli'");
if ($result->num_rows == 0) {
    echo "<p>Menambahkan kolom HargaBeli...</p>";
    $sql = "ALTER TABLE produk ADD COLUMN HargaBeli INT DEFAULT 0";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Kolom HargaBeli berhasil ditambahkan</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Kolom HargaBeli sudah ada</p>";
}

echo "<hr>";
echo "<h3>Struktur Tabel Produk Sekarang:</h3>";
$result = $conn->query("DESCRIBE produk");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while($row = $result->fetch_assoc()) {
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

echo "<hr>";
echo "<p><a href='stok.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Lanjut ke Manajemen Stok</a></p>";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migrasi Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 8px; margin-top: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Output PHP di atas -->
    </div>
</body>
</html>
