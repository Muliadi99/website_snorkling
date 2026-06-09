<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Koneksi ke database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Proses update status manual dari form (untuk admin)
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

// Ambil statistik
$stats = [];

$query = "SELECT COUNT(*) as total FROM bookings";
$result = mysqli_query($conn, $query);
$stats['total_booking'] = mysqli_fetch_assoc($result)['total'];

$query = "SELECT COUNT(*) as total FROM bookings WHERE DATE(created_at) = CURDATE()";
$result = mysqli_query($conn, $query);
$stats['today_booking'] = mysqli_fetch_assoc($result)['total'];

$query = "SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'";
$result = mysqli_query($conn, $query);
$stats['pending_booking'] = mysqli_fetch_assoc($result)['total'];

$query = "SELECT SUM(price) as total FROM bookings WHERE status = 'completed'";
$result = mysqli_query($conn, $query);
$stats['total_revenue'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// Data untuk grafik
$monthly_revenue = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    
    $query = "SELECT SUM(price) as revenue, COUNT(*) as total FROM bookings 
              WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month' AND status = 'completed'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    
    $monthly_revenue[] = [
        'month' => $month_name,
        'revenue' => $data['revenue'] ?? 0
    ];
}

$status_query = "SELECT status, COUNT(*) as total FROM bookings GROUP BY status";
$status_result = mysqli_query($conn, $status_query);
$status_data = [];
while ($row = mysqli_fetch_assoc($status_result)) {
    $status_data[$row['status']] = $row['total'];
}

$query = "SELECT * FROM bookings ORDER BY created_at DESC LIMIT 10";
$recent_bookings = mysqli_query($conn, $query);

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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard Admin - Lin Kim Guide</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }
        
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
        
        .mobile-menu-btn:hover {
            transform: scale(1.05);
        }
        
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
        
        /* Mobile sidebar state */
        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
            }
            .sidebar.active {
                left: 0;
            }
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .sidebar-overlay.active {
                display: block;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 70px 15px 20px !important;
            }
        }
        
        @media (min-width: 769px) {
            .sidebar {
                left: 0 !important;
            }
            .main-content {
                margin-left: 280px;
            }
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
        
        .sidebar-header p {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 5px;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 10px;
        }
        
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
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(239,68,68,0.15));
            color: #f59e0b;
        }
        
        .sidebar-menu i {
            width: 24px;
            font-size: 18px;
        }
        
        /* Main Content */
        .main-content {
            padding: 25px;
            transition: all 0.3s;
        }
        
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
        
        @media (max-width: 768px) {
            .top-bar {
                justify-content: flex-end;
            }
        }
        
        .top-bar h1 {
            font-size: 20px;
            color: #1e293b;
            font-weight: 600;
            display: none;
        }
        
        @media (min-width: 769px) {
            .top-bar {
                justify-content: space-between;
            }
            .top-bar h1 {
                display: block;
            }
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-name {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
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
        
        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }
        
        .stat-info h3 {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 5px;
        }
        
        .stat-info .number {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            background: #fef3c7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-icon i {
            font-size: 22px;
            color: #f59e0b;
        }
        
        .charts-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        @media (min-width: 992px) {
            .charts-row {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        .chart-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        .chart-card h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .chart-card h3 i {
            color: #f59e0b;
        }
        
        .chart-container {
            position: relative;
            height: 250px;
        }
        
        .table-container {
            background: white;
            border-radius: 16px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        .table-container h2 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        th, td {
            padding: 10px 8px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
        }
        
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #1e293b;
        }
        
        .status-pending, .status-confirmed, .status-completed, .status-cancelled {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            display: inline-block;
        }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-confirmed { background: #d1fae5; color: #059669; }
        .status-completed { background: #dbeafe; color: #2563eb; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }
        
        .btn-proof {
            background: #3b82f6;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 10px;
            display: inline-block;
        }
        
        .status-select {
            padding: 4px 8px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            font-size: 11px;
            background: white;
            cursor: pointer;
        }
        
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
        
        .close-modal {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: 600;
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            .stat-card {
                padding: 12px;
            }
            .stat-info .number {
                font-size: 18px;
            }
            .stat-icon {
                width: 35px;
                height: 35px;
            }
            .stat-icon i {
                font-size: 16px;
            }
            .chart-container {
                height: 200px;
            }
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
            <li><a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a></li>
            <li><a href="view-bookings.php"><i class="fas fa-book"></i> <span>Semua Booking</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>
    
    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <div class="admin-info">
                <div class="admin-name">
                    <div class="admin-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span><?= $_SESSION['admin_username'] ?></span>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <?php if (isset($update_success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> Status booking berhasil diupdate!
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Booking</h3>
                    <div class="number"><?= $stats['total_booking'] ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Booking Hari Ini</h3>
                    <div class="number"><?= $stats['today_booking'] ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Pending</h3>
                    <div class="number"><?= $stats['pending_booking'] ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Pendapatan</h3>
                    <div class="number">Rp <?= number_format($stats['total_revenue'], 0, ',', '.') ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
        
        <div class="charts-row">
            <div class="chart-card">
                <h3><i class="fas fa-chart-line"></i> Pendapatan per Bulan</h3>
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <h3><i class="fas fa-chart-bar"></i> Status Booking</h3>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="table-container">
            <h2><i class="fas fa-clock"></i> Booking Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID Booking</th>
                        <th>Nama</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recent_bookings)): ?>
                    <tr>
                        <td><?= $row['booking_id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['service'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                        <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                        <td>
                            <?php if (isset($proof_files[$row['booking_id']])): ?>
                                <a href="#" class="btn-proof" onclick="showProof('<?= $proof_files[$row['booking_id']] ?>')">
                                    <i class="fas fa-image"></i> Lihat
                                </a>
                            <?php else: ?>
                                <span style="color: #94a3b8;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
                        </td>
                        <td>
                            <form method="POST" style="display: inline-block;">
                                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                <select name="status" onchange="this.form.submit()" class="status-select">
                                    <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="confirmed" <?= $row['status'] == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                    <option value="completed" <?= $row['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= $row['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($recent_bookings) == 0): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Belum ada booking</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div id="proofModal" class="modal">
        <div class="modal-content">
            <h3>📷 Bukti Transfer</h3>
            <img id="proofImage" src="" alt="Bukti Transfer">
            <br>
            <button class="close-modal" onclick="closeModal()">Tutup</button>
        </div>
    </div>
    
    <script>
        // Chart Pendapatan
        const revenueData = <?php echo json_encode($monthly_revenue); ?>;
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(item => item.month),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: revenueData.map(item => item.revenue),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp ' + context.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
        
        // Chart Status
        const statusData = <?php echo json_encode($status_data); ?>;
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [
                        statusData['pending'] || 0,
                        statusData['confirmed'] || 0,
                        statusData['completed'] || 0,
                        statusData['cancelled'] || 0
                    ],
                    backgroundColor: ['#f59e0b', '#10b981', '#3b82f6', '#ef4444'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
        
        // Modal functions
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
        
        // Tutup sidebar saat resize ke desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>
</body>
</html>