<?php
// ============================================
// LIN KIM GUIDE - HALAMAN BOOKING
// SEO OPTIMIZED | MOBILE FRIENDLY
// ============================================

require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Ambil parameter dari URL (jika datang dari halaman lain)
$selected_service = isset($_GET['service']) ? clean_input($_GET['service']) : '';
$selected_destination = isset($_GET['destination']) ? clean_input($_GET['destination']) : '';
$selected_package = isset($_GET['package']) ? clean_input($_GET['package']) : '';

// Daftar layanan untuk dropdown (tanpa private-boat)
$services = [
    'speedboat' => 'Speedboat Carter',
    'snorkeling' => 'Snorkeling Trip',
    'trekking-rinjani' => 'Trekking Rinjani',
    'airport-pickup' => 'Airport Pickup',
    'tour-sasak' => 'Sasak Tour',
    'tour-pink-beach' => 'Pink Beach Tour',
    'tour-senaru-sembalun' => 'Senaru & Sembalun Tour'
];

// Daftar destinasi berdasarkan layanan (UPDATE SNORKELING)
$destinations = [
    'speedboat' => ['Gili Trawangan', 'Gili Meno', 'Gili Air'],
    'snorkeling' => [
        'Sunset Trip + Snorkeling (Berangkat 16:00)',
        'Sunrise Trip + Snorkeling (Berangkat 06:00)',
        'Paket Lengkap Snorkeling + Cidomo + Fast Boat'
    ],
    'trekking-rinjani' => ['2 Hari 1 Malam', '3 Hari 2 Malam', '4 Hari 3 Malam'],
    'airport-pickup' => ['LOP → Senggigi', 'LOP → Mataram', 'LOP → Kuta Lombok', 'LOP → Bangsal', 'LOP → Teluk Kodek'],
    'tour-sasak' => ['Sasak Tour Full Package'],
    'tour-pink-beach' => ['One Day Tour Pantai Pink'],
    'tour-senaru-sembalun' => ['Tour Senaru & Sembalun']
];

// Harga dasar per layanan (UPDATE HARGA)
$base_prices = [
    'speedboat' => 1000000,      // UPDATE: Rp1.000.000
    'snorkeling' => 0,           // Harga per paket akan di-handle khusus
    'trekking-rinjani' => 2500000,
    'airport-pickup' => 200000,
    'tour-sasak' => 1800000,     // UPDATE: Rp1.800.000
    'tour-pink-beach' => 2500000, // UPDATE: Rp2.500.000
    'tour-senaru-sembalun' => 350000
];

// Harga khusus untuk paket snorkeling
$snorkeling_prices = [
    'Sunset Trip + Snorkeling (Berangkat 16:00)' => 1200000,
    'Sunrise Trip + Snorkeling (Berangkat 06:00)' => 1400000,
    'Paket Lengkap Snorkeling + Cidomo + Fast Boat' => 2750000
];
?>
<style>
    /* ========== HERO SECTION ========== */
    .page-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
        padding: 50px 0;
        text-align: center;
    }
    
    .page-hero h1 {
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 15px;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .page-hero p {
        font-size: 16px;
        color: #94a3b8;
        max-width: 700px;
        margin: 0 auto;
    }
    
    /* ========== BOOKING FORM ========== */
    .booking-section {
        padding: 60px 0;
    }
    
    .section-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 12px;
        background: linear-gradient(135deg, #1e293b, #0f172a);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .section-subtitle {
        text-align: center;
        color: #64748b;
        margin-bottom: 40px;
        font-size: 14px;
    }
    
    .booking-card {
        background: white;
        border-radius: 24px;
        padding: 40px;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }
    
    .form-group label .required {
        color: #ef4444;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    @media (min-width: 768px) {
        .form-row {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    .price-display {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        margin-top: 20px;
    }
    
    .price-display .label {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    .price-display .amount {
        font-size: 32px;
        font-weight: 800;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .price-display .note {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 16px 30px;
        border-radius: 50px;
        border: none;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 20px;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(245,158,11,0.3);
    }
    
    .info-box {
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-top: 30px;
        text-align: center;
    }
    
    .info-box p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 10px;
    }
    
    .info-box i {
        color: #f59e0b;
        margin-right: 8px;
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-hero h1 { font-size: 28px; }
        .section-title { font-size: 24px; }
        .booking-card { padding: 25px; }
        .price-display .amount { font-size: 26px; }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>📋 <?= __('Form Booking Online', 'Online Booking Form') ?></h1>
        <p><?= __('Isi form di bawah ini untuk melakukan booking layanan wisata bersama Lin Kim Guide', 'Fill out the form below to book a tour service with Lin Kim Guide') ?></p>
    </div>
</section>

<!-- ========== BOOKING SECTION ========== -->
<section class="booking-section">
    <div class="container">
        <h2 class="section-title"><?= __('✏️ Isi Data Booking', '✏️ Fill Booking Data') ?></h2>
        <p class="section-subtitle"><?= __('Lengkapi data diri Anda untuk melanjutkan booking', 'Complete your personal data to proceed with booking') ?></p>
        
        <div class="booking-card">
            <form action="booking-process.php" method="POST" id="bookingForm">
                <!-- Data Diri -->
                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('Nama Lengkap', 'Full Name') ?> <span class="required">*</span></label>
                        <input type="text" name="name" id="name" placeholder="<?= __('Masukkan nama lengkap', 'Enter full name') ?>" required>
                    </div>
                    <div class="form-group">
                        <label><?= __('Email', 'Email') ?> <span class="required">*</span></label>
                        <input type="email" name="email" id="email" placeholder="<?= __('Masukkan email aktif', 'Enter active email') ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('Nomor WhatsApp', 'WhatsApp Number') ?> <span class="required">*</span></label>
                        <input type="tel" name="phone" id="phone" placeholder="<?= __('Contoh: 081234567890', 'Example: 081234567890') ?>" required>
                    </div>
                    <div class="form-group">
                        <label><?= __('Tanggal Booking', 'Booking Date') ?> <span class="required">*</span></label>
                        <input type="date" name="date" id="date" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('Pilih Layanan', 'Select Service') ?> <span class="required">*</span></label>
                        <select name="service" id="service" required>
                            <option value=""><?= __('-- Pilih Layanan --', '-- Select Service --') ?></option>
                            <?php foreach ($services as $key => $service): ?>
                                <option value="<?= $key ?>" <?= ($selected_service == $key) ? 'selected' : '' ?>><?= $service ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><?= __('Destinasi / Paket', 'Destination / Package') ?> <span class="required">*</span></label>
                        <select name="destination" id="destination" required>
                            <option value=""><?= __('-- Pilih Destinasi --', '-- Select Destination --') ?></option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('Jumlah Peserta', 'Number of Participants') ?> <span class="required">*</span></label>
                        <input type="number" name="participants" id="participants" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label><?= __('Total Harga', 'Total Price') ?></label>
                        <div class="price-display" style="margin-top: 0; padding: 15px;">
                            <div class="amount" id="totalPriceDisplay">Rp 0</div>
                            <div class="note"><?= __('*Harga akan dihitung otomatis', '*Price will be calculated automatically') ?></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><?= __('Catatan Tambahan', 'Additional Notes') ?></label>
                    <textarea name="message" rows="3" placeholder="<?= __('Tulis catatan atau permintaan khusus Anda...', 'Write your special notes or requests...') ?>"></textarea>
                </div>
                
                <!-- Hidden fields -->
                <input type="hidden" name="price" id="priceInput" value="0">
                <input type="hidden" name="booking_id" value="<?= 'LKG' . date('Ymd') . rand(1000, 9999) ?>">
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> <?= __('Booking Sekarang', 'Book Now') ?>
                </button>
            </form>
            
            <div class="info-box">
                <p><i class="fas fa-shield-alt"></i> <?= __('Data Anda aman dan terjamin kerahasiaannya', 'Your data is safe and confidential') ?></p>
                <p><i class="fas fa-clock"></i> <?= __('Konfirmasi booking akan dikirim via WhatsApp dalam 1x24 jam', 'Booking confirmation will be sent via WhatsApp within 24 hours') ?></p>
            </div>
        </div>
    </div>
</section>

<script>
// Daftar destinasi dan harga
const destinationsData = <?php echo json_encode($destinations); ?>;
const basePrices = <?php echo json_encode($base_prices); ?>;
const snorkelingPrices = <?php echo json_encode($snorkeling_prices); ?>;

// Fungsi untuk update destinasi berdasarkan layanan
function updateDestinations() {
    const service = document.getElementById('service').value;
    const destinationSelect = document.getElementById('destination');
    
    destinationSelect.innerHTML = '<option value="">-- Pilih Destinasi --</option>';
    
    if (service && destinationsData[service]) {
        destinationsData[service].forEach(dest => {
            const option = document.createElement('option');
            option.value = dest;
            option.textContent = dest;
            destinationSelect.appendChild(option);
        });
    }
    
    updateTotalPrice();
}

// Fungsi untuk update total harga
function updateTotalPrice() {
    const service = document.getElementById('service').value;
    const destination = document.getElementById('destination').value;
    const participants = parseInt(document.getElementById('participants').value) || 1;
    
    let price = 0;
    
    if (service === 'snorkeling') {
        // Harga berdasarkan paket snorkeling yang dipilih
        if (destination && snorkelingPrices[destination]) {
            price = snorkelingPrices[destination] * participants;
        }
    } else if (service && basePrices[service]) {
        price = basePrices[service] * participants;
    }
    
    document.getElementById('totalPriceDisplay').innerHTML = 'Rp ' + price.toLocaleString('id-ID');
    document.getElementById('priceInput').value = price;
}

// Event listeners
document.getElementById('service').addEventListener('change', function() {
    updateDestinations();
});

document.getElementById('destination').addEventListener('change', function() {
    updateTotalPrice();
});

document.getElementById('participants').addEventListener('input', function() {
    updateTotalPrice();
});

// Set minimal date untuk tanggal booking = hari ini
const today = new Date().toISOString().split('T')[0];
document.getElementById('date').setAttribute('min', today);

// Inisialisasi jika ada selected service dari URL
if (document.getElementById('service').value) {
    updateDestinations();
    updateTotalPrice();
    
    // Set destination jika ada
    const selectedDest = "<?= addslashes($selected_destination) ?>";
    const selectedPackage = "<?= addslashes($selected_package) ?>";
    const destToSet = selectedDest || selectedPackage;
    
    if (destToSet) {
        setTimeout(() => {
            const destSelect = document.getElementById('destination');
            for(let i = 0; i < destSelect.options.length; i++) {
                if(destSelect.options[i].value === destToSet) {
                    destSelect.selectedIndex = i;
                    updateTotalPrice();
                    break;
                }
            }
        }, 100);
    }
}
</script>

<?php include 'includes/footer.php'; ?>