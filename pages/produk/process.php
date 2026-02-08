<?php
/**
 * File Process Produk
 * Memproses tambah dan edit produk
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

// ==================== TAMBAH PRODUK ====================
if ($action === 'tambah') {
    // Ambil data dari form
    $produk_id = (int)$_POST['ProdukID'];
    $nama_produk = clean_input($_POST['NamaProduk']);
    $harga = (float)$_POST['Harga'];
    $stok = (int)$_POST['Stok'];
    
    // Validasi input
    if (empty($nama_produk)) {
        set_flash_message('error', 'Nama produk harus diisi!');
        header("Location: tambah.php");
        exit();
    }
    
    if ($harga < 0) {
        set_flash_message('error', 'Harga tidak boleh negatif!');
        header("Location: tambah.php");
        exit();
    }
    
    if ($stok < 0) {
        set_flash_message('error', 'Stok tidak boleh negatif!');
        header("Location: tambah.php");
        exit();
    }
    
    // Cek apakah ID produk sudah ada
    $check_query = "SELECT ProdukID FROM produk WHERE ProdukID = $produk_id LIMIT 1";
    $check_result = execute_query($check_query);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        set_flash_message('error', "ID Produk $produk_id sudah digunakan!");
        header("Location: tambah.php");
        exit();
    }
    
    // Escape string
    $nama_produk = escape_string($nama_produk);
    
    // Insert produk baru
    $insert_query = "INSERT INTO produk (ProdukID, NamaProduk, Harga, Stok) 
                     VALUES ($produk_id, '$nama_produk', $harga, $stok)";
    
    if (execute_query($insert_query)) {
        set_flash_message('success', "Produk '$nama_produk' berhasil ditambahkan!");
        header("Location: index.php");
    } else {
        set_flash_message('error', 'Gagal menambahkan produk!');
        header("Location: tambah.php");
    }
    exit();
}

// ==================== EDIT PRODUK ====================
elseif ($action === 'edit') {
    // Ambil data dari form
    $produk_id = (int)$_POST['ProdukID'];
    $nama_produk = clean_input($_POST['NamaProduk']);
    $harga = (float)$_POST['Harga'];
    $stok = (int)$_POST['Stok'];
    
    // Validasi input
    if (empty($nama_produk)) {
        set_flash_message('error', 'Nama produk harus diisi!');
        header("Location: edit.php?id=$produk_id");
        exit();
    }
    
    if ($harga < 0) {
        set_flash_message('error', 'Harga tidak boleh negatif!');
        header("Location: edit.php?id=$produk_id");
        exit();
    }
    
    if ($stok < 0) {
        set_flash_message('error', 'Stok tidak boleh negatif!');
        header("Location: edit.php?id=$produk_id");
        exit();
    }
    
    // Cek apakah produk ada
    $check_query = "SELECT ProdukID FROM produk WHERE ProdukID = $produk_id LIMIT 1";
    $check_result = execute_query($check_query);
    
    if (!$check_result || mysqli_num_rows($check_result) == 0) {
        set_flash_message('error', 'Produk tidak ditemukan!');
        header("Location: index.php");
        exit();
    }
    
    // Escape string
    $nama_produk = escape_string($nama_produk);
    
    // Update produk
    $update_query = "UPDATE produk 
                     SET NamaProduk = '$nama_produk', 
                         Harga = $harga, 
                         Stok = $stok 
                     WHERE ProdukID = $produk_id";
    
    if (execute_query($update_query)) {
        set_flash_message('success', "Produk '$nama_produk' berhasil diupdate!");
        header("Location: index.php");
    } else {
        set_flash_message('error', 'Gagal mengupdate produk!');
        header("Location: edit.php?id=$produk_id");
    }
    exit();
}

// Action tidak valid
else {
    header("Location: index.php");
    exit();
}
?>