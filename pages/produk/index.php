<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Data Produk";

// Ambil semua produk
$produk_list = fetch_all("SELECT * FROM produk ORDER BY NamaProduk ASC");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-box"></i> Data Produk
        </h2>
        <a href="tambah.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <?php echo display_flash_message(); ?>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">ID Produk</th>
                            <th width="30%">Nama Produk</th>
                            <th width="15%">Harga</th>
                            <th width="10%">Stok</th>
                            <th width="10%">Status</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($produk_list as $produk): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong>#<?php echo $produk['ProdukID']; ?></strong></td>
                            <td><?php echo htmlspecialchars($produk['NamaProduk']); ?></td>
                            <td><?php echo format_rupiah($produk['Harga']); ?></td>
                            <td class="text-center">
                                <?php if ($produk['Stok'] <= 10): ?>
                                <span class="badge bg-danger">
                                    <?php echo $produk['Stok']; ?>
                                </span>
                                <?php elseif ($produk['Stok'] <= 20): ?>
                                <span class="badge bg-warning">
                                    <?php echo $produk['Stok']; ?>
                                </span>
                                <?php else: ?>
                                <span class="badge bg-success">
                                    <?php echo $produk['Stok']; ?>
                                </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($produk['Stok'] > 0): ?>
                                <span class="badge bg-success">Tersedia</span>
                                <?php else: ?>
                                <span class="badge bg-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $produk['ProdukID']; ?>" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete(<?php echo $produk['ProdukID']; ?>, '<?php echo htmlspecialchars($produk['NamaProduk']); ?>')">
                                    <i class="fas fa-trash"></i> Hapus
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

<!-- Form hidden untuk delete -->
<form id="deleteForm" action="hapus.php" method="POST" style="display: none;">
    <input type="hidden" name="id" id="deleteId">
</form>

<script>
function confirmDelete(id, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus produk "' + nama + '"?\n\nTindakan ini tidak dapat dibatalkan!')) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>