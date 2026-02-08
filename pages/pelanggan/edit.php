<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Edit Pelanggan";

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    set_flash_message('error', 'ID pelanggan tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// Ambil data pelanggan
$pelanggan = fetch_single("SELECT * FROM pelanggan WHERE PelangganID = $id");

if (!$pelanggan) {
    set_flash_message('error', 'Pelanggan tidak ditemukan!');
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
                        <i class="fas fa-edit"></i> Edit Pelanggan
                    </h5>
                </div>
                <div class="card-body">
                    <?php echo display_flash_message(); ?>

                    <form action="process.php" method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="PelangganID" value="<?php echo $pelanggan['PelangganID']; ?>">
                        
                        <div class="mb-3">
                            <label for="PelangganID_display" class="form-label">
                                ID Pelanggan
                            </label>
                            <input type="text" class="form-control" id="PelangganID_display" 
                                   value="<?php echo $pelanggan['PelangganID']; ?>" disabled>
                            <small class="text-muted">ID pelanggan tidak dapat diubah</small>
                        </div>

                        <div class="mb-3">
                            <label for="NamaPelanggan" class="form-label">
                                Nama Pelanggan <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan" 
                                   value="<?php echo htmlspecialchars($pelanggan['NamaPelanggan']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="Alamat" class="form-label">
                                Alamat <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="Alamat" name="Alamat" rows="3" required><?php echo htmlspecialchars($pelanggan['Alamat']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="NomorTelepon" class="form-label">
                                Nomor Telepon
                            </label>
                            <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon" 
                                   value="<?php echo htmlspecialchars($pelanggan['NomorTelepon']); ?>" maxlength="20">
                            <small class="text-muted">Opsional</small>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Perhatian:</strong> Perubahan data pelanggan akan langsung tersimpan.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Pelanggan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>