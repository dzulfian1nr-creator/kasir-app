<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah kolom HargaBeli ada
$checkColumn = $conn->query("SHOW COLUMNS FROM produk LIKE 'HargaBeli'");
$hasHargaBeli = $checkColumn->num_rows > 0;

// Ambil data produk
 $produk = $conn->query("SELECT * FROM produk ORDER BY NamaProduk ASC");

// Proses tambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama_produk'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];
    
    if ($hasHargaBeli) {
        $harga_beli = $_POST['harga_beli'];
        $stmt = $conn->prepare("INSERT INTO produk (NamaProduk, Harga, HargaBeli, Stok) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siii", $nama, $harga_jual, $harga_beli, $stok);
    } else {
        $stmt = $conn->prepare("INSERT INTO produk (NamaProduk, Harga, Stok) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $nama, $harga_jual, $stok);
    }
    $stmt->execute();
    
    header("Location: stok.php");
    exit();
}

// Proses update stok dan harga
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_stok'])) {
    $id = $_POST['id_produk'];
    $stok = $_POST['stok_baru'];
    $harga_jual = isset($_POST['harga_jual']) ? $_POST['harga_jual'] : null;
    $harga_beli = isset($_POST['harga_beli']) ? $_POST['harga_beli'] : null;
    
    if ($hasHargaBeli && $harga_jual && $harga_beli) {
        $stmt = $conn->prepare("UPDATE produk SET Stok = ?, Harga = ?, HargaBeli = ? WHERE ProdukID = ?");
        $stmt->bind_param("iiii", $stok, $harga_jual, $harga_beli, $id);
    } else {
        $stmt = $conn->prepare("UPDATE produk SET Stok = ?, Harga = ? WHERE ProdukID = ?");
        $stmt->bind_param("iii", $stok, $harga_jual, $id);
    }
    $stmt->execute();
    
    header("Location: stok.php");
    exit();
}

// Proses hapus produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Cek apakah produk dipakai di detailpenjualan
    $cek = $conn->prepare("SELECT COUNT(*) FROM detailpenjualan WHERE ProdukID = ?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $cek->bind_result($count);
    $cek->fetch();
    $cek->close();

    if ($count > 0) {
        echo "<script>alert('Produk tidak bisa dihapus karena sudah ada transaksi!'); window.location='stok.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM produk WHERE ProdukID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header("Location: stok.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok - Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-cash-stack me-2"></i>Aplikasi Kasir
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kasir.php">
                            <i class="bi bi-cart me-1"></i>Kasir
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="stok.php">
                            <i class="bi bi-box-seam me-1"></i>Manajemen Stok
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php">
                            <i class="bi bi-people me-1"></i>Manajemen Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="riwayat.php">
                            <i class="bi bi-clock-history me-1"></i>Riwayat Transaksi
                        </a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3">
                        <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['admin']; ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="mb-4">Manajemen Stok Produk</h3>
        
        <?php if (!$hasHargaBeli): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>ℹ️ Info:</strong> Kolom "Harga Beli" belum ditambahkan ke database. 
            <a href="migrasi.php" class="alert-link">Klik di sini untuk menambahkannya</a> agar bisa tracking keuntungan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Tambah Produk Baru</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga_beli" class="form-label">Harga Beli (Rp)</label>
                                <input type="number" class="form-control" id="harga_beli" name="harga_beli" value="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga_jual" class="form-label">Harga Jual (Rp)</label>
                                <input type="number" class="form-control" id="harga_jual" name="harga_jual" required>
                            </div>
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok Awal</label>
                                <input type="number" class="form-control" id="stok" name="stok" required>
                            </div>
                            <button type="submit" name="tambah_produk" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Daftar Produk</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                        <th>Margin</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $produk->fetch_assoc()): ?>
                                    <?php 
                                        $harga_beli = $hasHargaBeli && isset($row['HargaBeli']) ? $row['HargaBeli'] : 0;
                                        $harga_jual = $row['Harga'];
                                        $margin = $harga_jual - $harga_beli;
                                        $margin_persen = $harga_beli > 0 ? round(($margin / $harga_beli) * 100, 1) : 0;
                                    ?>
                                    <tr>
                                        <td><?php echo $row['ProdukID']; ?></td>
                                        <td><?php echo $row['NamaProduk']; ?></td>
                                        <td>Rp <?php echo number_format($harga_beli, 0, ',', '.'); ?></td>
                                        <td>Rp <?php echo number_format($harga_jual, 0, ',', '.'); ?></td>
                                        <td><span class="badge bg-success">Rp <?php echo number_format($margin, 0, ',', '.'); ?> (<?php echo $margin_persen; ?>%)</span></td>
                                        <td><?php echo $row['Stok']; ?></td>
                                        <td>
                                            <form method="post" class="d-flex gap-2">
                                                <input type="hidden" name="id_produk" value="<?php echo $row['ProdukID']; ?>">
                                                <input type="number" name="stok_baru" class="form-control form-control-sm" 
                                                       value="<?php echo $row['Stok']; ?>" min="0" required style="width: 70px;">
                                                <input type="number" name="harga_beli" class="form-control form-control-sm" 
                                                       value="<?php echo $harga_beli; ?>" min="0" required style="width: 90px;">
                                                <input type="number" name="harga_jual" class="form-control form-control-sm" 
                                                       value="<?php echo $harga_jual; ?>" min="0" required style="width: 90px;">
                                                <button type="submit" name="update_stok" class="btn btn-sm btn-warning" title="Update">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="stok.php?hapus=<?php echo $row['ProdukID']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>