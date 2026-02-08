<?php
/**
 * File Process User
 * Memproses edit dan delete user
 */

require_once __DIR__ . '/../includes/session.php';

// Hanya admin yang bisa akses
require_admin();

// Cek action
if (!isset($_POST['action'])) {
    header("Location: manage_users.php");
    exit();
}

$action = $_POST['action'];

// ==================== EDIT USER ====================
if ($action === 'edit') {
    $user_id = (int)$_POST['user_id'];
    $username = clean_input($_POST['username']);
    $role = clean_input($_POST['role']);
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    
    // Validasi
    if (empty($username) || empty($role)) {
        set_flash_message('error', 'Username dan role harus diisi!');
        header("Location: manage_users.php");
        exit();
    }
    
    // Cek apakah user mencoba edit dirinya sendiri
    if ($user_id == get_user_id()) {
        set_flash_message('error', 'Anda tidak dapat mengedit akun Anda sendiri!');
        header("Location: manage_users.php");
        exit();
    }
    
    // Validasi role
    if (!in_array($role, ['admin', 'petugas'])) {
        set_flash_message('error', 'Role tidak valid!');
        header("Location: manage_users.php");
        exit();
    }
    
    // Escape string
    $username = escape_string($username);
    $role = escape_string($role);
    
    // Cek username duplicate (kecuali username sendiri)
    $check_query = "SELECT id FROM users WHERE username = '$username' AND id != $user_id LIMIT 1";
    $check_result = execute_query($check_query);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        set_flash_message('error', 'Username sudah digunakan oleh user lain!');
        header("Location: manage_users.php");
        exit();
    }
    
    // Update user
    if (!empty($new_password)) {
        // Jika password diubah
        if (strlen($new_password) < 6) {
            set_flash_message('error', 'Password minimal 6 karakter!');
            header("Location: manage_users.php");
            exit();
        }
        
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET username = '$username', password = '$hashed_password', role = '$role' WHERE id = $user_id";
    } else {
        // Jika password tidak diubah
        $update_query = "UPDATE users SET username = '$username', role = '$role' WHERE id = $user_id";
    }
    
    if (execute_query($update_query)) {
        set_flash_message('success', "User '$username' berhasil diupdate!");
    } else {
        set_flash_message('error', 'Gagal mengupdate user!');
    }
    
    header("Location: manage_users.php");
    exit();
}

// ==================== DELETE USER ====================
elseif ($action === 'delete') {
    $user_id = (int)$_POST['user_id'];
    
    // Cek apakah user mencoba hapus dirinya sendiri
    if ($user_id == get_user_id()) {
        set_flash_message('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        header("Location: manage_users.php");
        exit();
    }
    
    // Ambil username untuk pesan
    $user_data = fetch_single("SELECT username FROM users WHERE id = $user_id");
    
    if (!$user_data) {
        set_flash_message('error', 'User tidak ditemukan!');
        header("Location: manage_users.php");
        exit();
    }
    
    // Cek apakah user memiliki transaksi
    $has_transaction = count_rows("SELECT PenjualanID FROM penjualan WHERE userID = $user_id LIMIT 1");
    
    if ($has_transaction > 0) {
        set_flash_message('error', "User '{$user_data['username']}' tidak dapat dihapus karena memiliki riwayat transaksi!");
        header("Location: manage_users.php");
        exit();
    }
    
    // Hapus user
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    
    if (execute_query($delete_query)) {
        set_flash_message('success', "User '{$user_data['username']}' berhasil dihapus!");
    } else {
        set_flash_message('error', 'Gagal menghapus user!');
    }
    
    header("Location: manage_users.php");
    exit();
}

// Action tidak valid
else {
    header("Location: manage_users.php");
    exit();
}
?>