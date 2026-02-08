<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Data Pelanggan";

// Ambil semua pelanggan
$pelanggan_list = fetch_all("SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="mb-4">
        <h2>
            <i class="fas fa-users"></i> Data Pelanggan
        </h2>
    </div>

    <?php echo display_flash_message(); ?>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">ID</th>
                            <th width="25%">Nama Pelanggan</th>
                            <th width="30%">Alamat</th>
                            <th width="15%">No. Telepon</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($pelanggan_list as $pelanggan): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong>#<?php echo $pelanggan['PelangganID']; ?></strong></td>
                            <td><?php echo htmlspecialchars($pelanggan['NamaPelanggan']); ?></td>
                            <td><?php echo htmlspecialchars($pelanggan['Alamat']); ?></td>
                            <td>
                                <?php if (!empty($pelanggan['NomorTelepon'])): ?>
                                <i class="fas fa-phone text-success"></i> 
                                <?php echo htmlspecialchars($pelanggan['NomorTelepon']); ?>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                        data-bs-target="#modalEditPelanggan" 
                                        onclick="editPelanggan(<?php echo htmlspecialchars(json_encode($pelanggan)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-info" 
                                        onclick="lihatHistory(<?php echo $pelanggan['PelangganID']; ?>, '<?php echo htmlspecialchars($pelanggan['NamaPelanggan']); ?>')">
                                    <i class="fas fa-history"></i> History
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div class="modal fade" id="modalEditPelanggan" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modalEditLabel">
                    <i class="fas fa-edit"></i> Edit Pelanggan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="process.php" method="POST" id="formEditPelanggan">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="PelangganID" id="editPelangganID">
                    
                    <div class="mb-3">
                        <label for="editPelangganID_display" class="form-label">
                            ID Pelanggan
                        </label>
                        <input type="text" class="form-control" id="editPelangganID_display" disabled>
                        <small class="text-muted">ID pelanggan tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label for="editNamaPelanggan" class="form-label">
                            Nama Pelanggan <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="editNamaPelanggan" name="NamaPelanggan" required>
                    </div>

                    <div class="mb-3">
                        <label for="editAlamat" class="form-label">
                            Alamat <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="editAlamat" name="Alamat" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="editNomorTelepon" class="form-label">
                            Nomor Telepon
                        </label>
                        <input type="text" class="form-control" id="editNomorTelepon" name="NomorTelepon" maxlength="20">
                        <small class="text-muted">Opsional</small>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Perhatian:</strong> Perubahan data pelanggan akan langsung tersimpan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Pelanggan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal History Penjualan -->
<div class="modal fade" id="modalHistoryPenjualan" tabindex="-1" aria-labelledby="modalHistoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalHistoryLabel">
                    <i class="fas fa-history"></i> History Penjualan - <span id="historyNamaPelanggan"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Transaksi</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="historyPenjualanBody">
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    <i class="fas fa-spinner fa-spin"></i> Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editPelanggan(data) {
    document.getElementById('editPelangganID').value = data.PelangganID;
    document.getElementById('editPelangganID_display').value = data.PelangganID;
    document.getElementById('editNamaPelanggan').value = data.NamaPelanggan;
    document.getElementById('editAlamat').value = data.Alamat;
    document.getElementById('editNomorTelepon').value = data.NomorTelepon || '';
}

function lihatHistory(pelangganID, namaPelanggan) {
    document.getElementById('historyNamaPelanggan').textContent = namaPelanggan;
    
    // Fetch history penjualan
    fetch('../pelanggan/get_history.php?id=' + pelangganID)
    .then(response => response.json())
    .then(data => {
        const tbody = document.getElementById('historyPenjualanBody');
        
        if (data.success && data.penjualan.length > 0) {
            let html = '';
            data.penjualan.forEach((item, index) => {
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>#${item.PenjualanID}</strong></td>
                        <td>${new Date(item.TanggalPenjualan).toLocaleDateString('id-ID')}</td>
                        <td><strong>Rp ${parseFloat(item.TotalHarga).toLocaleString('id-ID')}</strong></td>
                        <td>
                            <a href="../penjualan/detail.php?id=${item.PenjualanID}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted"><i class="fas fa-inbox"></i> Tidak ada riwayat penjualan</td></tr>';
        }
    })
    .catch(error => {
        document.getElementById('historyPenjualanBody').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error memuat data</td></tr>';
    });
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('modalHistoryPenjualan'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>