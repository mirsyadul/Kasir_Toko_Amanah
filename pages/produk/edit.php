<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Edit Produk";

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    set_flash_message('error', 'ID produk tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// Ambil data produk
$produk = fetch_single("SELECT * FROM produk WHERE ProdukID = $id");

if (!$produk) {
    set_flash_message('error', 'Produk tidak ditemukan!');
    header("Location: index.php");
    exit();
}
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-edit"></i> Edit Produk
                    </h5>
                </div>
                <div class="card-body">
                    <?php echo display_flash_message(); ?>

                    <form action="process.php" method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="ProdukID" value="<?php echo $produk['ProdukID']; ?>">
                        
                        <div class="mb-3">
                            <label for="ProdukID_display" class="form-label">
                                ID Produk
                            </label>
                            <input type="text" class="form-control" id="ProdukID_display" 
                                   value="<?php echo $produk['ProdukID']; ?>" disabled>
                            <small class="text-muted">ID produk tidak dapat diubah</small>
                        </div>

                        <div class="mb-3">
                            <label for="NamaProduk" class="form-label">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="NamaProduk" name="NamaProduk" 
                                   value="<?php echo htmlspecialchars($produk['NamaProduk']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="Harga" class="form-label">
                                Harga <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="Harga" name="Harga" 
                                       value="<?php echo $produk['Harga']; ?>" required min="0" step="0.01">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="Stok" class="form-label">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="Stok" name="Stok" 
                                   value="<?php echo $produk['Stok']; ?>" required min="0">
                            <small class="text-muted">Stok saat ini: <strong><?php echo $produk['Stok']; ?></strong></small>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Perhatian:</strong> Perubahan data produk akan langsung tersimpan.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>