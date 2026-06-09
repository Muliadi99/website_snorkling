<?php
session_start();
require_once '../includes/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$booking_id = isset($_GET['id']) ? clean_input($_GET['id']) : '';
$status = isset($_GET['status']) ? clean_input($_GET['status']) : '';

if ($booking_id && $status) {
    $valid_status = ['pending', 'confirmed', 'completed', 'cancelled'];
    if (in_array($status, $valid_status)) {
        $query = "UPDATE bookings SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $status, $booking_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header('Location: view-bookings.php');
exit();
?>