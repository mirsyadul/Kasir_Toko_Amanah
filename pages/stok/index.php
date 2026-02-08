<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Stok Barang";

// Ambil semua produk
$produk_list = fetch_all("SELECT * FROM produk ORDER BY Stok ASC, NamaProduk ASC");

// Hitung statistik stok
$stok_habis = count_rows("SELECT ProdukID FROM produk WHERE Stok = 0");
$stok_menipis = count_rows("SELECT ProdukID FROM produk WHERE Stok > 0 AND Stok <= 10");
$stok_aman = count_rows("SELECT ProdukID FROM produk WHERE Stok > 10");
$total_produk = count_rows("SELECT ProdukID FROM produk");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-warehouse"></i> Monitoring Stok Barang
        </h2>
        <a href="update.php" class="btn btn-primary">
            <i class="fas fa-edit"></i> Update Stok
        </a>
    </div>

    <?php echo display_flash_message(); ?>

    <!-- Statistik Stok -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Stok Habis</h6>
                            <h2 class="mb-0 text-white-90"><?php echo $stok_habis; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-times-circle fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Stok Menipis</h6>
                            <h2 class="mb-0 text-white-90"><?php echo $stok_menipis; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-exclamation-triangle fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Stok Aman</h6>
                            <h2 class="mb-0 text-white-90"><?php echo $stok_aman; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Total Produk</h6>
                            <h2 class="mb-0 text-white-90"><?php echo $total_produk; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-box fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Stok -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Daftar Stok Produk
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">ID Produk</th>
                            <th width="35%">Nama Produk</th>
                            <th width="20%">Harga</th>
                            <th width="15%">Stok</th>
                            <th width="15%">Status</th>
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
                                <?php if ($produk['Stok'] == 0): ?>
                                <span class="badge bg-danger fs-6">
                                    <i class="fas fa-times"></i> <?php echo $produk['Stok']; ?>
                                </span>
                                <?php elseif ($produk['Stok'] <= 10): ?>
                                <span class="badge bg-warning fs-6">
                                    <i class="fas fa-exclamation-triangle"></i> <?php echo $produk['Stok']; ?>
                                </span>
                                <?php else: ?>
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check"></i> <?php echo $produk['Stok']; ?>
                                </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($produk['Stok'] == 0): ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle"></i> Habis
                                </span>
                                <?php elseif ($produk['Stok'] <= 10): ?>
                                <span class="badge bg-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Menipis
                                </span>
                                <?php else: ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Aman
                                </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>