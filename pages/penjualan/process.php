<?php
/**
 * File Process Penjualan
 * Memproses transaksi penjualan
 */

require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

// Cek action
if (!isset($_POST['action'])) {
    header("Location: index.php");
    exit();
}

$action = $_POST['action'];

// ==================== TAMBAH TRANSAKSI PENJUALAN ====================
if ($action === 'tambah') {
    // Ambil data dari form
    $tanggal_penjualan = clean_input($_POST['TanggalPenjualan']);
    $pelanggan_id = !empty($_POST['PelangganID']) ? (int)$_POST['PelangganID'] : null;
    $total_harga = (float)$_POST['TotalHarga'];
    $user_id = get_user_id();
    $items = isset($_POST['items']) ? $_POST['items'] : [];
    
    // Validasi
    if (empty($tanggal_penjualan)) {
        set_flash_message('error', 'Tanggal penjualan harus diisi!');
        header("Location: tambah.php");
        exit();
    }
    
    if (empty($items) || count($items) == 0) {
        set_flash_message('error', 'Tidak ada produk dalam keranjang!');
        header("Location: tambah.php");
        exit();
    }
    
    if ($total_harga <= 0) {
        set_flash_message('error', 'Total harga tidak valid!');
        header("Location: tambah.php");
        exit();
    }
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insert ke tabel penjualan
        $pelanggan_query = $pelanggan_id ? "$pelanggan_id" : "NULL";
        $insert_penjualan = "INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID, userID) 
                            VALUES ('$tanggal_penjualan', $total_harga, $pelanggan_query, $user_id)";
        
        if (!execute_query($insert_penjualan)) {
            throw new Exception('Gagal menyimpan transaksi penjualan!');
        }
        
        // Ambil ID penjualan yang baru saja di-insert
        $penjualan_id = get_last_id();
        
        // Insert detail penjualan dan update stok
        foreach ($items as $item) {
            $produk_id = (int)$item['ProdukID'];
            $jumlah = (int)$item['Jumlah'];
            $subtotal = (float)$item['Subtotal'];
            
            // Cek stok produk
            $produk = fetch_single("SELECT Stok, NamaProduk FROM produk WHERE ProdukID = $produk_id");
            
            if (!$produk) {
                throw new Exception("Produk dengan ID $produk_id tidak ditemukan!");
            }
            
            if ($produk['Stok'] < $jumlah) {
                throw new Exception("Stok produk '{$produk['NamaProduk']}' tidak mencukupi!");
            }
            
            // Insert detail penjualan
            $insert_detail = "INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) 
                             VALUES ($penjualan_id, $produk_id, $jumlah, $subtotal)";
            
            if (!execute_query($insert_detail)) {
                throw new Exception('Gagal menyimpan detail penjualan!');
            }
            
            // Update stok produk (kurangi stok)
            $new_stok = $produk['Stok'] - $jumlah;
            $update_stok = "UPDATE produk SET Stok = $new_stok WHERE ProdukID = $produk_id";
            
            if (!execute_query($update_stok)) {
                throw new Exception('Gagal mengupdate stok produk!');
            }
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        set_flash_message('success', "Transaksi berhasil! ID Transaksi: #$penjualan_id");
        header("Location: detail.php?id=$penjualan_id");
        exit();
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($conn);
        
        set_flash_message('error', 'Transaksi gagal: ' . $e->getMessage());
        header("Location: tambah.php");
        exit();
    }
}

// Action tidak valid
else {
    header("Location: index.php");
    exit();
}
?>