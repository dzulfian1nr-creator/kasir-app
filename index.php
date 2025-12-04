<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Kasir</title>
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
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kasir.php">
                            <i class="bi bi-cart me-1"></i>Kasir
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stok.php">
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
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="card-title">Selamat Datang di Aplikasi Kasir</h4>
                        <p class="card-text">Silakan pilih menu di atas untuk memulai transaksi atau mengelola stok produk.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-cart-check display-1 text-primary mb-3"></i>
                        <h5 class="card-title">Halaman Kasir</h5>
                        <p class="card-text">Lakukan transaksi penjualan produk dengan mudah dan cepat.</p>
                        <a href="kasir.php" class="btn btn-primary">Buka Kasir</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam display-1 text-success mb-3"></i>
                        <h5 class="card-title">Manajemen Stok</h5>
                        <p class="card-text">Kelola stok produk, tambah produk baru, dan perbarui stok.</p>
                        <a href="stok.php" class="btn btn-success">Kelola Stok</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-people display-1 text-warning mb-3"></i>
                        <h5 class="card-title">Manajemen Pelanggan</h5>
                        <p class="card-text">Kelola data pelanggan, tambah, edit, dan hapus pelanggan.</p>
                        <a href="pelanggan.php" class="btn btn-warning">Kelola Pelanggan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history display-1 text-info mb-3"></i>
                        <h5 class="card-title">Riwayat Transaksi</h5>
                        <p class="card-text">Lihat riwayat transaksi penjualan dan cetak struk.</p>
                        <a href="riwayat.php" class="btn btn-info">Lihat Riwayat</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistik Dashboard -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Statistik Hari Ini</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <h3 class="text-primary">
                                    <?php
                                    $today = date('Y-m-d');
                                    $result = $conn->query("SELECT COUNT(*) as total FROM penjualan WHERE DATE(TanggalPenjualan) = '$today'");
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                    ?>
                                </h3>
                                <p>Transaksi Hari Ini</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-success">
                                    <?php
                                    $result = $conn->query("SELECT SUM(TotalHarga) as total FROM penjualan WHERE DATE(TanggalPenjualan) = '$today'");
                                    $row = $result->fetch_assoc();
                                    echo 'Rp ' . number_format($row['total'] ?: 0, 0, ',', '.');
                                    ?>
                                </h3>
                                <p>Pendapatan Hari Ini</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-warning">
                                    <?php
                                    $result = $conn->query("SELECT COUNT(*) as total FROM produk WHERE Stok < 10");
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                    ?>
                                </h3>
                                <p>Produk Stok Menipis</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-info">
                                    <?php
                                    $result = $conn->query("SELECT COUNT(*) as total FROM pelanggan");
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                    ?>
                                </h3>
                                <p>Total Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>