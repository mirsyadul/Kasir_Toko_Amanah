<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Tambah Produk";
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus"></i> Tambah Produk Baru
                    </h5>
                </div>
                <div class="card-body">
                    <?php echo display_flash_message(); ?>

                    <form action="process.php" method="POST" id="formProduk">
                        <input type="hidden" name="action" value="tambah">
                        
                        <div class="mb-3">
                            <label for="ProdukID" class="form-label">
                                ID Produk <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="ProdukID" name="ProdukID" 
                                   placeholder="Masukkan ID Produk" required>
                            <small class="text-muted">ID harus unik dan berupa angka</small>
                        </div>

                        <div class="mb-3">
                            <label for="NamaProduk" class="form-label">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="NamaProduk" name="NamaProduk" 
                                   placeholder="Masukkan nama produk" required>
                        </div>

                        <div class="mb-3">
                            <label for="Harga" class="form-label">
                                Harga <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="Harga" name="Harga" 
                                       placeholder="0" required min="0" step="0.01">
                            </div>
                            <small class="text-muted">Contoh: 15000 atau 15000.50</small>
                        </div>

                        <div class="mb-3">
                            <label for="Stok" class="form-label">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="Stok" name="Stok" 
                                   placeholder="0" required min="0">
                            <small class="text-muted">Jumlah stok barang</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Catatan:</strong> Semua field yang bertanda <span class="text-danger">*</span> wajib diisi.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>