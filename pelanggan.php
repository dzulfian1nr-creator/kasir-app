<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pelanggan
 $pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");

// Proses tambah pelanggan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_pelanggan'])) {
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    
    $stmt = $conn->prepare("INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $alamat, $telepon);
    $stmt->execute();
    
    header("Location: pelanggan.php");
    exit();
}

// Proses update pelanggan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_pelanggan'])) {
    $id = $_POST['id_pelanggan'];
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    
    $stmt = $conn->prepare("UPDATE pelanggan SET NamaPelanggan = ?, Alamat = ?, NomorTelepon = ? WHERE PelangganID = ?");
    $stmt->bind_param("sssi", $nama, $alamat, $telepon, $id);
    $stmt->execute();
    
    header("Location: pelanggan.php");
    exit();
}

// Proses hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    $stmt = $conn->prepare("DELETE FROM pelanggan WHERE PelangganID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header("Location: pelanggan.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pelanggan - Aplikasi Kasir</title>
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
                        <a class="nav-link active" href="pelanggan.php">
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
        <h3 class="mb-4">Manajemen Pelanggan</h3>
        
        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Tambah Pelanggan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="telepon" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon">
                            </div>
                            <button type="submit" name="tambah_pelanggan" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Pelanggan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Pelanggan</h5>
                        <div class="input-group" style="width: 250px;">
                            <input type="text" class="form-control form-control-sm" id="search-pelanggan" placeholder="Cari pelanggan...">
                            <button class="btn btn-outline-secondary btn-sm" type="button">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabel-pelanggan">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Alamat</th>
                                        <th>Telepon</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $pelanggan->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['PelangganID']; ?></td>
                                        <td><?php echo $row['NamaPelanggan']; ?></td>
                                        <td><?php echo $row['Alamat'] ?: '-'; ?></td>
                                        <td><?php echo $row['NomorTelepon'] ?: '-'; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning edit-pelanggan" 
                                                    data-id="<?php echo $row['PelangganID']; ?>" 
                                                    data-nama="<?php echo $row['NamaPelanggan']; ?>" 
                                                    data-alamat="<?php echo $row['Alamat']; ?>" 
                                                    data-telepon="<?php echo $row['NomorTelepon']; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="pelanggan.php?hapus=<?php echo $row['PelangganID']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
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
    
    <!-- Modal untuk edit pelanggan -->
    <div class="modal fade" id="modalEditPelanggan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <input type="hidden" id="edit-id-pelanggan" name="id_pelanggan">
                        <div class="mb-3">
                            <label for="edit-nama-pelanggan" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control" id="edit-nama-pelanggan" name="nama_pelanggan" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="edit-alamat" name="alamat" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit-telepon" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="edit-telepon" name="telepon">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_pelanggan" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalEditPelanggan = new bootstrap.Modal(document.getElementById('modalEditPelanggan'));
            
            // Edit pelanggan
            document.querySelectorAll('.edit-pelanggan').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const nama = this.getAttribute('data-nama');
                    const alamat = this.getAttribute('data-alamat');
                    const telepon = this.getAttribute('data-telepon');
                    
                    document.getElementById('edit-id-pelanggan').value = id;
                    document.getElementById('edit-nama-pelanggan').value = nama;
                    document.getElementById('edit-alamat').value = alamat;
                    document.getElementById('edit-telepon').value = telepon;
                    
                    modalEditPelanggan.show();
                });
            });
            
            // Pencarian pelanggan
            document.getElementById('search-pelanggan').addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#tabel-pelanggan tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>