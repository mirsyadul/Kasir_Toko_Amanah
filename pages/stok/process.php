<?php
/**
 * File Process Stok
 * Memproses update stok barang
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

// ==================== UPDATE STOK ====================
if ($action === 'update') {
    // Ambil data dari form
    $produk_id = (int)$_POST['ProdukID'];
    $operasi = clean_input($_POST['Operasi']);
    $jumlah = (int)$_POST['Jumlah'];
    $keterangan = isset($_POST['Keterangan']) ? clean_input($_POST['Keterangan']) : '';
    
    // Validasi
    if (empty($produk_id) || empty($operasi) || empty($jumlah)) {
        set_flash_message('error', 'Semua field harus diisi!');
        header("Location: update.php");
        exit();
    }
    
    if (!in_array($operasi, ['tambah', 'kurangi'])) {
        set_flash_message('error', 'Jenis operasi tidak valid!');
        header("Location: update.php");
        exit();
    }
    
    if ($jumlah <= 0) {
        set_flash_message('error', 'Jumlah harus lebih dari 0!');
        header("Location: update.php");
        exit();
    }
    
    // Ambil data produk
    $produk = fetch_single("SELECT * FROM produk WHERE ProdukID = $produk_id");
    
    if (!$produk) {
        set_flash_message('error', 'Produk tidak ditemukan!');
        header("Location: update.php");
        exit();
    }
    
    // Hitung stok baru
    $stok_lama = $produk['Stok'];
    $stok_baru = 0;
    
    if ($operasi === 'tambah') {
        $stok_baru = $stok_lama + $jumlah;
    } else { // kurangi
        $stok_baru = $stok_lama - $jumlah;
        
        // Validasi stok tidak boleh negatif
        if ($stok_baru < 0) {
            set_flash_message('error', "Stok tidak mencukupi! Stok saat ini: $stok_lama, Jumlah dikurangi: $jumlah");
            header("Location: update.php");
            exit();
        }
    }
    
    // Update stok
    $update_query = "UPDATE produk SET Stok = $stok_baru WHERE ProdukID = $produk_id";
    
    if (execute_query($update_query)) {
        $operasi_text = $operasi === 'tambah' ? 'ditambah' : 'dikurangi';
        $perubahan = $operasi === 'tambah' ? "+$jumlah" : "-$jumlah";
        
        $pesan = "Stok produk '{$produk['NamaProduk']}' berhasil diupdate!<br>";
        $pesan .= "Stok Lama: $stok_lama → Perubahan: $perubahan → Stok Baru: $stok_baru";
        
        set_flash_message('success', $pesan);
        
        // Jika stok baru <= 10, beri peringatan
        if ($stok_baru <= 10 && $stok_baru > 0) {
            set_flash_message('warning', "Peringatan: Stok produk '{$produk['NamaProduk']}' menipis ($stok_baru unit)!");
        } elseif ($stok_baru == 0) {
            set_flash_message('warning', "Peringatan: Stok produk '{$produk['NamaProduk']}' habis!");
        }
        
        header("Location: index.php");
    } else {
        set_flash_message('error', 'Gagal mengupdate stok!');
        header("Location: update.php");
    }
    exit();
}

// Action tidak valid
else {
    header("Location: index.php");
    exit();
}
?>