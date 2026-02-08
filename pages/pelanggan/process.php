<?php
/**
 * File Process Pelanggan
 * Memproses tambah dan edit pelanggan
 */

require_once __DIR__ . '/../../includes/session.php';

// Cek login
require_login();

// Tentukan apakah response dalam format JSON
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Set header JSON jika AJAX
if ($isAjax) {
    header('Content-Type: application/json');
}

// Cek action
if (!isset($_POST['action'])) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'Action tidak ditemukan']);
    }
    header("Location: index.php");
    exit();
}

$action = $_POST['action'];

// ==================== TAMBAH PELANGGAN ====================
if ($action === 'tambah') {
    // Ambil data dari form
    $pelanggan_id = (int)$_POST['PelangganID'];
    $nama_pelanggan = clean_input($_POST['NamaPelanggan']);
    $alamat = clean_input($_POST['Alamat']);
    $nomor_telepon = isset($_POST['NomorTelepon']) ? clean_input($_POST['NomorTelepon']) : '';
    
    // Validasi input
    if (empty($nama_pelanggan)) {
        $error_msg = 'Nama pelanggan harus diisi!';
        if ($isAjax) {
            echo json_encode(['success' => false, 'message' => $error_msg]);
            exit();
        }
        set_flash_message('error', $error_msg);
        header("Location: tambah.php");
        exit();
    }
    
    if (empty($alamat)) {
        $error_msg = 'Alamat harus diisi!';
        if ($isAjax) {
            echo json_encode(['success' => false, 'message' => $error_msg]);
            exit();
        }
        set_flash_message('error', $error_msg);
        header("Location: tambah.php");
        exit();
    }
    
    // Cek apakah ID pelanggan sudah ada
    $check_query = "SELECT PelangganID FROM pelanggan WHERE PelangganID = $pelanggan_id LIMIT 1";
    $check_result = execute_query($check_query);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $error_msg = "ID Pelanggan $pelanggan_id sudah digunakan!";
        if ($isAjax) {
            echo json_encode(['success' => false, 'message' => $error_msg]);
            exit();
        }
        set_flash_message('error', $error_msg);
        header("Location: tambah.php");
        exit();
    }
    
    // Escape string
    $nama_pelanggan = escape_string($nama_pelanggan);
    $alamat = escape_string($alamat);
    $nomor_telepon = escape_string($nomor_telepon);
    
    // Insert pelanggan baru
    $insert_query = "INSERT INTO pelanggan (PelangganID, NamaPelanggan, Alamat, NomorTelepon) 
                     VALUES ($pelanggan_id, '$nama_pelanggan', '$alamat', '$nomor_telepon')";
    
    if (execute_query($insert_query)) {
        $success_msg = "Pelanggan '$nama_pelanggan' berhasil ditambahkan!";
        if ($isAjax) {
            echo json_encode(['success' => true, 'message' => $success_msg]);
            exit();
        }
        set_flash_message('success', $success_msg);
        header("Location: index.php");
    } else {
        $error_msg = 'Gagal menambahkan pelanggan!';
        if ($isAjax) {
            echo json_encode(['success' => false, 'message' => $error_msg]);
            exit();
        }
        set_flash_message('error', $error_msg);
        header("Location: tambah.php");
    }
    exit();
}

// ==================== EDIT PELANGGAN ====================
elseif ($action === 'edit') {
    // Ambil data dari form
    $pelanggan_id = (int)$_POST['PelangganID'];
    $nama_pelanggan = clean_input($_POST['NamaPelanggan']);
    $alamat = clean_input($_POST['Alamat']);
    $nomor_telepon = isset($_POST['NomorTelepon']) ? clean_input($_POST['NomorTelepon']) : '';
    
    // Validasi input
    if (empty($nama_pelanggan)) {
        set_flash_message('error', 'Nama pelanggan harus diisi!');
        header("Location: edit.php?id=$pelanggan_id");
        exit();
    }
    
    if (empty($alamat)) {
        set_flash_message('error', 'Alamat harus diisi!');
        header("Location: edit.php?id=$pelanggan_id");
        exit();
    }
    
    // Cek apakah pelanggan ada
    $check_query = "SELECT PelangganID FROM pelanggan WHERE PelangganID = $pelanggan_id LIMIT 1";
    $check_result = execute_query($check_query);
    
    if (!$check_result || mysqli_num_rows($check_result) == 0) {
        set_flash_message('error', 'Pelanggan tidak ditemukan!');
        header("Location: index.php");
        exit();
    }
    
    // Escape string
    $nama_pelanggan = escape_string($nama_pelanggan);
    $alamat = escape_string($alamat);
    $nomor_telepon = escape_string($nomor_telepon);
    
    // Update pelanggan
    $update_query = "UPDATE pelanggan 
                     SET NamaPelanggan = '$nama_pelanggan', 
                         Alamat = '$alamat', 
                         NomorTelepon = '$nomor_telepon' 
                     WHERE PelangganID = $pelanggan_id";
    
    if (execute_query($update_query)) {
        set_flash_message('success', "Pelanggan '$nama_pelanggan' berhasil diupdate!");
        header("Location: index.php");
    } else {
        set_flash_message('error', 'Gagal mengupdate pelanggan!');
        header("Location: index.php");
    }
    exit();
}

// ==================== HAPUS PELANGGAN ====================
elseif ($action === 'hapus') {
    // Cek ID
    if (!isset($_POST['id'])) {
        set_flash_message('error', 'ID pelanggan tidak ditemukan!');
        header("Location: index.php");
        exit();
    }

    $id = (int)$_POST['id'];

    // Ambil data pelanggan
    $pelanggan = fetch_single("SELECT NamaPelanggan FROM pelanggan WHERE PelangganID = $id");

    if (!$pelanggan) {
        set_flash_message('error', 'Pelanggan tidak ditemukan!');
        header("Location: index.php");
        exit();
    }

    // Hapus pelanggan (otomatis menghapus penjualan dan detailpenjualan terkait)
    $delete_query = "DELETE FROM pelanggan WHERE PelangganID = $id";

    if (execute_query($delete_query)) {
        set_flash_message('success', "Pelanggan '{$pelanggan['NamaPelanggan']}' berhasil dihapus!");
    } else {
        set_flash_message('error', 'Gagal menghapus pelanggan!');
    }

    header("Location: index.php");
    exit();
}

// Action tidak valid
else {
    header("Location: index.php");
    exit();
}
?>