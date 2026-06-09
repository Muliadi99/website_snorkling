<?php
// ============================================
// LIN KIM GUIDE - PROSES BOOKING
// ============================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'includes/config.php';

// Fungsi clean input jika belum ada
if (!function_exists('clean_input')) {
    function clean_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: booking.php');
    exit();
}

// Ambil data dari form
$booking_id = clean_input($_POST['booking_id'] ?? '');
$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$service_key = clean_input($_POST['service'] ?? '');
$destination = clean_input($_POST['destination'] ?? '');
$date = clean_input($_POST['date'] ?? '');
$participants = intval($_POST['participants'] ?? 1);
$price = intval($_POST['price'] ?? 0);
$message = clean_input($_POST['message'] ?? '');

// Daftar layanan untuk mapping nama
$service_names = [
    'speedboat' => 'Speedboat Carter',
    'snorkeling' => 'Snorkeling Trip',
    'trekking-rinjani' => 'Trekking Rinjani',
    'airport-pickup' => 'Airport Pickup',
    'tour-sasak' => 'Sasak Tour',
    'tour-pink-beach' => 'Pink Beach Tour',
    'tour-senaru-sembalun' => 'Senaru & Sembalun Tour'
];

$service_display = $service_names[$service_key] ?? ucfirst($service_key);

// Validasi data
$errors = [];

if (empty($name)) $errors[] = "Nama lengkap harus diisi";
if (empty($email)) $errors[] = "Email harus diisi";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid";
if (empty($phone)) $errors[] = "Nomor telepon harus diisi";
if (empty($service_key)) $errors[] = "Layanan harus dipilih";
if (empty($destination)) $errors[] = "Destinasi harus dipilih";
if (empty($date)) $errors[] = "Tanggal booking harus diisi";
if ($participants < 1) $errors[] = "Jumlah peserta minimal 1 orang";

// Jika ada error, simpan ke session dan redirect
if (!empty($errors)) {
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['booking_data'] = $_POST;
    header('Location: booking.php');
    exit();
}

// Simpan ke database
$booking_saved = false;

// Buat tabel bookings jika belum ada
$create_table = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(50) NOT NULL,
    destination VARCHAR(100),
    date DATE NOT NULL,
    participants INT DEFAULT 1,
    price INT NOT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $create_table)) {
    // Simpan data booking
    $query = "INSERT INTO bookings (booking_id, name, email, phone, service, destination, date, participants, price, message, status) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssssssiis", $booking_id, $name, $email, $phone, $service_display, $destination, $date, $participants, $price, $message);
    
    if (mysqli_stmt_execute($stmt)) {
        $booking_saved = true;
    }
    mysqli_stmt_close($stmt);
}

// Simpan data booking ke session untuk ditampilkan di halaman sukses
$_SESSION['booking_success'] = [
    'booking_id' => $booking_id,
    'name' => $name,
    'service' => $service_display,
    'destination' => $destination,
    'date' => date('d F Y', strtotime($date)),
    'participants' => $participants,
    'price' => $price,
    'phone' => $phone
];

// Redirect ke halaman sukses
header('Location: booking-success.php');
exit();
?>