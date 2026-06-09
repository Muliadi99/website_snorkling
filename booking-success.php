<?php
// ============================================
// LIN KIM GUIDE - HALAMAN SUKSES BOOKING
// UI/UX KEREN | COUNTDOWN 30 DETIK
// ============================================

session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Ambil data booking dari session
$booking = $_SESSION['booking_success'] ?? null;

// Jika tidak ada data booking, redirect ke halaman booking
if (!$booking) {
    header('Location: booking.php');
    exit();
}

// Proses upload bukti transfer
$upload_success = false;
$upload_error = '';
$uploaded_file_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['proof_image'])) {
    $target_dir = "assets/uploads/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . $booking['booking_id'] . '_' . basename($_FILES["proof_image"]["name"]);
    $target_file = $target_dir . $file_name;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $max_size = 2 * 1024 * 1024;
    
    if ($_FILES["proof_image"]["size"] > $max_size) {
        $upload_error = "File terlalu besar. Maksimal 2MB.";
    } elseif (!in_array($image_file_type, $allowed_types)) {
        $upload_error = "Format file tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.";
    } elseif (move_uploaded_file($_FILES["proof_image"]["tmp_name"], $target_file)) {
        $upload_success = true;
        $uploaded_file_name = $file_name;
        $_SESSION['uploaded_file'] = $file_name;
        $_SESSION['proof_uploaded'] = true;
    } else {
        $upload_error = "Gagal mengupload file. Silakan coba lagi.";
    }
}

$payment_method = isset($_GET['payment']) ? clean_input($_GET['payment']) : '';

// Data bank
$banks = [
    'bca' => [
        'name' => 'BCA',
        'account_name' => 'PT Lin Kim Wisata',
        'account_number' => '1234567890',
        'icon' => '🏦',
        'color' => '#0055A4'
    ],
    'mandiri' => [
        'name' => 'Mandiri',
        'account_name' => 'PT Lin Kim Wisata',
        'account_number' => '0987654321',
        'icon' => '🏦',
        'color' => '#FFC000'
    ],
    'bri' => [
        'name' => 'BRI',
        'account_name' => 'PT Lin Kim Wisata',
        'account_number' => '5678901234',
        'icon' => '🏦',
        'color' => '#004B87'
    ]
];

// WhatsApp message
$cash_wa_message = "Halo Lin Kim Guide,%0A%0A"
    . "Saya *" . urlencode($booking['name']) . "* ingin mengkonfirmasi booking saya:%0A%0A"
    . "📌 *Kode Booking:* " . $booking['booking_id'] . "%0A"
    . "📅 *Layanan:* " . urlencode($booking['service']) . "%0A"
    . "📍 *Destinasi:* " . urlencode($booking['destination']) . "%0A"
    . "📆 *Tanggal:* " . urlencode($booking['date']) . "%0A"
    . "👥 *Jumlah Peserta:* " . $booking['participants'] . " orang%0A"
    . "💰 *Total Harga:* Rp " . urlencode(number_format($booking['price'], 0, ',', '.')) . "%0A%0A"
    . "Saya memilih pembayaran *CASH (Bayar di Tempat)*.%0A"
    . "Mohon konfirmasi booking saya. Terima kasih.";

$transfer_wa_message = "Halo Lin Kim Guide,%0A%0A"
    . "Saya *" . urlencode($booking['name']) . "* telah melakukan pembayaran untuk booking saya:%0A%0A"
    . "📌 *Kode Booking:* " . $booking['booking_id'] . "%0A"
    . "📅 *Layanan:* " . urlencode($booking['service']) . "%0A"
    . "📍 *Destinasi:* " . urlencode($booking['destination']) . "%0A"
    . "📆 *Tanggal:* " . urlencode($booking['date']) . "%0A"
    . "👥 *Jumlah Peserta:* " . $booking['participants'] . " orang%0A"
    . "💰 *Total Harga:* Rp " . urlencode(number_format($booking['price'], 0, ',', '.')) . "%0A%0A"
    . "✅ *Bukti transfer sudah saya upload.*%0A"
    . "Mohon segera dikonfirmasi. Terima kasih.";
?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    .success-hero {
        background: linear-gradient(135deg, #0f172a 0%, #065f46 50%, #0f172a 100%);
        padding: 50px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .success-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        animation: pulse 8s ease infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.3; }
    }
    
    .success-hero h1 {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 15px;
        background: linear-gradient(135deg, #ffffff, #a7f3d0);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        position: relative;
        z-index: 1;
    }
    
    .success-hero p {
        font-size: 16px;
        color: #cbd5e1;
        position: relative;
        z-index: 1;
    }
    
    .success-card, .payment-card {
        background: white;
        border-radius: 28px;
        padding: 40px;
        max-width: 850px;
        margin: 30px auto;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .success-card:hover, .payment-card:hover {
        transform: translateY(-5px);
    }
    
    .success-icon {
        font-size: 80px;
        color: #10b981;
        margin-bottom: 20px;
        animation: scaleIn 0.5s ease;
    }
    
    @keyframes scaleIn {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); opacity: 1; }
    }
    
    .booking-details {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 20px;
        padding: 25px;
        margin: 25px 0;
        text-align: left;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #1e293b;
    }
    
    .detail-value {
        color: #64748b;
    }
    
    .payment-options {
        display: flex;
        gap: 25px;
        justify-content: center;
        margin: 30px 0;
        flex-wrap: wrap;
    }
    
    .payment-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 35px;
        border-radius: 60px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        border: 2px solid #e2e8f0;
        background: white;
        color: #1e293b;
        font-size: 16px;
    }
    
    .payment-btn:hover {
        transform: translateY(-5px);
        border-color: #10b981;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .banks-container {
        margin: 30px 0;
    }
    
    .bank-card {
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        border-radius: 20px;
        padding: 20px 25px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        transition: all 0.3s;
        border: 1px solid #e2e8f0;
        cursor: pointer;
    }
    
    .bank-card:hover {
        transform: translateX(8px);
        border-color: #f59e0b;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .bank-info {
        flex: 1;
    }
    
    .bank-name {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .bank-account {
        font-size: 13px;
        color: #64748b;
    }
    
    .bank-account-number {
        font-size: 22px;
        font-weight: 800;
        color: #f59e0b;
        letter-spacing: 1px;
        font-family: monospace;
    }
    
    .copy-btn {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
    }
    
    .copy-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(245,158,11,0.3);
    }
    
    .upload-section {
        border: 2px dashed #cbd5e1;
        border-radius: 20px;
        padding: 30px;
        margin: 25px 0;
        text-align: center;
        background: #f8fafc;
        transition: all 0.3s;
    }
    
    .upload-section:hover {
        border-color: #f59e0b;
        background: #fefce8;
    }
    
    .upload-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #f1f5f9;
        padding: 14px 30px;
        border-radius: 60px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 500;
    }
    
    .upload-label:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }
    
    .upload-label i {
        font-size: 20px;
        color: #f59e0b;
    }
    
    #file-name {
        margin-top: 12px;
        font-size: 13px;
        color: #64748b;
    }
    
    .upload-btn {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 35px;
        border-radius: 60px;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        margin-top: 20px;
        transition: all 0.3s;
    }
    
    .upload-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(59,130,246,0.3);
    }
    
    .alert {
        padding: 14px 20px;
        border-radius: 14px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }
    
    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }
    
    .back-link {
        display: inline-block;
        margin-top: 20px;
        color: #f59e0b;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }
    
    .back-link:hover {
        color: #ea580c;
        transform: translateX(-3px);
    }
    
    .whatsapp-btn {
        background: linear-gradient(135deg, #25D366, #128C7E);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 35px;
        border-radius: 60px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 20px;
        transition: all 0.3s;
        font-size: 16px;
    }
    
    .whatsapp-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(37,211,102,0.4);
    }
    
    /* MODAL KEREN */
    .success-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.8);
        backdrop-filter: blur(5px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1001;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .success-modal-content {
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        border-radius: 32px;
        padding: 45px 35px;
        max-width: 480px;
        width: 90%;
        text-align: center;
        animation: slideUp 0.4s cubic-bezier(0.34, 1.2, 0.64, 1);
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    }
    
    @keyframes slideUp {
        from {
            transform: translateY(60px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .success-modal-content .check-icon {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        animation: bounceIn 0.5s ease;
    }
    
    @keyframes bounceIn {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); opacity: 1; }
    }
    
    .success-modal-content .check-icon i {
        font-size: 45px;
        color: white;
    }
    
    .success-modal-content h3 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 12px;
        color: #1e293b;
    }
    
    .success-modal-content p {
        color: #64748b;
        line-height: 1.6;
    }
    
    .countdown-wrapper {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        border-radius: 60px;
        padding: 15px;
        margin: 20px 0;
        display: inline-block;
        width: auto;
    }
    
    .countdown-number {
        font-size: 56px;
        font-weight: 800;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-family: monospace;
    }
    
    .countdown-label {
        font-size: 14px;
        color: #94a3b8;
    }
    
    .modal-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 25px;
        flex-wrap: wrap;
    }
    
    .btn-wa-modal {
        background: linear-gradient(135deg, #25D366, #128C7E);
        color: white;
        padding: 12px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }
    
    .btn-home-modal {
        background: #f1f5f9;
        color: #1e293b;
        padding: 12px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }
    
    .btn-wa-modal:hover, .btn-home-modal:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .toast-copied {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: #10b981;
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 500;
        z-index: 1000;
        animation: fadeOutUp 2.5s ease forwards;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    @keyframes fadeOutUp {
        0% { opacity: 1; transform: translateX(-50%) translateY(0); }
        70% { opacity: 1; }
        100% { opacity: 0; transform: translateX(-50%) translateY(-30px); visibility: hidden; }
    }
    
    @media (max-width: 768px) {
        .success-hero h1 { font-size: 28px; }
        .success-card, .payment-card { padding: 25px; margin: 20px; }
        .detail-row { flex-direction: column; gap: 5px; }
        .payment-options { flex-direction: column; align-items: center; }
        .bank-card { flex-direction: column; text-align: center; }
        .bank-info { text-align: center; }
        .success-modal-content { padding: 30px 25px; }
        .success-modal-content h3 { font-size: 24px; }
        .countdown-number { font-size: 44px; }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="success-hero">
    <div class="container">
        <h1>✅ <?= __('Booking Berhasil!', 'Booking Successful!') ?></h1>
        <p><?= __('Terima kasih telah melakukan booking melalui Lin Kim Guide', 'Thank you for booking through Lin Kim Guide') ?></p>
    </div>
</section>

<!-- ========== BOOKING DETAILS ========== -->
<div class="success-card">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    
    <h2><?= __('Booking Anda Telah Diterima!', 'Your Booking Has Been Received!') ?></h2>
    
    <div class="booking-details">
        <h3 style="margin-bottom: 15px;"><?= __('Detail Booking', 'Booking Details') ?></h3>
        <div class="detail-row"><span class="detail-label">Kode Booking :</span><span class="detail-value"><strong><?= htmlspecialchars($booking['booking_id']) ?></strong></span></div>
        <div class="detail-row"><span class="detail-label">Nama :</span><span class="detail-value"><?= htmlspecialchars($booking['name']) ?></span></div>
        <div class="detail-row"><span class="detail-label">Layanan :</span><span class="detail-value"><?= htmlspecialchars($booking['service']) ?></span></div>
        <div class="detail-row"><span class="detail-label">Destinasi :</span><span class="detail-value"><?= htmlspecialchars($booking['destination']) ?></span></div>
        <div class="detail-row"><span class="detail-label">Tanggal :</span><span class="detail-value"><?= htmlspecialchars($booking['date']) ?></span></div>
        <div class="detail-row"><span class="detail-label">Jumlah Peserta :</span><span class="detail-value"><?= htmlspecialchars($booking['participants']) ?> orang</span></div>
        <div class="detail-row" style="background: linear-gradient(135deg, #f59e0b, #ef4444); color: white; padding: 12px; border-radius: 12px; margin-top: 10px;">
            <span class="detail-label" style="color: white;">Total Harga :</span>
            <span class="detail-value" style="color: white;">Rp <?= number_format($booking['price'], 0, ',', '.') ?></span>
        </div>
    </div>
</div>

<!-- ========== PAYMENT SECTION ========== -->
<?php if (empty($payment_method)): ?>
<div class="payment-card">
    <h2><?= __('Pilih Metode Pembayaran', 'Choose Payment Method') ?></h2>
    <p><?= __('Silakan pilih metode pembayaran yang Anda inginkan', 'Please select your preferred payment method') ?></p>
    
    <div class="payment-options">
        <a href="?payment=cash" class="payment-btn">
            <i class="fas fa-money-bill-wave" style="font-size: 24px;"></i>
            <span><?= __('Cash (Bayar di Tempat)', 'Cash (Pay on Site)') ?></span>
        </a>
        <a href="?payment=transfer" class="payment-btn">
            <i class="fas fa-university" style="font-size: 24px;"></i>
            <span><?= __('Transfer Bank', 'Bank Transfer') ?></span>
        </a>
    </div>
</div>

<?php elseif ($payment_method == 'cash'): ?>
<div class="payment-card">
    <i class="fas fa-hand-holding-usd" style="font-size: 60px; color: #10b981; margin-bottom: 20px;"></i>
    <h2><?= __('Pembayaran Cash', 'Cash Payment') ?></h2>
    <p><?= __('Anda memilih pembayaran secara cash (bayar di tempat).', 'You have chosen cash payment (pay on site).') ?></p>
    <p><?= __('Silakan siapkan uang tunai sesuai total harga saat pertemuan dengan driver/guide.', 'Please prepare cash according to the total price when meeting the driver/guide.') ?></p>
    <a href="https://wa.me/<?= SITE_PHONE ?>?text=<?= $cash_wa_message ?>" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i> <?= __('Konfirmasi via WhatsApp', 'Confirm via WhatsApp') ?>
    </a>
    <div>
        <a href="index.php" class="back-link">← <?= __('Kembali ke Beranda', 'Back to Home') ?></a>
    </div>
</div>

<?php elseif ($payment_method == 'transfer'): ?>
<div class="payment-card">
    <i class="fas fa-university" style="font-size: 60px; color: #f59e0b; margin-bottom: 20px;"></i>
    <h2><?= __('Pembayaran Transfer Bank', 'Bank Transfer Payment') ?></h2>
    <p><?= __('Silakan transfer ke salah satu rekening berikut:', 'Please transfer to one of the following accounts:') ?></p>
    
    <div class="banks-container">
        <?php foreach ($banks as $key => $bank): ?>
        <div class="bank-card">
            <div class="bank-info">
                <div class="bank-name">
                    <span><?= $bank['icon'] ?></span> <?= $bank['name'] ?>
                </div>
                <div class="bank-account"><?= $bank['account_name'] ?></div>
                <div class="bank-account-number"><?= $bank['account_number'] ?></div>
            </div>
            <button class="copy-btn" onclick="copyToClipboard('<?= $bank['account_number'] ?>', this)">
                <i class="fas fa-copy"></i> Salin No. Rekening
            </button>
        </div>
        <?php endforeach; ?>
    </div>
    
    <p><strong>💰 Total Pembayaran: Rp <?= number_format($booking['price'], 0, ',', '.') ?></strong></p>
    <p><strong>📌 Kode Booking: <?= $booking['booking_id'] ?></strong></p>
    
    <div class="upload-section">
        <h3>📷 Upload Bukti Transfer</h3>
        <p>Upload bukti transfer Anda untuk mempercepat konfirmasi</p>
        
        <?php if ($upload_error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?= $upload_error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <input type="file" name="proof_image" id="proof_image" accept="image/*" style="display: none;" onchange="updateFileName()">
            <label for="proof_image" class="upload-label">
                <i class="fas fa-cloud-upload-alt"></i> Pilih File Bukti Transfer
            </label>
            <div id="file-name"></div>
            <button type="submit" class="upload-btn">
                <i class="fas fa-upload"></i> Upload Bukti
            </button>
        </form>
    </div>
    
    <div>
        <a href="?payment=transfer" class="back-link">← <?= __('Kembali', 'Back') ?></a>
    </div>
</div>

<!-- Modal Sukses Upload dengan Countdown 30 Detik -->
<?php if ($upload_success): ?>
<div id="successModal" class="success-modal">
    <div class="success-modal-content">
        <div class="check-icon">
            <i class="fas fa-check"></i>
        </div>
        <h3>✅ Bukti Transfer Berhasil!</h3>
        <p>Terima kasih, bukti transfer Anda telah kami terima.</p>
        <p>Anda akan dialihkan ke halaman utama dalam</p>
        <div class="countdown-wrapper">
            <span class="countdown-number" id="countdown">30</span>
            <span class="countdown-label">detik</span>
        </div>
        <div class="modal-buttons">
            <a href="https://wa.me/<?= SITE_PHONE ?>?text=<?= $transfer_wa_message ?>" class="btn-wa-modal" target="_blank">
                <i class="fab fa-whatsapp"></i> Konfirmasi via WA
            </a>
            <a href="index.php" class="btn-home-modal">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
        </div>
    </div>
</div>

<script>
    // COUNTDOWN 30 DETIK
    let countdown = 30;
    const countdownElement = document.getElementById('countdown');
    
    const interval = setInterval(function() {
        countdown--;
        countdownElement.textContent = countdown;
        
        // Animasi perubahan angka
        countdownElement.style.transform = 'scale(1.2)';
        setTimeout(() => {
            countdownElement.style.transform = 'scale(1)';
        }, 200);
        
        if (countdown <= 0) {
            clearInterval(interval);
            window.location.href = 'index.php?payment_success=1';
        }
    }, 1000);
    
    // Tutup modal jika klik di luar
    document.getElementById('successModal').addEventListener('click', function(e) {
        if (e.target === this) {
            clearInterval(interval);
            window.location.href = 'index.php?payment_success=1';
        }
    });
</script>
<?php endif; ?>

<script>
function updateFileName() {
    var input = document.getElementById('proof_image');
    if (input.files && input.files[0]) {
        var fileName = input.files[0].name;
        document.getElementById('file-name').innerHTML = '<i class="fas fa-file-image"></i> ' + fileName;
    }
}

function copyToClipboard(text, button) {
    navigator.clipboard.writeText(text).then(function() {
        var toast = document.createElement('div');
        toast.className = 'toast-copied';
        toast.innerHTML = '<i class="fas fa-check-circle"></i> Nomor rekening disalin!';
        document.body.appendChild(toast);
        
        var originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
        setTimeout(function() {
            button.innerHTML = originalText;
        }, 2000);
        
        setTimeout(function() {
            toast.remove();
        }, 2500);
    }).catch(function(err) {
        alert('Gagal menyalin nomor rekening');
    });
}
</script>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>