<?php
require_once __DIR__ . '/../includes/session.php';

// Hanya admin yang bisa akses halaman ini
require_admin();

$page_title = "Dashboard Admin";

// Ambil statistik
$total_users = count_rows("SELECT id FROM users");
$total_produk = count_rows("SELECT ProdukID FROM produk");
$total_pelanggan = count_rows("SELECT PelangganID FROM pelanggan");
$total_transaksi = count_rows("SELECT PenjualanID FROM penjualan");

// Total penjualan hari ini
$today = date('Y-m-d');
$penjualan_hari_ini = fetch_single("SELECT SUM(TotalHarga) as total FROM penjualan WHERE TanggalPenjualan = '$today'");
$total_hari_ini = $penjualan_hari_ini ? $penjualan_hari_ini['total'] : 0;

// Total penjualan bulan ini
$bulan_ini = date('Y-m');
$penjualan_bulan_ini = fetch_single("SELECT SUM(TotalHarga) as total FROM penjualan WHERE DATE_FORMAT(TanggalPenjualan, '%Y-%m') = '$bulan_ini'");
$total_bulan_ini = $penjualan_bulan_ini ? $penjualan_bulan_ini['total'] : 0;

// Produk stok menipis (stok <= 10)
$produk_stok_menipis = fetch_all("SELECT * FROM produk WHERE Stok <= 10 ORDER BY Stok ASC LIMIT 5");

// Transaksi terakhir
$transaksi_terakhir = fetch_all("SELECT p.*, pel.NamaPelanggan, u.username 
                                 FROM penjualan p 
                                 LEFT JOIN pelanggan pel ON p.PelangganID = pel.PelangganID
                                 LEFT JOIN users u ON p.userID = u.id
                                 ORDER BY p.TanggalPenjualan DESC, p.PenjualanID DESC 
                                 LIMIT 5");
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">
        <i class="fas fa-tachometer-alt"></i> Dashboard Admin
    </h2>

    <?php echo display_flash_message(); ?>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total User</h6>
                            <h2 class="mb-0"><?php echo $total_users; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="manage_users.php" class="text-white small">
                        Kelola User <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total Produk</h6>
                            <h2 class="mb-0"><?php echo $total_produk; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-box fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="/kasir_toko_amanah/pages/produk/index.php" class="text-white small">
                        Lihat Produk <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total Pelanggan</h6>
                            <h2 class="mb-0"><?php echo $total_pelanggan; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-user-friends fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="/kasir_toko_amanah/pages/pelanggan/index.php" class="text-white small">
                        Lihat Pelanggan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total Transaksi</h6>
                            <h2 class="mb-0"><?php echo $total_transaksi; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="/kasir_toko_amanah/pages/penjualan/index.php" class="text-white small">
                        Lihat Penjualan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Penjualan Hari Ini & Bulan Ini -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-calendar-day text-success"></i> Penjualan Hari Ini
                    </h5>
                    <h2 class="text-success"><?php echo format_rupiah($total_hari_ini); ?></h2>
                    <small class="text-muted"><?php echo format_tanggal($today); ?></small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-calendar-alt text-primary"></i> Penjualan Bulan Ini
                    </h5>
                    <h2 class="text-primary"><?php echo format_rupiah($total_bulan_ini); ?></h2>
                    <small class="text-muted"><?php 
                        $bulan_nama = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
                        echo $bulan_nama[(int)date('m')] . ' ' . date('Y'); 
                    ?></small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Produk Stok Menipis -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Produk Stok Menipis
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (count($produk_stok_menipis) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produk_stok_menipis as $produk): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produk['NamaProduk']); ?></td>
                                    <td>
                                        <span class="badge bg-danger">
                                            <?php echo $produk['Stok']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo format_rupiah($produk['Harga']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="p-3 text-center text-muted">
                        <i class="fas fa-check-circle fa-3x mb-2"></i>
                        <p>Semua produk stok aman</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="/kasir_toko_amanah/pages/stok/index.php" class="btn btn-sm btn-danger">
                        Lihat Semua Stok <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Transaksi Terakhir -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> Transaksi Terakhir
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (count($transaksi_terakhir) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transaksi_terakhir as $transaksi): ?>
                                <tr>
                                    <td>#<?php echo $transaksi['PenjualanID']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($transaksi['TanggalPenjualan'])); ?></td>
                                    <td><?php echo htmlspecialchars($transaksi['NamaPelanggan'] ?: 'Umum'); ?></td>
                                    <td><?php echo format_rupiah($transaksi['TotalHarga']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="p-3 text-center text-muted">
                        <i class="fas fa-inbox fa-3x mb-2"></i>
                        <p>Belum ada transaksi</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="/kasir_toko_amanah/pages/penjualan/index.php" class="btn btn-sm btn-primary">
                        Lihat Semua Transaksi <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>