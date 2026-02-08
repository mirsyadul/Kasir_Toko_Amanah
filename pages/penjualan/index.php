<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

$page_title = "Data Penjualan";

// Ambil semua transaksi penjualan
$penjualan_list = fetch_all("SELECT p.*, pel.NamaPelanggan, u.username 
                              FROM penjualan p 
                              LEFT JOIN pelanggan pel ON p.PelangganID = pel.PelangganID
                              LEFT JOIN users u ON p.userID = u.id
                              ORDER BY p.TanggalPenjualan DESC, p.PenjualanID DESC");
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-shopping-cart"></i> Data Penjualan
        </h2>
        <a href="tambah.php" class="btn btn-primary btn-lg">
            <i class="fas fa-cash-register"></i> Transaksi Baru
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
                            <th width="10%">ID Transaksi</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Pelanggan</th>
                            <th width="15%">Kasir</th>
                            <th width="15%">Total Harga</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($penjualan_list as $penjualan): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong>#<?php echo $penjualan['PenjualanID']; ?></strong></td>
                            <td>
                                <?php echo date('d/m/Y H:i', strtotime($penjualan['TanggalPenjualan'])); ?>
                            </td>
                            <td>
                                <?php if (!empty($penjualan['NamaPelanggan'])): ?>
                                <i class="fas fa-user text-primary"></i> 
                                <?php echo htmlspecialchars($penjualan['NamaPelanggan']); ?>
                                <?php else: ?>
                                <span class="text-muted">
                                    <i class="fas fa-user"></i> Umum
                                </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($penjualan['username']); ?>
                                </span>
                            </td>
                            <td>
                                <strong class="text-success">
                                    <?php echo format_rupiah($penjualan['TotalHarga']); ?>
                                </strong>
                            </td>
                            <td>
                                <a href="detail.php?id=<?php echo $penjualan['PenjualanID']; ?>" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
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