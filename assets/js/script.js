document.addEventListener('DOMContentLoaded', function() {
    const keranjang = [];
    const keranjangElement = document.getElementById('keranjang');
    const totalBayarElement = document.getElementById('total-bayar');
    const btnBayar = document.getElementById('btn-bayar');
    const modalBayar = new bootstrap.Modal(document.getElementById('modalBayar'));
    const modalTotalElement = document.getElementById('modal-total');
    const kembalianElement = document.getElementById('kembalian');
    const jumlahBayarElement = document.getElementById('jumlah-bayar');
    const konfirmasiBayarBtn = document.getElementById('konfirmasi-bayar');
    
    // Tambah produk ke keranjang
    document.querySelectorAll('.tambah-keranjang').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const harga = parseInt(this.getAttribute('data-harga'));
            const stok = parseInt(this.getAttribute('data-stok'));
            
            // Cek apakah produk sudah ada di keranjang
            const existingItem = keranjang.find(item => item.id === id);
            
            // Validasi stok
            if (existingItem) {
                if (existingItem.jumlah >= stok) {
                    alert(`Stok ${nama} hanya ${stok} unit. Tidak bisa menambah lagi.`);
                    return;
                }
                existingItem.jumlah++;
            } else {
                keranjang.push({
                    id: id,
                    nama: nama,
                    harga: harga,
                    stok: stok,
                    jumlah: 1
                });
            }
            
            updateKeranjang();
        });
    });
    
    // Update tampilan keranjang
    function updateKeranjang() {
        if (keranjang.length === 0) {
            keranjangElement.innerHTML = '<p class="text-muted text-center">Keranjang belanja kosong</p>';
            totalBayarElement.textContent = 'Rp 0';
            btnBayar.disabled = true;
        } else {
            let html = '<table class="table table-sm">';
            let total = 0;
            
            keranjang.forEach((item, index) => {
                const subtotal = item.harga * item.jumlah;
                total += subtotal;
                
                html += `
                    <tr>
                        <td>${item.nama}</td>
                        <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                        <td>
                            <div class="input-group input-group-sm">
                                <button class="btn btn-outline-secondary btn-sm kurang-item" data-index="${index}">-</button>
                                <input type="text" class="form-control text-center" value="${item.jumlah}" readonly>
                                <button class="btn btn-outline-secondary btn-sm tambah-item" data-index="${index}">+</button>
                            </div>
                        </td>
                        <td>Rp ${subtotal.toLocaleString('id-ID')}</td>
                        <td>
                            <button class="btn btn-sm btn-danger hapus-item" data-index="${index}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</table>';
            keranjangElement.innerHTML = html;
            totalBayarElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            btnBayar.disabled = false;
            
            // Tambah event listener untuk tombol aksi
            document.querySelectorAll('.kurang-item').forEach(button => {
                button.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    if (keranjang[index].jumlah > 1) {
                        keranjang[index].jumlah--;
                    } else {
                        keranjang.splice(index, 1);
                    }
                    updateKeranjang();
                });
            });
            
            document.querySelectorAll('.tambah-item').forEach(button => {
                button.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    if (keranjang[index].jumlah < keranjang[index].stok) {
                        keranjang[index].jumlah++;
                        updateKeranjang();
                    } else {
                        alert(`Stok ${keranjang[index].nama} hanya ${keranjang[index].stok} unit.`);
                    }
                });
            });
            
            document.querySelectorAll('.hapus-item').forEach(button => {
                button.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    keranjang.splice(index, 1);
                    updateKeranjang();
                });
            });
        }
    }
    
    // Hitung kembalian
    jumlahBayarElement.addEventListener('input', function() {
        const total = parseInt(totalBayarElement.textContent.replace(/[^0-9]/g, ''));
        const bayar = parseInt(this.value) || 0;
        const kembalian = bayar - total;
        
        kembalianElement.textContent = `Rp ${kembalian.toLocaleString('id-ID')}`;
        
        if (kembalian >= 0) {
            kembalianElement.classList.remove('text-danger');
            kembalianElement.classList.add('text-success');
            konfirmasiBayarBtn.disabled = false;
        } else {
            kembalianElement.classList.remove('text-success');
            kembalianElement.classList.add('text-danger');
            konfirmasiBayarBtn.disabled = true;
        }
    });
    
    // Proses pembayaran
    btnBayar.addEventListener('click', function() {
        if (keranjang.length === 0) {
            alert('Keranjang belanja kosong!');
            return;
        }
        
        // Tampilkan modal pembayaran
        const total = parseInt(totalBayarElement.textContent.replace(/[^0-9]/g, ''));
        modalTotalElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        kembalianElement.textContent = 'Rp 0';
        jumlahBayarElement.value = '';
        konfirmasiBayarBtn.disabled = true;
        modalBayar.show();
    });
    
    // Konfirmasi pembayaran
    konfirmasiBayarBtn.addEventListener('click', function() {
        const pelangganID = document.getElementById('pelanggan').value;
        const totalHarga = parseInt(totalBayarElement.textContent.replace(/[^0-9]/g, ''));
        
        // Kirim data ke server
        fetch('proses.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'simpan_transaksi',
                pelangganID: pelangganID,
                totalHarga: totalHarga,
                keranjang: JSON.stringify(keranjang)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Tampilkan struk
                const struk = data.struk;
                const tanggal = new Date(struk.tanggal);
                const waktu = tanggal.toLocaleTimeString('id-ID');
                const tgl = tanggal.toLocaleDateString('id-ID');
                
                let html = `
                    <div style="padding: 15px; text-align: center;">
                        <!-- Header -->
                        <div style="border-bottom: 2px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
                            <h4 style="margin: 0; font-weight: bold;">APLIKASI KASIR</h4>
                            <p style="margin: 5px 0 0 0; font-size: 10px;">Toko Online Anda</p>
                        </div>
                        
                        <!-- Info Transaksi -->
                        <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px dashed #000; text-align: left;">
                            <div style="display: flex; justify-content: space-between; margin: 3px 0; font-size: 11px;">
                                <span>Tanggal</span>
                                <span>${tgl}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin: 3px 0; font-size: 11px;">
                                <span>Waktu</span>
                                <span>${waktu}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin: 3px 0; font-size: 11px;">
                                <span>Pelanggan</span>
                                <span>${struk.pelanggan ? struk.pelanggan : 'Umum'}</span>
                            </div>
                        </div>
                        
                        <!-- Detail Produk -->
                        <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px dashed #000; text-align: left;">`;
                
                struk.produk.forEach(item => {
                    const subtotal = item.harga * item.jumlah;
                    html += `
                            <div style="margin: 5px 0; font-size: 11px;">
                                <div style="margin: 2px 0;">${item.nama}</div>
                                <div style="display: flex; justify-content: space-between; font-size: 10px; color: #666;">
                                    <span>Rp ${item.harga.toLocaleString('id-ID')} x${item.jumlah}</span>
                                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                                </div>
                            </div>`;
                });
                
                html += `
                        </div>
                        
                        <!-- Total -->
                        <div style="margin-bottom: 10px; padding: 8px 0; border-bottom: 2px dashed #000;">
                            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 12px;">
                                <span>TOTAL</span>
                                <span>Rp ${struk.total.toLocaleString('id-ID')}</span>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div style="margin-top: 10px; padding-top: 10px; text-align: center;">
                            <p style="margin: 5px 0; font-size: 10px;">Terima kasih atas pembelian Anda!</p>
                            <p style="margin: 5px 0; font-size: 10px;">Selamat datang kembali</p>
                            <p style="margin: 10px 0 0 0; font-size: 9px; color: #666;">Dicetak: ${new Date().toLocaleString('id-ID')}</p>
                        </div>
                    </div>
                `;
                
                document.getElementById('struk-content').innerHTML = html;
                const modalStrukEl = document.getElementById('modalStruk');
                if (typeof bootstrap !== 'undefined' && modalStrukEl) {
                    const modalStruk = new bootstrap.Modal(modalStrukEl);
                    modalStruk.show();
                }

                // Reset keranjang
                keranjang.length = 0;
                updateKeranjang();
                document.getElementById('pelanggan').value = '';
                modalBayar.hide();
            } else {
                alert('Gagal menyimpan transaksi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan transaksi');
        });
    });
});