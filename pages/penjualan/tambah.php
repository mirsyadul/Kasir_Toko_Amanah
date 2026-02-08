<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Transaksi Penjualan";

// Ambil data produk yang stoknya > 0
$produk_list = fetch_all("SELECT * FROM produk WHERE Stok > 0 ORDER BY NamaProduk ASC");

// Ambil data pelanggan
$pelanggan_list = fetch_all("SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container-fluid mt-4">
    <h2 class="mb-4">
        <i class="fas fa-cash-register"></i> Transaksi Penjualan
    </h2>

    <?php echo display_flash_message(); ?>

    <form action="process.php" method="POST" id="formPenjualan">
        <input type="hidden" name="action" value="tambah">
        
        <div class="row">
            <!-- Form Transaksi -->
            <div class="col-md-7">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-basket"></i> Pilih Produk
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Produk</label>
                                <select class="form-select" id="produk_select">
                                    <option value="">-- Pilih Produk --</option>
                                    <?php foreach ($produk_list as $produk): ?>
                                    <option value="<?php echo $produk['ProdukID']; ?>" 
                                            data-nama="<?php echo htmlspecialchars($produk['NamaProduk']); ?>"
                                            data-harga="<?php echo $produk['Harga']; ?>"
                                            data-stok="<?php echo $produk['Stok']; ?>">
                                        <?php echo htmlspecialchars($produk['NamaProduk']); ?> 
                                        - <?php echo format_rupiah($produk['Harga']); ?> 
                                        (Stok: <?php echo $produk['Stok']; ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="jumlah_input" min="1" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-success w-100" onclick="tambahItem()">
                                    <i class="fas fa-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel_keranjang">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="35%">Nama Produk</th>
                                        <th width="20%">Harga</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="20%">Subtotal</th>
                                        <th width="5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="keranjang_body">
                                    <tr id="empty_row">
                                        <td colspan="6" class="text-center text-muted">
                                            <i class="fas fa-shopping-cart"></i> Belum ada produk
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-md-5">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice"></i> Detail Transaksi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="TanggalPenjualan" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Pelanggan</label>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPelangganPenjualan">
                                    <i class="fas fa-user-plus"></i> Tambah
                                </button>
                            </div>
                            <select class="form-select" name="PelangganID" id="selectPelanggan">
                                <option value="">-- Umum / Tanpa Pelanggan --</option>
                                <?php foreach ($pelanggan_list as $pelanggan): ?>
                                <option value="<?php echo $pelanggan['PelangganID']; ?>">
                                    <?php echo htmlspecialchars($pelanggan['NamaPelanggan']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Opsional - Kosongkan jika umum</small>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Kasir</label>
                            <input type="text" class="form-control" 
                                   value="<?php echo get_username(); ?>" disabled>
                        </div>

                        <div class="alert alert-success alert-permanent">
                            <h4 class="mb-2">Total Pembayaran</h4>
                            <h2 class="mb-0" id="total_display">Rp 0</h2>
                            <input type="hidden" name="TotalHarga" id="total_hidden" value="0">
                        </div>

                        <div id="items_container"></div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" id="btn_submit" disabled>
                                <i class="fas fa-check"></i> Proses Transaksi
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Tambah Pelanggan -->
<div class="modal fade" id="modalTambahPelangganPenjualan" tabindex="-1" aria-labelledby="modalTambahPelangganLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTambahPelangganLabel">
                    <i class="fas fa-user-plus"></i> Tambah Pelanggan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambahPelangganPenjualan" onsubmit="tambahPelangganPenjualan(event)">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tambahPelangganID_penjualan" class="form-label">
                            ID Pelanggan <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="tambahPelangganID_penjualan" name="PelangganID" 
                               placeholder="Masukkan ID Pelanggan" required>
                        <small class="text-muted">ID harus unik dan berupa angka</small>
                    </div>

                    <div class="mb-3">
                        <label for="tambahNamaPelanggan_penjualan" class="form-label">
                            Nama Pelanggan <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="tambahNamaPelanggan_penjualan" name="NamaPelanggan" 
                               placeholder="Masukkan nama pelanggan" required>
                    </div>

                    <div class="mb-3">
                        <label for="tambahAlamat_penjualan" class="form-label">
                            Alamat <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="tambahAlamat_penjualan" name="Alamat" rows="3" 
                                  placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="tambahNomorTelepon_penjualan" class="form-label">
                            Nomor Telepon
                        </label>
                        <input type="text" class="form-control" id="tambahNomorTelepon_penjualan" name="NomorTelepon" 
                               placeholder="Contoh: 081234567890" maxlength="20">
                        <small class="text-muted">Opsional - Format: 08xxxxxxxxxx</small>
                    </div>

                    <div id="alertTambahPelanggan"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanPelanggan">
                        <i class="fas fa-save"></i> Simpan Pelanggan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function tambahPelangganPenjualan(event) {
    event.preventDefault();
    
    const btnSimpan = document.getElementById('btnSimpanPelanggan');
    const alertDiv = document.getElementById('alertTambahPelanggan');
    
    btnSimpan.disabled = true;
    btnSimpan.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    
    const formData = new FormData();
    formData.append('action', 'tambah');
    formData.append('PelangganID', document.getElementById('tambahPelangganID_penjualan').value);
    formData.append('NamaPelanggan', document.getElementById('tambahNamaPelanggan_penjualan').value);
    formData.append('Alamat', document.getElementById('tambahAlamat_penjualan').value);
    formData.append('NomorTelepon', document.getElementById('tambahNomorTelepon_penjualan').value);
    
    fetch('../pelanggan/process.php', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload dropdown pelanggan
            reloadDropdownPelanggan();
            
            // Reset form
            document.getElementById('formTambahPelangganPenjualan').reset();
            
            // Tampilkan alert sukses
            alertDiv.innerHTML = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                                '<i class="fas fa-check-circle"></i> Pelanggan berhasil ditambahkan!' +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                                '</div>';
            
            // Tutup modal setelah 2 detik
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahPelangganPenjualan'));
                modal.hide();
            }, 2000);
        } else {
            alertDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                '<i class="fas fa-exclamation-circle"></i> ' + data.message +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                                '</div>';
        }
        
        btnSimpan.disabled = false;
        btnSimpan.innerHTML = '<i class="fas fa-save"></i> Simpan Pelanggan';
    })
    .catch(error => {
        alertDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            '<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan: ' + error +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                            '</div>';
        btnSimpan.disabled = false;
        btnSimpan.innerHTML = '<i class="fas fa-save"></i> Simpan Pelanggan';
    });
}

function reloadDropdownPelanggan() {
    fetch('../pelanggan/get_list.php')
    .then(response => response.json())
    .then(data => {
        const select = document.getElementById('selectPelanggan');
        const currentValue = select.value;
        
        // Clear options except default
        select.innerHTML = '<option value="">-- Umum / Tanpa Pelanggan --</option>';
        
        // Add new options
        data.pelanggan.forEach(pelanggan => {
            const option = document.createElement('option');
            option.value = pelanggan.PelangganID;
            option.textContent = pelanggan.NamaPelanggan;
            select.appendChild(option);
        });
        
        // Pilih pelanggan yang baru ditambahkan (ID terakhir)
        if (data.pelanggan.length > 0) {
            const lastPelanggan = data.pelanggan[data.pelanggan.length - 1];
            select.value = lastPelanggan.PelangganID;
        }
    });
}

let keranjang = [];

function tambahItem() {
    const selectProduk = document.getElementById('produk_select');
    const jumlahInput = document.getElementById('jumlah_input');
    
    if (!selectProduk.value) {
        alert('Pilih produk terlebih dahulu!');
        return;
    }
    
    const jumlah = parseInt(jumlahInput.value);
    if (jumlah <= 0) {
        alert('Jumlah harus lebih dari 0!');
        return;
    }
    
    const option = selectProduk.options[selectProduk.selectedIndex];
    const produkId = option.value;
    const namaProduk = option.dataset.nama;
    const harga = parseFloat(option.dataset.harga);
    const stok = parseInt(option.dataset.stok);
    
    // Cek stok
    if (jumlah > stok) {
        alert('Stok tidak mencukupi! Stok tersedia: ' + stok);
        return;
    }
    
    // Cek apakah produk sudah ada di keranjang
    const existing = keranjang.find(item => item.produkId === produkId);
    if (existing) {
        const totalJumlah = existing.jumlah + jumlah;
        if (totalJumlah > stok) {
            alert('Total jumlah melebihi stok! Stok tersedia: ' + stok);
            return;
        }
        existing.jumlah = totalJumlah;
        existing.subtotal = existing.jumlah * existing.harga;
    } else {
        keranjang.push({
            produkId: produkId,
            namaProduk: namaProduk,
            harga: harga,
            jumlah: jumlah,
            stok: stok,
            subtotal: harga * jumlah
        });
    }
    
    // Reset select dan jumlah
    selectProduk.value = '';
    jumlahInput.value = 1;
    
    updateKeranjang();
}

function hapusItem(index) {
    keranjang.splice(index, 1);
    updateKeranjang();
}

function updateKeranjang() {
    const tbody = document.getElementById('keranjang_body');
    
    if (keranjang.length === 0) {
        tbody.innerHTML = '<tr id="empty_row"><td colspan="6" class="text-center text-muted"><i class="fas fa-shopping-cart"></i> Belum ada produk</td></tr>';
        document.getElementById('total_display').textContent = 'Rp 0';
        document.getElementById('total_hidden').value = '0';
        document.getElementById('btn_submit').disabled = true;
        document.getElementById('items_container').innerHTML = '';
        return;
    }
    
    let html = '';
    let total = 0;
    
    keranjang.forEach((item, index) => {
        total += item.subtotal;
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.namaProduk}</td>
                <td>${formatRupiah(item.harga)}</td>
                <td>${item.jumlah}</td>
                <td>${formatRupiah(item.subtotal)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="hapusItem(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    
    // Update total dengan force show
    const totalDisplay = document.getElementById('total_display');
    const totalHidden = document.getElementById('total_hidden');
    
    totalDisplay.textContent = formatRupiah(total);
    totalDisplay.style.display = 'block';
    totalDisplay.style.visibility = 'visible';
    totalDisplay.style.opacity = '1';
    
    totalHidden.value = total;
    
    // PENTING: Enable tombol submit jika ada item di keranjang
    document.getElementById('btn_submit').disabled = false;
    
    // Generate hidden inputs untuk items
    let itemsHtml = '';
    keranjang.forEach((item, index) => {
        itemsHtml += `
            <input type="hidden" name="items[${index}][ProdukID]" value="${item.produkId}">
            <input type="hidden" name="items[${index}][Jumlah]" value="${item.jumlah}">
            <input type="hidden" name="items[${index}][Subtotal]" value="${item.subtotal}">
        `;
    });
    document.getElementById('items_container').innerHTML = itemsHtml;
}

function formatRupiah(angka) {
    return 'Rp ' + angka.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Validasi sebelum submit
document.getElementById('formPenjualan').addEventListener('submit', function(e) {
    if (keranjang.length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong! Tambahkan produk terlebih dahulu.');
        return false;
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>