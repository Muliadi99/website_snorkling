<?php
// ============================================
// LIN KIM GUIDE - KONFIGURASI (HOSTING)
// ============================================

// Database setting - PASSWORD SUDAH DITEMUKAN
define('DB_HOST', 'localhost');
define('DB_USER', 'nama_db_sobat');
define('DB_PASS', 'Pass_db_sobat');  // ← PASSWORD YANG BENAR
define('DB_NAME', 'Nama_DB_sobat');

// Website setting
define('SITE_URL', 'https://limkinguide.com/');
define('SITE_NAME', 'Lin Kim Guide');
define('SITE_PHONE', '6285237213566');
define('WA_NUMBER', '6285237213566');
define('SITE_EMAIL', 'email sobat');
define('SITE_ADDRESS', 'Alamat Sobat');

// Social Media
define('SOCIAL_INSTAGRAM', 'https://instagram.com/linkimguide');
define('SOCIAL_FACEBOOK', 'https://facebook.com/linkimguide');
define('SOCIAL_TIKTOK', 'https://tiktok.com/@linkimguide');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>