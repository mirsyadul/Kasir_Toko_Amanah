<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Update Stok";

// Ambil semua produk
$produk_list = fetch_all("SELECT * FROM produk ORDER BY NamaProduk ASC");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-edit"></i> Update Stok Barang
                    </h5>
                </div>
                <div class="card-body">
                    <?php echo display_flash_message(); ?>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Cara Update Stok:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Pilih produk yang ingin diupdate</li>
                            <li>Pilih jenis operasi: <strong>Tambah</strong> (stok masuk) atau <strong>Kurangi</strong> (koreksi/rusak)</li>
                            <li>Masukkan jumlah yang akan ditambah/dikurangi</li>
                            <li>Klik tombol "Update Stok"</li>
                        </ul>
                    </div>

                    <form action="process.php" method="POST" id="formUpdateStok">
                        <input type="hidden" name="action" value="update">
                        
                        <div class="mb-3">
                            <label for="ProdukID" class="form-label">
                                Pilih Produk <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="ProdukID" name="ProdukID" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($produk_list as $produk): ?>
                                <option value="<?php echo $produk['ProdukID']; ?>" 
                                        data-stok="<?php echo $produk['Stok']; ?>"
                                        data-nama="<?php echo htmlspecialchars($produk['NamaProduk']); ?>">
                                    <?php echo htmlspecialchars($produk['NamaProduk']); ?> 
                                    - Stok Saat Ini: <?php echo $produk['Stok']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="info_stok" class="alert alert-secondary" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Produk:</strong> <span id="nama_produk">-</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Stok Saat Ini:</strong> 
                                    <span class="badge bg-primary fs-6" id="stok_sekarang">0</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="Operasi" class="form-label">
                                Jenis Operasi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="Operasi" name="Operasi" required>
                                <option value="">-- Pilih Operasi --</option>
                                <option value="tambah">➕ Tambah Stok (Stok Masuk)</option>
                                <option value="kurangi">➖ Kurangi Stok (Koreksi/Rusak)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="Jumlah" class="form-label">
                                Jumlah <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="Jumlah" name="Jumlah" 
                                   placeholder="Masukkan jumlah" required min="1">
                            <small class="text-muted">Jumlah yang akan ditambah/dikurangi</small>
                        </div>

                        <div id="preview_stok" class="alert alert-warning" style="display: none;">
                            <h6>Preview Stok Baru:</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Stok Sekarang:</strong><br>
                                    <span class="badge bg-secondary fs-6" id="preview_sekarang">0</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Operasi:</strong><br>
                                    <span id="preview_operasi" class="fs-6">-</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Stok Baru:</strong><br>
                                    <span class="badge bg-success fs-6" id="preview_baru">0</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="Keterangan" class="form-label">
                                Keterangan
                            </label>
                            <textarea class="form-control" id="Keterangan" name="Keterangan" rows="2" 
                                      placeholder="Contoh: Stok masuk dari supplier, Barang rusak, dll (opsional)"></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary" id="btnSubmit" data-custom-handler="true">
                                <i class="fas fa-save"></i> Update Stok
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update info stok saat produk dipilih
document.getElementById('ProdukID').addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    
    if (this.value) {
        const stok = option.dataset.stok;
        const nama = option.dataset.nama;
        
        document.getElementById('nama_produk').textContent = nama;
        document.getElementById('stok_sekarang').textContent = stok;
        document.getElementById('info_stok').style.display = 'block';
        
        updatePreview();
    } else {
        document.getElementById('info_stok').style.display = 'none';
        document.getElementById('preview_stok').style.display = 'none';
    }
});

// Update preview saat operasi atau jumlah berubah
document.getElementById('Operasi').addEventListener('change', updatePreview);
document.getElementById('Jumlah').addEventListener('input', updatePreview);

function updatePreview() {
    const produkSelect = document.getElementById('ProdukID');
    const operasi = document.getElementById('Operasi').value;
    const jumlah = parseInt(document.getElementById('Jumlah').value) || 0;
    
    if (!produkSelect.value || !operasi || jumlah <= 0) {
        document.getElementById('preview_stok').style.display = 'none';
        document.getElementById('btnSubmit').disabled = true;
        return;
    }
    
    const option = produkSelect.options[produkSelect.selectedIndex];
    const stokSekarang = parseInt(option.dataset.stok);
    
    let stokBaru;
    let operasiText;
    
    if (operasi === 'tambah') {
        stokBaru = stokSekarang + jumlah;
        operasiText = `➕ ${jumlah}`;
    } else {
        stokBaru = stokSekarang - jumlah;
        operasiText = `➖ ${jumlah}`;
        
        // Validasi tidak boleh negatif
        if (stokBaru < 0) {
            alert('Peringatan: Stok tidak boleh negatif!\nStok sekarang: ' + stokSekarang + '\nJumlah dikurangi: ' + jumlah);
            document.getElementById('Jumlah').value = stokSekarang;
            stokBaru = 0;
            operasiText = `➖ ${stokSekarang}`;
        }
    }
    
    document.getElementById('preview_sekarang').textContent = stokSekarang;
    document.getElementById('preview_operasi').textContent = operasiText;
    document.getElementById('preview_baru').textContent = stokBaru;
    
    // Ubah warna badge sesuai kondisi stok baru
    const badgeBaru = document.getElementById('preview_baru');
    badgeBaru.className = 'badge fs-6 ';
    if (stokBaru == 0) {
        badgeBaru.className += 'bg-danger';
    } else if (stokBaru <= 10) {
        badgeBaru.className += 'bg-warning';
    } else {
        badgeBaru.className += 'bg-success';
    }
    
    document.getElementById('preview_stok').style.display = 'block';
    
    // PENTING: Enable tombol submit
    const btnSubmit = document.getElementById('btnSubmit');
    btnSubmit.disabled = false;
    btnSubmit.removeAttribute('disabled');
}
        badgeBaru.className += 'bg-success';
    }
    
    document.getElementById('preview_stok').style.display = 'block';
    document.getElementById('btnSubmit').disabled = false;
}

// Validasi sebelum submit
document.getElementById('formUpdateStok').addEventListener('submit', function(e) {
    const produkSelect = document.getElementById('ProdukID');
    const operasi = document.getElementById('Operasi').value;
    const jumlah = parseInt(document.getElementById('Jumlah').value);
    
    if (!produkSelect.value || !operasi || !jumlah) {
        e.preventDefault();
        alert('Semua field harus diisi!');
        return false;
    }
    
    const option = produkSelect.options[produkSelect.selectedIndex];
    const namaProduk = option.dataset.nama;
    const stokSekarang = parseInt(option.dataset.stok);
    
    let stokBaru;
    if (operasi === 'tambah') {
        stokBaru = stokSekarang + jumlah;
    } else {
        stokBaru = stokSekarang - jumlah;
    }
    
    const operasiText = operasi === 'tambah' ? 'menambah' : 'mengurangi';
    const konfirmasi = confirm(
        'Apakah Anda yakin ingin ' + operasiText + ' stok?\n\n' +
        'Produk: ' + namaProduk + '\n' +
        'Stok Sekarang: ' + stokSekarang + '\n' +
        'Perubahan: ' + (operasi === 'tambah' ? '+' : '-') + jumlah + '\n' +
        'Stok Baru: ' + stokBaru
    );
    
    if (!konfirmasi) {
        e.preventDefault();
        return false;
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>