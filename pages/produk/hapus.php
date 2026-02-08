<?php
require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

// Cek ID
if (!isset($_POST['id'])) {
    set_flash_message('error', 'ID produk tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$id = (int)$_POST['id'];

// Ambil data produk
$produk = fetch_single("SELECT NamaProduk FROM produk WHERE ProdukID = $id");

if (!$produk) {
    set_flash_message('error', 'Produk tidak ditemukan!');
    header("Location: index.php");
    exit();
}

// Cari semua detailpenjualan yang menggunakan produk ini
$detail_query = "SELECT DISTINCT PenjualanID FROM detailpenjualan WHERE ProdukID = $id";
$detail_result = execute_query($detail_query);

// Hapus semua detailpenjualan dengan produk ini
$delete_detail = "DELETE FROM detailpenjualan WHERE ProdukID = $id";
execute_query($delete_detail);

// Hapus penjualan yang sudah tidak punya detail lagi
if ($detail_result && mysqli_num_rows($detail_result) > 0) {
    while ($row = mysqli_fetch_assoc($detail_result)) {
        $penjualan_id = $row['PenjualanID'];
        // Cek apakah masih ada detail untuk penjualan ini
        $check_detail = count_rows("SELECT DetailID FROM detailpenjualan WHERE PenjualanID = $penjualan_id");
        // Jika tidak ada detail, hapus penjualannya
        if ($check_detail == 0) {
            execute_query("DELETE FROM penjualan WHERE PenjualanID = $penjualan_id");
        }
    }
}

// Hapus produk
$delete_query = "DELETE FROM produk WHERE ProdukID = $id";

if (execute_query($delete_query)) {
    set_flash_message('success', "Produk '{$produk['NamaProduk']}' berhasil dihapus!");
} else {
    set_flash_message('error', 'Gagal menghapus produk!');
}

header("Location: index.php");
exit();
?>