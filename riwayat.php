<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Ambil data riwayat penjualan
 $riwayat = $conn->query("SELECT p.PenjualanID, p.TanggalPenjualan, p.TotalHarga, 
                          IFNULL(pl.NamaPelanggan, 'Pelanggan Umum') AS NamaPelanggan
                          FROM penjualan p
                          LEFT JOIN pelanggan pl ON p.PelangganID = pl.PelangganID
                          ORDER BY p.TanggalPenjualan DESC");

// Cek apakah kolom HargaBeli ada
$checkColumn = $conn->query("SHOW COLUMNS FROM produk LIKE 'HargaBeli'");
$hasHargaBeli = $checkColumn->num_rows > 0;

// Hitung total keuntungan
if ($hasHargaBeli) {
    $dataKeuntungan = $conn->query("
        SELECT 
            SUM(dp.Subtotal) as total_penjualan,
            SUM(dp.JumlahProduk * IFNULL(pr.HargaBeli, 0)) as total_modal,
            (SUM(dp.Subtotal) - SUM(dp.JumlahProduk * IFNULL(pr.HargaBeli, 0))) as keuntungan
        FROM detailpenjualan dp
        JOIN produk pr ON dp.ProdukID = pr.ProdukID
    ");
    $dataGrafik = $conn->query("
        SELECT 
            DATE(p.TanggalPenjualan) as tanggal,
            SUM(dp.Subtotal) as total_penjualan,
            SUM(dp.JumlahProduk * IFNULL(pr.HargaBeli, 0)) as total_modal
        FROM detailpenjualan dp
        JOIN penjualan p ON dp.PenjualanID = p.PenjualanID
        JOIN produk pr ON dp.ProdukID = pr.ProdukID
        GROUP BY DATE(p.TanggalPenjualan)
        ORDER BY DATE(p.TanggalPenjualan) DESC
        LIMIT 7
    ");
} else {
    // Jika kolom belum ada, gunakan Harga sebagai modal (perkiraan)
    $dataKeuntungan = $conn->query("
        SELECT 
            SUM(dp.Subtotal) as total_penjualan,
            0 as total_modal,
            SUM(dp.Subtotal) as keuntungan
        FROM detailpenjualan dp
    ");
    $dataGrafik = $conn->query("
        SELECT 
            DATE(p.TanggalPenjualan) as tanggal,
            SUM(dp.Subtotal) as total_penjualan,
            0 as total_modal
        FROM detailpenjualan dp
        JOIN penjualan p ON dp.PenjualanID = p.PenjualanID
        GROUP BY DATE(p.TanggalPenjualan)
        ORDER BY DATE(p.TanggalPenjualan) DESC
        LIMIT 7
    ");
}

$keuntungan = $dataKeuntungan ? $dataKeuntungan->fetch_assoc() : ['total_penjualan' => 0, 'total_modal' => 0, 'keuntungan' => 0];

if (!$dataGrafik) {
    $dataGrafik = $conn->query("SELECT NULL");
}

// Ambil detail penjualan jika ada parameter id
 $detailPenjualan = null;
// Proses hapus transaksi
if (isset($_GET['hapus'])) {
    $hapusID = $_GET['hapus'];
    // Hapus detail penjualan dulu
    $conn->query("DELETE FROM detailpenjualan WHERE PenjualanID = $hapusID");
    // Hapus penjualan
    $conn->query("DELETE FROM penjualan WHERE PenjualanID = $hapusID");
    echo "<script>alert('Transaksi berhasil dihapus!');window.location='riwayat.php';</script>";
    exit();
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $detailPenjualan = $conn->query("SELECT dp.DetailID, dp.JumlahProduk, dp.Subtotal, 
                                    pr.NamaProduk, pr.Harga
                                    FROM detailpenjualan dp
                                    JOIN produk pr ON dp.ProdukID = pr.ProdukID
                                    WHERE dp.PenjualanID = $id");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Aplikasi Kasir</title>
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
                        <a class="nav-link active" href="riwayat.php">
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
        <h3 class="mb-4">Riwayat Transaksi</h3>
        
        <!-- Summary Keuntungan -->
        <?php if (!isset($_GET['id'])): ?>
        
        <?php if (!$hasHargaBeli): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>ℹ️ Info:</strong> Kolom "Harga Beli" belum ditambahkan ke database. 
            <a href="migrasi.php" class="alert-link">Klik di sini untuk menambahkannya</a>.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <h6 class="card-title">Total Penjualan</h6>
                        <h3>Rp <?php echo number_format($keuntungan['total_penjualan'] ?? 0, 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm bg-warning text-white">
                    <div class="card-body">
                        <h6 class="card-title">Total Modal</h6>
                        <h3>Rp <?php echo number_format($keuntungan['total_modal'] ?? 0, 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm bg-success text-white">
                    <div class="card-body">
                        <h6 class="card-title">Total Keuntungan</h6>
                        <h3>Rp <?php echo number_format($keuntungan['keuntungan'] ?? 0, 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Keuntungan 7 Hari Terakhir -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Grafik Keuntungan 7 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="chartKeuntungan" height="80"></canvas>
            </div>
        </div>
        <?php endif; ?>
        <?php if ($detailPenjualan): ?>
        <!-- Detail Transaksi -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Transaksi #<?php echo $_GET['id']; ?></h5>
                <a href="riwayat.php" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total = 0;
                            while ($row = $detailPenjualan->fetch_assoc()): 
                                $total += $row['Subtotal'];
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['NamaProduk']; ?></td>
                                <td>Rp <?php echo number_format($row['Harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $row['JumlahProduk']; ?></td>
                                <td>Rp <?php echo number_format($row['Subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php endwhile; ?>
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Total</td>
                                <td class="fw-bold">Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Struk
                    </button>
                    <button class="btn btn-success" onclick="cetakPDF()">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
                    </button>
                </div>
            </div>
        </div>
        <?php else: ?>
        <!-- Daftar Riwayat -->
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Transaksi</h5>
                <div class="input-group" style="width: 250px;">
                    <input type="text" class="form-control form-control-sm" id="search-riwayat" placeholder="Cari transaksi...">
                    <button class="btn btn-outline-secondary btn-sm" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tabel-riwayat">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $riwayat->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['PenjualanID']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['TanggalPenjualan'])); ?></td>
                                <td><?php echo $row['NamaPelanggan']; ?></td>
                                <td>Rp <?php echo number_format($row['TotalHarga'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="riwayat.php?id=<?php echo $row['PenjualanID']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="riwayat.php?hapus=<?php echo $row['PenjualanID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Pencarian riwayat
            const searchInput = document.getElementById('search-riwayat');
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = document.querySelectorAll('#tabel-riwayat tbody tr');
                    
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(searchTerm) ? '' : 'none';
                    });
                });
            }

            // Grafik Keuntungan
            const chartCanvas = document.getElementById('chartKeuntungan');
            if (chartCanvas) {
                const ctx = chartCanvas.getContext('2d');
                const data = <?php 
                    $labels = [];
                    $penjualan = [];
                    $modal = [];
                    if ($dataGrafik) {
                        $dataGrafik->data_seek(0);
                        while ($row = $dataGrafik->fetch_assoc()) {
                            array_unshift($labels, date('d/m/Y', strtotime($row['tanggal'])));
                            array_unshift($penjualan, $row['total_penjualan']);
                            array_unshift($modal, $row['total_modal']);
                        }
                    }
                    echo json_encode([
                        'labels' => $labels ? $labels : ['Tidak ada data'],
                        'penjualan' => $penjualan ? $penjualan : [0],
                        'modal' => $modal ? $modal : [0]
                    ]);
                ?>;

                const keuntungan = data.penjualan.map((p, i) => p - data.modal[i]);

                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Total Penjualan',
                                data: data.penjualan,
                                borderColor: '#007bff',
                                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                                tension: 0.4
                            },
                            {
                                label: 'Total Modal',
                                data: data.modal,
                                borderColor: '#ffc107',
                                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                                tension: 0.4
                            },
                            {
                                label: 'Keuntungan',
                                data: keuntungan,
                                borderColor: '#28a745',
                                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                tension: 0.4,
                                borderWidth: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
        
        // Fungsi cetak PDF
        function cetakPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // Header
            doc.setFontSize(18);
            doc.text('Struk Transaksi', 105, 15, { align: 'center' });
            
            // Informasi transaksi
            doc.setFontSize(12);
            const idTransaksi = window.location.search.split('=')[1];
            doc.text(`ID Transaksi: #${idTransaksi}`, 20, 30);
            
            // Tabel detail
            const table = document.querySelector('table');
            const rows = table.querySelectorAll('tbody tr');
            
            let data = [];
            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return; // Skip total row
                
                const cells = row.querySelectorAll('td');
                data.push([
                    cells[0].textContent, // No
                    cells[1].textContent, // Nama Produk
                    cells[2].textContent, // Harga
                    cells[3].textContent, // Jumlah
                    cells[4].textContent  // Subtotal
                ]);
            });
            
            // Tambahkan baris total
            const totalRow = table.querySelector('td[colspan]');
            if (totalRow) {
                const totalCell = totalRow.nextElementSibling;
                data.push(['', '', '', 'Total', totalCell.textContent]);
            }
            
            doc.autoTable({
                head: [['No', 'Nama Produk', 'Harga', 'Jumlah', 'Subtotal']],
                body: data,
                startY: 40,
                theme: 'grid'
            });
            
            // Footer
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.text(
                    `Halaman ${i} dari ${pageCount}`,
                    doc.internal.pageSize.getWidth() / 2,
                    doc.internal.pageSize.getHeight() - 10,
                    { align: 'center' }
                );
            }
            
            // Simpan PDF
            doc.save(`Struk_Transaksi_${idTransaksi}.pdf`);
        }
    </script>
</body>
</html>