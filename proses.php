<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Sesi telah habis, silakan login kembali']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'simpan_transaksi') {
        $pelangganID = !empty($_POST['pelangganID']) ? $_POST['pelangganID'] : null;
        $totalHarga = $_POST['totalHarga'];
        $keranjang = json_decode($_POST['keranjang'], true);
        
        // Mulai transaksi
        $conn->begin_transaction();
        
        try {
            // Simpan data penjualan
            $tanggal = date('Y-m-d H:i:s');
            
            // Jika pelangganID kosong, set ke NULL
            $stmt = $conn->prepare("INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (?, ?, ?)");
            
            if ($pelangganID === null || $pelangganID === '') {
                $pelangganID = null;
                $stmt->bind_param("sii", $tanggal, $totalHarga, $pelangganID);
            } else {
                $stmt->bind_param("sii", $tanggal, $totalHarga, $pelangganID);
            }
            
            $stmt->execute();
            $penjualanID = $conn->insert_id;
            
            // Simpan detail penjualan
            foreach ($keranjang as $item) {
                $produkID = $item['id'];
                $jumlah = $item['jumlah'];
                $subtotal = $item['harga'] * $jumlah;
                
                // Cek stok produk
                $cekStok = $conn->query("SELECT Stok FROM produk WHERE ProdukID = $produkID");
                $dataStok = $cekStok->fetch_assoc();
                
                if ($dataStok['Stok'] < $jumlah) {
                    throw new Exception("Stok " . $item['nama'] . " tidak cukup. Stok tersedia: " . $dataStok['Stok']);
                }
                
                $stmt = $conn->prepare("INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiii", $penjualanID, $produkID, $jumlah, $subtotal);
                $stmt->execute();
                
                // Update stok produk
                $stmt = $conn->prepare("UPDATE produk SET Stok = Stok - ? WHERE ProdukID = ?");
                $stmt->bind_param("ii", $jumlah, $produkID);
                $stmt->execute();
            }
            
            // Commit transaksi
            $conn->commit();

            // Ambil data struk
            $produk_struk = [];
            foreach ($keranjang as $item) {
                $produk_struk[] = [
                    'nama' => $item['nama'],
                    'harga' => $item['harga'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['harga'] * $item['jumlah']
                ];
            }
            $struk = [
                'tanggal' => $tanggal,
                'pelanggan' => $pelangganID,
                'total' => $totalHarga,
                'produk' => $produk_struk
            ];

            echo json_encode(['status' => 'success', 'message' => 'Transaksi berhasil disimpan', 'struk' => $struk]);
        } catch (Exception $e) {
            // Rollback jika ada error
            $conn->rollback();
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenali']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid']);
}
?>