<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Ambil data produk
 $produk = $conn->query("SELECT * FROM produk ORDER BY NamaProduk ASC");

// Ambil data pelanggan
 $pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Aplikasi Kasir</title>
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
                        <a class="nav-link active" href="kasir.php">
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
        <h3 class="mb-4">Halaman Kasir</h3>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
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
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $produk->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['ProdukID']; ?></td>
                                        <td><?php echo $row['NamaProduk']; ?></td>
                                        <td>Rp <?php echo number_format($row['Harga'], 0, ',', '.'); ?></td>
                                        <td><?php echo $row['Stok']; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary tambah-keranjang" 
                                                    data-id="<?php echo $row['ProdukID']; ?>" 
                                                    data-nama="<?php echo $row['NamaProduk']; ?>" 
                                                    data-harga="<?php echo $row['Harga']; ?>"
                                                    data-stok="<?php echo $row['Stok']; ?>"
                                                    <?php if ($row['Stok'] == 0) echo 'disabled'; ?>>
                                                <i class="bi bi-cart-plus"></i> Tambah
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informasi Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="pelanggan" class="form-label">Pelanggan (Opsional)</label>
                            <select class="form-select" id="pelanggan">
                                <option value="">-- Pelanggan Umum --</option>
                                <?php 
                                // Reset pointer hasil query
                                $pelanggan->data_seek(0);
                                while ($row = $pelanggan->fetch_assoc()): 
                                ?>
                                <option value="<?php echo $row['PelangganID']; ?>"><?php echo $row['NamaPelanggan']; ?></option>
                                <?php endwhile; ?>
                            </select>
                            <div class="form-text">Kosongkan jika pelanggan umum</div>
                        </div>
                    </div>
                </div>
                
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Keranjang Belanja</h5>
                    </div>
                    <div class="card-body">
                        <div id="keranjang">
                            <p class="text-muted text-center">Keranjang belanja kosong</p>
                        </div>
                        <div class="d-flex justify-content-between mt-3">
                            <h5>Total: <span id="total-bayar">Rp 0</span></h5>
                            <button class="btn btn-success" id="btn-bayar" disabled>
                                <i class="bi bi-cash"></i> Bayar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal untuk konfirmasi pembayaran -->
    <div class="modal fade" id="modalBayar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bayar" class="form-label">Jumlah Bayar</label>
                        <input type="number" class="form-control" id="jumlah-bayar" min="0" step="100">
                    </div>
                    <div class="mb-3">
                        <p>Total: <span id="modal-total">Rp 0</span></p>
                        <p>Kembalian: <span id="kembalian">Rp 0</span></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="konfirmasi-bayar">Konfirmasi</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Struk Pembelian -->
    <div class="modal fade" id="modalStruk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content" style="max-width: 400px; margin: auto;">
                <div class="modal-body p-0" id="struk-content" style="font-family: 'Courier New', monospace; font-size: 12px; line-height: 1.6;">
                    <!-- Isi struk akan diisi oleh JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-sm btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i>Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>