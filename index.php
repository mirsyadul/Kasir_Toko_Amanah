<?php
/**
 * Landing Page - Kasir Toko Amanah
 * Redirect ke login jika belum login, atau ke dashboard jika sudah login
 */

session_start();

// Cek apakah user sudah login
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    // Jika sudah login, redirect ke dashboard
    header("Location: /kasir_toko_amanah/pages/dashboard.php");
    exit();
} else {
    // Jika belum login, redirect ke halaman login
    header("Location: /kasir_toko_amanah/auth/login.php");
    exit();
}
?>