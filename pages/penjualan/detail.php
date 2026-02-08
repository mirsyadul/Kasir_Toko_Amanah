<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Detail Transaksi";

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    set_flash_message('error', 'ID transaksi tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// Ambil data penjualan
$penjualan = fetch_single("SELECT p.*, pel.NamaPelanggan, pel.Alamat, pel.NomorTelepon, u.username 
                           FROM penjualan p 
                           LEFT JOIN pelanggan pel ON p.PelangganID = pel.PelangganID
                           LEFT JOIN users u ON p.userID = u.id
                           WHERE p.PenjualanID = $id");

if (!$penjualan) {
    set_flash_message('error', 'Transaksi tidak ditemukan!');
    header("Location: index.php");
    exit();
}

// Ambil detail penjualan
$detail_list = fetch_all("SELECT dp.*, pr.NamaProduk, pr.Harga 
                          FROM detailpenjualan dp
                          JOIN produk pr ON dp.ProdukID = pr.ProdukID
                          WHERE dp.PenjualanID = $id");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-receipt"></i> Detail Transaksi #<?php echo $id; ?>
        </h2>
        <div>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <?php echo display_flash_message(); ?>

    <div class="row">
        <div class="col-md-8">
            <!-- Detail Produk -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-basket"></i> Produk yang Dibeli
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="40%">Nama Produk</th>
                                    <th width="20%">Harga Satuan</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="20%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach ($detail_list as $detail): 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($detail['NamaProduk']); ?></td>
                                    <td><?php echo format_rupiah($detail['Harga']); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-info">
                                            <?php echo $detail['JumlahProduk']; ?>
                                        </span>
                                    </td>
                                    <td><strong><?php echo format_rupiah($detail['Subtotal']); ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-primary">
                                <tr>
                                    <td colspan="4" class="text-end"><strong>TOTAL:</strong></td>
                                    <td>
                                        <strong class="text-white fs-5">
                                            <?php echo format_rupiah($penjualan['TotalHarga']); ?>
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Info Transaksi -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Informasi Transaksi
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>ID Transaksi</strong></td>
                            <td>#<?php echo $penjualan['PenjualanID']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal</strong></td>
                            <td><?php echo format_tanggal(date('Y-m-d', strtotime($penjualan['TanggalPenjualan']))); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Waktu</strong></td>
                            <td><?php echo date('H:i:s', strtotime($penjualan['TanggalPenjualan'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Kasir</strong></td>
                            <td>
                                <span class="badge bg-primary">
                                    <?php echo htmlspecialchars($penjualan['username']); ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Info Pelanggan -->
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user"></i> Informasi Pelanggan
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($penjualan['NamaPelanggan'])): ?>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Nama</strong></td>
                            <td><?php echo htmlspecialchars($penjualan['NamaPelanggan']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td><?php echo htmlspecialchars($penjualan['Alamat']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Telepon</strong></td>
                            <td>
                                <?php if (!empty($penjualan['NomorTelepon'])): ?>
                                <i class="fas fa-phone text-success"></i> 
                                <?php echo htmlspecialchars($penjualan['NomorTelepon']); ?>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                    <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-user-slash fa-3x mb-2"></i>
                        <p class="mb-0">Pelanggan Umum</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>