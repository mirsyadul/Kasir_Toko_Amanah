<?php
/**
 * File Process Authentication
 * Memproses login dan registrasi user
 */

session_start();
require_once __DIR__ . '/../config/database.php';

// Cek apakah ada action
if (!isset($_POST['action'])) {
    header("Location: login.php");
    exit();
}

$action = $_POST['action'];

// ==================== PROSES LOGIN ====================
if ($action === 'login') {
    // Ambil data dari form
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    
    // Validasi input tidak kosong
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan password harus diisi!";
        header("Location: login.php");
        exit();
    }
    
    // Escape string untuk mencegah SQL Injection
    $username = escape_string($username);
    
    // Query cek user
    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = execute_query($query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Login berhasil - set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            // Redirect ke dashboard
            header("Location: /kasir_toko_amanah/pages/dashboard.php");
            exit();
        } else {
            // Password salah
            $_SESSION['error'] = "Username atau password salah!";
            header("Location: login.php");
            exit();
        }
    } else {
        // User tidak ditemukan
        $_SESSION['error'] = "Username atau password salah!";
        header("Location: login.php");
        exit();
    }
}

// ==================== PROSES REGISTRASI ====================
elseif ($action === 'register') {
    // Cek apakah user yang melakukan registrasi adalah admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        $_SESSION['error'] = "Akses ditolak! Hanya admin yang bisa registrasi user.";
        header("Location: /kasir_toko_amanah/pages/dashboard.php");
        exit();
    }
    
    // Ambil data dari form
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = clean_input($_POST['role']);
    
    // Validasi input tidak kosong
    if (empty($username) || empty($password) || empty($confirm_password) || empty($role)) {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Semua field harus diisi!";
        header("Location: register.php");
        exit();
    }
    
    // Validasi panjang username
    if (strlen($username) < 4) {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Username minimal 4 karakter!";
        header("Location: register.php");
        exit();
    }
    
    // Validasi panjang password
    if (strlen($password) < 6) {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Password minimal 6 karakter!";
        header("Location: register.php");
        exit();
    }
    
    // Validasi password match
    if ($password !== $confirm_password) {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Password dan Konfirmasi Password tidak sama!";
        header("Location: register.php");
        exit();
    }
    
    // Validasi role
    if (!in_array($role, ['admin', 'petugas'])) {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Role tidak valid!";
        header("Location: register.php");
        exit();
    }
    
    // Escape string
    $username = escape_string($username);
    $role = escape_string($role);
    
    // Cek apakah username sudah ada
    $check_query = "SELECT id FROM users WHERE username = '$username' LIMIT 1";
    $check_result = execute_query($check_query);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Username sudah digunakan!";
        header("Location: register.php");
        exit();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user baru
    $insert_query = "INSERT INTO users (username, password, role, created_at) 
                     VALUES ('$username', '$hashed_password', '$role', NOW())";
    
    if (execute_query($insert_query)) {
        $_SESSION['flash_type'] = 'success';
        $_SESSION['flash_message'] = "User '$username' berhasil ditambahkan!";
        header("Location: /kasir_toko_amanah/admin/manage_users.php");
        exit();
    } else {
        $_SESSION['flash_type'] = 'error';
        $_SESSION['flash_message'] = "Gagal menambahkan user. Silakan coba lagi.";
        header("Location: register.php");
        exit();
    }
}

// Jika action tidak valid
else {
    header("Location: login.php");
    exit();
}
?>