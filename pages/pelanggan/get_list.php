<?php
/**
 * API untuk mengambil daftar pelanggan
 * Digunakan untuk reload dropdown pelanggan di halaman penjualan
 */

require_once __DIR__ . '/../../includes/session.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Ambil semua pelanggan
$pelanggan_list = fetch_all("SELECT PelangganID, NamaPelanggan FROM pelanggan ORDER BY NamaPelanggan ASC");

echo json_encode([
    'success' => true,
    'pelanggan' => $pelanggan_list
]);
?>
