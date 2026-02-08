<?php
require_once __DIR__ . '/../includes/session.php';

// Cek login
require_login();

$page_title = "Dashboard";

// Ambil statistik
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

// Produk terlaris bulan ini
$produk_terlaris = fetch_all("SELECT pr.NamaProduk, SUM(dp.JumlahProduk) as total_terjual, pr.Harga
                              FROM detailpenjualan dp
                              JOIN produk pr ON dp.ProdukID = pr.ProdukID
                              JOIN penjualan p ON dp.PenjualanID = p.PenjualanID
                              WHERE DATE_FORMAT(p.TanggalPenjualan, '%Y-%m') = '$bulan_ini'
                              GROUP BY pr.ProdukID
                              ORDER BY total_terjual DESC
                              LIMIT 5");
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>
                <i class="fas fa-home"></i> Dashboard
            </h2>
            <p class="text-muted">
                Selamat datang, <strong><?php echo get_username(); ?></strong> 
                <span class="badge bg-<?php echo is_admin() ? 'danger' : 'primary'; ?>">
                    <?php echo get_user_role(); ?>
                </span>
            </p>
        </div>
    </div>

    <?php echo display_flash_message(); ?>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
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
                <a href="/kasir_toko_amanah/pages/produk/index.php" class="card-footer bg-transparent border-0 text-white text-decoration-none">
                    Lihat Produk <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Total Pelanggan</h6>
                            <h2 class="mb-0 text-white-90"><?php echo $total_pelanggan; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-user-friends fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
                <a href="/kasir_toko_amanah/pages/pelanggan/index.php" class="card-footer bg-transparent border-0 text-white text-decoration-none">
                    Lihat Pelanggan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Total Transaksi</h6>
                            <h2 class="mb-0 text-white-90"><?php echo $total_transaksi; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-shopping-cart fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
                <a href="/kasir_toko_amanah/pages/penjualan/index.php" class="card-footer bg-transparent border-0 text-white text-decoration-none">
                    Lihat Penjualan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 text-white-80">Stok Menipis</h6>
                            <h2 class="mb-0 text-white-90"><?php echo count($produk_stok_menipis); ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-exclamation-triangle fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
                <a href="/kasir_toko_amanah/pages/stok/index.php" class="card-footer bg-transparent border-0 text-white text-decoration-none">
                    Lihat Stok <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Penjualan Hari Ini & Bulan Ini -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">
                        <i class="fas fa-calendar-day text-success"></i> Penjualan Hari Ini
                    </h5>
                    <h2 class="text-success mb-2"><?php echo format_rupiah($total_hari_ini); ?></h2>
                    <small class="text-muted"><?php echo format_tanggal($today); ?></small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">
                        <i class="fas fa-calendar-alt text-primary"></i> Penjualan Bulan Ini
                    </h5>
                    <h2 class="text-primary mb-2"><?php echo format_rupiah($total_bulan_ini); ?></h2>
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
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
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
                                    <th class="text-center">Stok</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produk_stok_menipis as $produk): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produk['NamaProduk']); ?></td>
                                    <td class="text-center">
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
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-check-circle fa-3x mb-2"></i>
                        <p class="mb-0">Semua produk stok aman</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Produk Terlaris Bulan Ini -->
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-fire"></i> Produk Terlaris Bulan Ini
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (count($produk_terlaris) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th class="text-center">Terjual</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produk_terlaris as $produk): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produk['NamaProduk']); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-success">
                                            <?php echo $produk['total_terjual']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo format_rupiah($produk['Harga']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox fa-3x mb-2"></i>
                        <p class="mb-0">Belum ada penjualan bulan ini</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Terakhir -->
    <div class="row">
        <div class="col-md-12">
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
                                    <th>ID Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Kasir</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transaksi_terakhir as $transaksi): ?>
                                <tr>
                                    <td><strong>#<?php echo $transaksi['PenjualanID']; ?></strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($transaksi['TanggalPenjualan'])); ?></td>
                                    <td><?php echo htmlspecialchars($transaksi['NamaPelanggan'] ?: 'Umum'); ?></td>
                                    <td><?php echo htmlspecialchars($transaksi['username']); ?></td>
                                    <td class="text-end"><strong><?php echo format_rupiah($transaksi['TotalHarga']); ?></strong></td>
                                    <td class="text-center">
                                        <a href="/kasir_toko_amanah/pages/penjualan/detail.php?id=<?php echo $transaksi['PenjualanID']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox fa-3x mb-2"></i>
                        <p class="mb-0">Belum ada transaksi</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="/kasir_toko_amanah/pages/penjualan/index.php" class="btn btn-primary">
                        Lihat Semua Transaksi <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>