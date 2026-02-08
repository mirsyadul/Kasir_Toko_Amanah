<?php
/**
 * File Konfigurasi Database
 * Aplikasi Kasir Toko Amanah
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');     // Host database
define('DB_USER', 'root');          // Username database
define('DB_PASS', '');              // Password database (kosongkan jika tidak ada password)
define('DB_NAME', 'kasir_toko_amanah'); // Nama database

// Membuat koneksi ke database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($conn, "utf8");

/**
 * Fungsi untuk mencegah SQL Injection
 * @param string $data - Data yang akan di-escape
 * @return string - Data yang sudah aman
 */
function escape_string($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Fungsi untuk membersihkan input dari karakter berbahaya
 * @param string $data - Data yang akan dibersihkan
 * @return string - Data yang sudah bersih
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Fungsi untuk eksekusi query dengan error handling
 * @param string $query - Query SQL yang akan dijalankan
 * @return mixed - Hasil query atau false jika gagal
 */
function execute_query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        error_log("SQL Error: " . mysqli_error($conn));
        return false;
    }
    
    return $result;
}

/**
 * Fungsi untuk mengambil satu baris data
 * @param string $query - Query SQL
 * @return array|null - Array hasil atau null jika tidak ada data
 */
function fetch_single($query) {
    $result = execute_query($query);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

/**
 * Fungsi untuk mengambil semua baris data
 * @param string $query - Query SQL
 * @return array - Array hasil atau array kosong
 */
function fetch_all($query) {
    $result = execute_query($query);
    $data = array();
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    
    return $data;
}

/**
 * Fungsi untuk menghitung jumlah baris
 * @param string $query - Query SQL
 * @return int - Jumlah baris
 */
function count_rows($query) {
    $result = execute_query($query);
    if ($result) {
        return mysqli_num_rows($result);
    }
    return 0;
}

/**
 * Fungsi untuk mendapatkan ID terakhir yang di-insert
 * @return int - ID terakhir
 */
function get_last_id() {
    global $conn;
    return mysqli_insert_id($conn);
}

/**
 * Fungsi untuk menutup koneksi database
 */
function close_connection() {
    global $conn;
    if ($conn) {
        mysqli_close($conn);
    }
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');

?>