<?php
/**
 * API untuk mengambil history penjualan dari seorang pelanggan
 */

require_once __DIR__ . '/../../includes/session.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Cek ID pelanggan
if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID pelanggan tidak ditemukan']);
    exit();
}

$pelanggan_id = (int)$_GET['id'];

// Ambil history penjualan pelanggan
$query = "SELECT p.PenjualanID, p.TanggalPenjualan, p.TotalHarga 
          FROM penjualan p 
          WHERE p.PelangganID = $pelanggan_id
          ORDER BY p.TanggalPenjualan DESC, p.PenjualanID DESC";

$penjualan_list = fetch_all($query);

echo json_encode([
    'success' => true,
    'penjualan' => $penjualan_list ?? []
]);
?>
