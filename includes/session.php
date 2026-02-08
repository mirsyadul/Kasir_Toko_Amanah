<?php
/**
 * File Session Management
 * Mengelola session dan authentication
 */

// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database config
require_once __DIR__ . '/../config/database.php';

/**
 * Fungsi untuk cek apakah user sudah login
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Fungsi untuk cek apakah user adalah admin
 * @return bool
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Fungsi untuk cek apakah user adalah petugas
 * @return bool
 */
function is_petugas() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'petugas';
}

/**
 * Fungsi untuk redirect jika belum login
 */
function require_login() {
    if (!is_logged_in()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu!";
        header("Location: /kasir_toko_amanah/auth/login.php");
        exit();
    }
}

/**
 * Fungsi untuk redirect jika bukan admin
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        $_SESSION['error'] = "Akses ditolak! Anda tidak memiliki hak akses.";
        header("Location: /kasir_toko_amanah/pages/dashboard.php");
        exit();
    }
}

/**
 * Fungsi untuk set session login
 * @param array $user_data - Data user dari database
 */
function set_user_session($user_data) {
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['username'] = $user_data['username'];
    $_SESSION['role'] = $user_data['role'];
    $_SESSION['login_time'] = time();
}

/**
 * Fungsi untuk destroy session (logout)
 */
function destroy_user_session() {
    session_unset();
    session_destroy();
}

/**
 * Fungsi untuk mendapatkan nama user yang login
 * @return string
 */
function get_username() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
}

/**
 * Fungsi untuk mendapatkan role user yang login
 * @return string
 */
function get_user_role() {
    return isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Guest';
}

/**
 * Fungsi untuk mendapatkan user ID yang login
 * @return int|null
 */
function get_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Fungsi untuk set flash message
 * @param string $type - success, error, warning, info
 * @param string $message - Pesan yang akan ditampilkan
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * Fungsi untuk menampilkan flash message
 * @return string HTML
 */
function display_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'];
        $message = $_SESSION['flash_message'];
        
        $alert_class = '';
        switch ($type) {
            case 'success':
                $alert_class = 'alert-success';
                break;
            case 'error':
                $alert_class = 'alert-danger';
                break;
            case 'warning':
                $alert_class = 'alert-warning';
                break;
            case 'info':
                $alert_class = 'alert-info';
                break;
            default:
                $alert_class = 'alert-info';
        }
        
        $html = '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
        $html .= htmlspecialchars($message);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $html .= '</div>';
        
        // Hapus flash message setelah ditampilkan
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        return $html;
    }
    
    return '';
}

/**
 * Fungsi untuk format tanggal Indonesia
 * @param string $date - Tanggal format Y-m-d
 * @return string
 */
function format_tanggal($date) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $split = explode('-', $date);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

/**
 * Fungsi untuk format rupiah
 * @param float $angka
 * @return string
 */
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Fungsi untuk validasi input tidak kosong
 * @param array $data - Array data yang akan divalidasi
 * @return bool
 */
function validate_not_empty($data) {
    foreach ($data as $value) {
        if (empty(trim($value))) {
            return false;
        }
    }
    return true;
}

?>