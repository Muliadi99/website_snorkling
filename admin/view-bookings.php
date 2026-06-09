<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Koneksi database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Proses update status booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = clean_input($_POST['status']);
    
    $valid_status = ['pending', 'confirmed', 'completed', 'cancelled'];
    if (in_array($new_status, $valid_status)) {
        $query = "UPDATE bookings SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $new_status, $booking_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $update_success = true;
    }
}

// Proses konfirmasi pembayaran (langsung ke confirmed)
if (isset($_GET['confirm_payment'])) {
    $booking_id = intval($_GET['confirm_payment']);
    $query = "UPDATE bookings SET status = 'confirmed' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: view-bookings.php?success=1');
    exit();
}

// Proses selesaikan booking (completed)
if (isset($_GET['complete_booking'])) {
    $booking_id = intval($_GET['complete_booking']);
    $query = "UPDATE bookings SET status = 'completed' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: view-bookings.php?success=1');
    exit();
}

// Proses hapus booking
if (isset($_GET['delete'])) {
    $booking_id = intval($_GET['delete']);
    $query = "DELETE FROM bookings WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: view-bookings.php?deleted=1');
    exit();
}

// Filter dan pencarian
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Hitung total data untuk pagination
$count_query = "SELECT COUNT(*) as total FROM bookings WHERE 1=1";
if ($search) {
    $count_query .= " AND (name LIKE '%$search%' OR booking_id LIKE '%$search%' OR email LIKE '%$search%')";
}
if ($status_filter) {
    $count_query .= " AND status = '$status_filter'";
}
$count_result = mysqli_query($conn, $count_query);
$total_data = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_data / $limit);

// Query data dengan limit
$query = "SELECT * FROM bookings WHERE 1=1";
if ($search) {
    $query .= " AND (name LIKE '%$search%' OR booking_id LIKE '%$search%' OR email LIKE '%$search%')";
}
if ($status_filter) {
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY created_at DESC LIMIT $offset, $limit";
$bookings = mysqli_query($conn, $query);

// Ambil daftar file bukti transfer
$upload_dir = "../assets/uploads/";
$proof_files = [];
if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            if (preg_match('/_([A-Z0-9]+)_/', $file, $matches)) {
                $proof_files[$matches[1]] = $file;
            }
        }
    }
}

// Status badge style
function getStatusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="status-badge pending"><i class="fas fa-clock"></i> Pending</span>';
        case 'confirmed': return '<span class="status-badge confirmed"><i class="fas fa-check-circle"></i> Confirmed</span>';
        case 'completed': return '<span class="status-badge completed"><i class="fas fa-check-double"></i> Completed</span>';
        case 'cancelled': return '<span class="status-badge cancelled"><i class="fas fa-times-circle"></i> Cancelled</span>';
        default: return '<span class="status-badge">' . $status . '</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Semua Booking - Admin Lin Kim Guide</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; overflow-x: hidden; }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 12px;
            color: white;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        
        .mobile-menu-btn:hover { transform: scale(1.05); }
        
        /* Overlay untuk mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            backdrop-filter: blur(2px);
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            padding: 25px 20px;
            color: white;
            transition: all 0.3s;
            z-index: 999;
            overflow-y: auto;
        }
        
        @media (max-width: 768px) {
            .sidebar { left: -280px; }
            .sidebar.active { left: 0; }
            .mobile-menu-btn { display: flex; align-items: center; justify-content: center; }
            .sidebar-overlay.active { display: block; }
            .main-content { margin-left: 0 !important; padding: 70px 15px 20px !important; }
        }
        
        @media (min-width: 769px) {
            .sidebar { left: 0 !important; }
            .main-content { margin-left: 280px; }
        }
        
        .sidebar-header {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 25px;
        }
        
        .sidebar-header h2 {
            font-size: 22px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .sidebar-header p { font-size: 12px; color: #94a3b8; margin-top: 5px; }
        
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 18px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(239,68,68,0.15));
            color: #f59e0b;
        }
        .sidebar-menu i { width: 24px; }
        
        /* Main Content */
        .main-content { padding: 25px; transition: all 0.3s; }
        
        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 20px;
            padding: 15px 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        @media (min-width: 769px) {
            .top-bar { justify-content: space-between; }
            .top-bar h1 { display: block; }
        }
        
        .top-bar h1 { font-size: 20px; color: #1e293b; font-weight: 600; display: none; }
        
        .admin-info { display: flex; align-items: center; gap: 15px; }
        .admin-avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 6px 16px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .logout-btn:hover { background: #dc2626; transform: translateY(-2px); }
        
        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        .filter-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        
        .filter-group { flex: 1; min-width: 160px; }
        .filter-group label {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .filter-group input, .filter-group select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
        }
        
        .filter-group input:focus, .filter-group select:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
        }
        
        .btn-filter, .btn-reset {
            padding: 8px 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-size: 13px;
        }
        
        .btn-filter {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
        }
        
        .btn-filter:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(245,158,11,0.3); }
        
        .btn-reset {
            background: #e2e8f0;
            color: #1e293b;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-reset:hover { background: #cbd5e1; }
        
        /* Table Container */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        .table-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .table-header h2 { font-size: 16px; color: #1e293b; display: flex; align-items: center; gap: 8px; }
        .total-data { background: #f1f5f9; padding: 4px 10px; border-radius: 20px; font-size: 11px; color: #64748b; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; color: #1e293b; font-size: 12px; }
        td { font-size: 12px; }
        tr:hover td { background: #f8fafc; }
        
        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 600;
        }
        .status-badge.pending { background: #fef3c7; color: #d97706; }
        .status-badge.confirmed { background: #d1fae5; color: #059669; }
        .status-badge.completed { background: #dbeafe; color: #2563eb; }
        .status-badge.cancelled { background: #fee2e2; color: #dc2626; }
        
        /* Action Buttons */
        .action-buttons { display: flex; gap: 5px; flex-wrap: wrap; }
        .btn-icon {
            padding: 4px 10px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 10px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-proof { background: #3b82f6; color: white; }
        .btn-proof:hover { background: #2563eb; transform: translateY(-2px); }
        .btn-confirm { background: #10b981; color: white; }
        .btn-confirm:hover { background: #059669; transform: translateY(-2px); }
        .btn-complete { background: #f59e0b; color: white; }
        .btn-complete:hover { background: #ea580c; transform: translateY(-2px); }
        .btn-delete { background: #ef4444; color: white; }
        .btn-delete:hover { background: #dc2626; transform: translateY(-2px); }
        
        /* Pagination */
        .pagination {
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .pagination-info { font-size: 11px; color: #64748b; }
        
        .pagination-links { display: flex; gap: 5px; flex-wrap: wrap; }
        
        .pagination-links a, .pagination-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s;
            background: #f1f5f9;
            color: #1e293b;
        }
        
        .pagination-links a:hover {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
        }
        
        .pagination-links .active {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 25px;
            max-width: 450px;
            width: 90%;
            text-align: center;
        }
        
        .modal-content img {
            max-width: 100%;
            border-radius: 12px;
            margin-top: 15px;
        }
        
        .modal-close {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: 600;
        }
        
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-state i { font-size: 50px; color: #cbd5e1; margin-bottom: 10px; }
        .empty-state p { color: #64748b; font-size: 13px; }
        
        @media (max-width: 480px) {
            .filter-group { min-width: 100%; }
            .filter-form { flex-direction: column; }
            .table-header { flex-direction: column; align-items: flex-start; }
            .pagination { flex-direction: column; text-align: center; }
            .pagination-links { justify-content: center; }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Overlay untuk mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>🏝️ LKG Admin</h2>
            <p>Panel Manajemen</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a></li>
            <li><a href="view-bookings.php" class="active"><i class="fas fa-book"></i> <span>Semua Booking</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>
    
    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <h1><i class="fas fa-book"></i> Semua Booking</h1>
            <div class="admin-info">
                <div class="admin-avatar"><i class="fas fa-user"></i></div>
                <span><?= $_SESSION['admin_username'] ?></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <?php if (isset($_GET['success']) || isset($update_success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Status booking berhasil diupdate!</div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success"><i class="fas fa-trash-alt"></i> Booking berhasil dihapus!</div>
        <?php endif; ?>
        
        <!-- Filter Card -->
        <div class="filter-card">
            <form method="GET" class="filter-form">
                <div class="filter-group">
                    <label><i class="fas fa-search"></i> Cari</label>
                    <input type="text" name="search" placeholder="Nama / ID / Email" value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-filter"></i> Status</label>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= $status_filter == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="confirmed" <?= $status_filter == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                        <option value="completed" <?= $status_filter == 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $status_filter == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Filter</button>
                </div>
                <div class="filter-group">
                    <label>&nbsp;</label>
                    <a href="view-bookings.php" class="btn-reset"><i class="fas fa-sync-alt"></i> Reset</a>
                </div>
            </form>
        </div>
        
        <!-- Table Container -->
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list-ul"></i> Daftar Booking</h2>
                <div class="total-data">Total: <?= $total_data ?> booking</div>
            </div>
            
            <?php if (mysqli_num_rows($bookings) > 0): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID Booking</th>
                            <th>Nama / Kontak</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($bookings)): ?>
                        <tr>
                            <td><strong><?= $row['booking_id'] ?></strong></td>
                            <td>
                                <?= $row['name'] ?><br>
                                <small style="color: #64748b;"><i class="fas fa-envelope"></i> <?= $row['email'] ?></small><br>
                                <small style="color: #64748b;"><i class="fab fa-whatsapp"></i> <?= $row['phone'] ?></small>
                            </td>
                            <td><?= $row['service'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                            <td><strong>Rp <?= number_format($row['price'], 0, ',', '.') ?></strong></td>
                            <td>
                                <?php if (isset($proof_files[$row['booking_id']])): ?>
                                    <button class="btn-icon btn-proof" onclick="showProof('<?= $proof_files[$row['booking_id']] ?>')">
                                        <i class="fas fa-image"></i> Lihat
                                    </button>
                                <?php else: ?>
                                    <span style="color: #94a3b8;">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= getStatusBadge($row['status']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <a href="?confirm_payment=<?= $row['id'] ?>" class="btn-icon btn-confirm" onclick="return confirm('Konfirmasi pembayaran booking ini?')">
                                            <i class="fas fa-check-circle"></i> Confirm
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($row['status'] == 'confirmed'): ?>
                                        <a href="?complete_booking=<?= $row['id'] ?>" class="btn-icon btn-complete" onclick="return confirm('Tandai booking ini sebagai selesai?')">
                                            <i class="fas fa-check-double"></i> Complete
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="?delete=<?= $row['id'] ?>" class="btn-icon btn-delete" onclick="return confirm('Yakin ingin menghapus booking ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- PAGINATION (untuk data lebih dari 5) -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <div class="pagination-info">
                    Menampilkan <?= $offset + 1 ?> - <?= min($offset + $limit, $total_data) ?> dari <?= $total_data ?> data
                </div>
                <div class="pagination-links">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    if ($start_page > 1) {
                        echo '<a href="?page=1&search=' . urlencode($search) . '&status=' . urlencode($status_filter) . '">1</a>';
                        if ($start_page > 2) echo '<span>...</span>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++) {
                        if ($i == $page) {
                            echo '<span class="active">' . $i . '</span>';
                        } else {
                            echo '<a href="?page=' . $i . '&search=' . urlencode($search) . '&status=' . urlencode($status_filter) . '">' . $i . '</a>';
                        }
                    }
                    
                    if ($end_page < $total_pages) {
                        if ($end_page < $total_pages - 1) echo '<span>...</span>';
                        echo '<a href="?page=' . $total_pages . '&search=' . urlencode($search) . '&status=' . urlencode($status_filter) . '">' . $total_pages . '</a>';
                    }
                    ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada booking</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal Bukti Transfer -->
    <div id="proofModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-image"></i> Bukti Transfer</h3>
            <img id="proofImage" src="" alt="Bukti Transfer">
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i> Tutup</button>
        </div>
    </div>
    
    <script>
        function showProof(filename) {
            var modal = document.getElementById('proofModal');
            var img = document.getElementById('proofImage');
            img.src = '../assets/uploads/' + filename;
            modal.style.display = 'flex';
        }
        
        function closeModal() {
            var modal = document.getElementById('proofModal');
            modal.style.display = 'none';
        }
        
        window.onclick = function(event) {
            var modal = document.getElementById('proofModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // MOBILE MENU TOGGLE
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        }
        
        function closeSidebar() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleSidebar);
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }
        
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>
</body>
</html>