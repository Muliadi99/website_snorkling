<?php
// ============================================
// LIN KIM GUIDE - HALAMAN SENARU SEMBALUN TOUR
// Air Terjun Sendang Gile - Tiu Kelep - Bukit Selong
// SEO OPTIMIZED | MOBILE FRIENDLY | 2 KOLOM HP
// ============================================

require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<style>
    /* ========== HERO SECTION ========== */
    .page-hero {
        background: linear-gradient(135deg, #0f172a 0%, #065f46 50%, #0f172a 100%);
        padding: 50px 0;
        text-align: center;
    }
    
    .page-hero h1 {
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 12px;
        background: linear-gradient(135deg, #ffffff, #a7f3d0);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .page-hero p {
        font-size: 14px;
        color: #cbd5e1;
        max-width: 800px;
        margin: 0 auto;
    }
    
    /* ========== ITINERARY SECTION ========== */
    .tour-content {
        padding: 50px 0;
    }
    
    .section-title {
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #1e293b, #0f172a);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .section-subtitle {
        text-align: center;
        color: #64748b;
        margin-bottom: 30px;
        font-size: 13px;
    }
    
    .itinerary-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .itinerary-card h2 {
        font-size: 20px;
        margin-bottom: 15px;
        color: #1e293b;
        border-left: 4px solid #10b981;
        padding-left: 12px;
    }
    
    .itinerary-list {
        list-style: none;
    }
    
    .itinerary-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .itinerary-item:last-child {
        border-bottom: none;
    }
    
    .itinerary-time {
        min-width: 70px;
    }
    
    .time-badge {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
    
    .itinerary-icon {
        width: 40px;
        height: 40px;
        background: #d1fae5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .itinerary-icon i {
        font-size: 18px;
        color: #10b981;
    }
    
    .itinerary-content {
        flex: 1;
    }
    
    .itinerary-title {
        font-weight: 700;
        font-size: 14px;
        color: #1e293b;
        margin-bottom: 4px;
    }
    
    .itinerary-desc {
        font-size: 11px;
        color: #64748b;
        line-height: 1.4;
    }
    
    /* ========== INFO GRID ========== */
    .info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }
    
    @media (min-width: 768px) {
        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    .info-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .info-card h3 {
        font-size: 18px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .info-card.include h3 i {
        color: #10b981;
    }
    
    .info-card.exclude h3 i {
        color: #ef4444;
    }
    
    .info-card ul {
        list-style: none;
    }
    
    .info-card li {
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
    }
    
    .info-card li:last-child {
        border-bottom: none;
    }
    
    .info-card.include li i {
        color: #10b981;
        width: 20px;
    }
    
    .info-card.exclude li i {
        color: #ef4444;
        width: 20px;
    }
    
    /* ========== PRICE CARD ========== */
    .price-card {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        text-align: center;
        padding: 25px 20px;
        border-radius: 20px;
        margin-top: 10px;
    }
    
    .price-label {
        font-size: 12px;
        color: #94a3b8;
    }
    
    .price-value {
        font-size: 36px;
        font-weight: 800;
        background: linear-gradient(135deg, #10b981, #f59e0b);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin: 8px 0;
    }
    
    .price-note {
        font-size: 11px;
        color: #94a3b8;
        margin-bottom: 20px;
    }
    
    .btn-book {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    
    .btn-book:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(245,158,11,0.3);
    }
    
    /* ========== DESTINATIONS SECTION ========== */
    .destinations {
        padding: 50px 0;
        background: #f8fafc;
    }
    
    .destinations-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    
    .dest-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        text-align: center;
    }
    
    .dest-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .dest-image {
        width: 100%;
        height: 160px;
        overflow: hidden;
    }
    
    .dest-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .dest-card:hover .dest-image img {
        transform: scale(1.05);
    }
    
    .dest-content {
        padding: 15px;
    }
    
    .dest-content h3 {
        font-size: 16px;
        margin-bottom: 6px;
        color: #1e293b;
    }
    
    .dest-content p {
        font-size: 11px;
        color: #64748b;
    }
    
    /* ========== WHY THIS TOUR SECTION ========== */
    .why-section {
        padding: 50px 0;
    }
    
    .why-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .why-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .why-card:hover {
        transform: translateY(-5px);
    }
    
    .why-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: bold;
        margin: 0 auto 10px;
    }
    
    .why-card h3 {
        font-size: 14px;
        margin-bottom: 6px;
        color: #1e293b;
    }
    
    .why-card p {
        font-size: 11px;
        color: #64748b;
    }
    
    /* ========== TIPS SECTION ========== */
    .tips-section {
        padding: 50px 0;
        background: #f8fafc;
    }
    
    .tips-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .tip-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .tip-card:hover {
        transform: translateY(-3px);
    }
    
    .tip-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: bold;
        margin: 0 auto 10px;
    }
    
    .tip-card h3 {
        font-size: 14px;
        margin-bottom: 6px;
        color: #1e293b;
    }
    
    .tip-card p {
        font-size: 11px;
        color: #64748b;
    }
    
    /* ========== FAQ SECTION ========== */
    .faq-section {
        padding: 50px 0;
    }
    
    .faq-grid {
        max-width: 700px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: white;
        border-radius: 12px;
        margin-bottom: 10px;
        padding: 15px 18px;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .faq-question {
        font-weight: 600;
        font-size: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #1e293b;
    }
    
    .faq-question i {
        color: #10b981;
        transition: transform 0.3s;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        display: none;
        margin-top: 10px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }
    
    .faq-item.active .faq-answer {
        display: block;
    }
    
    /* ========== CTA SECTION ========== */
    .cta {
        background: linear-gradient(135deg, #10b981, #059669);
        text-align: center;
        padding: 40px 0;
    }
    
    .cta h2 {
        color: white;
        margin-bottom: 12px;
        font-size: 24px;
    }
    
    .cta .btn-primary {
        background: white;
        color: #10b981;
        padding: 12px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 13px;
    }
    
    .cta .btn-primary:hover {
        background: #1e293b;
        color: white;
        transform: translateY(-2px);
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 992px) {
        .destinations-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
        }
        .why-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
    
    @media (max-width: 768px) {
        .page-hero { padding: 35px 0; }
        .page-hero h1 { font-size: 26px; }
        .page-hero p { font-size: 13px; }
        .section-title { font-size: 22px; }
        .section-subtitle { font-size: 12px; margin-bottom: 25px; }
        
        .itinerary-card { padding: 15px; }
        .itinerary-item { flex-direction: column; gap: 8px; }
        .itinerary-time { text-align: left; }
        .itinerary-icon { width: 35px; height: 35px; }
        .itinerary-icon i { font-size: 16px; }
        .price-value { font-size: 30px; }
        
        .destinations-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
        
        .dest-image {
            height: 110px !important;
        }
        
        .dest-content {
            padding: 10px !important;
        }
        
        .dest-content h3 {
            font-size: 13px !important;
        }
        
        .dest-content p {
            font-size: 10px !important;
        }
        
        .why-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
        
        .why-card {
            padding: 15px !important;
        }
        
        .why-number {
            width: 35px !important;
            height: 35px !important;
            font-size: 16px !important;
        }
        
        .why-card h3 {
            font-size: 13px !important;
        }
        
        .why-card p {
            font-size: 10px !important;
        }
        
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .tip-card {
            padding: 15px !important;
        }
        
        .tip-number {
            width: 35px !important;
            height: 35px !important;
            font-size: 16px !important;
        }
        
        .tip-card h3 {
            font-size: 12px !important;
        }
        
        .tip-card p {
            font-size: 10px !important;
        }
        
        .faq-item {
            padding: 12px 15px !important;
        }
        
        .faq-question {
            font-size: 13px !important;
        }
        
        .btn-book {
            padding: 10px 25px !important;
            font-size: 13px !important;
        }
    }
    
    @media (max-width: 480px) {
        .destinations-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .dest-image {
            height: 90px !important;
        }
        
        .dest-content h3 {
            font-size: 11px !important;
        }
        
        .why-grid {
            grid-template-columns: 1fr !important;
        }
        
        .tips-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>💚 <?= __('Explore Senaru Waterfall & Sembalun Village', 'Explore Senaru Waterfall & Sembalun Village') ?></h1>
        <p><?= __('Nikmati pesona dua air terjun terindah di Senaru (Sendang Gile & Tiu Kelep) dan keindahan Bukit Selong di Sembalun.', 'Enjoy the charm of the two most beautiful waterfalls in Senaru and the beauty of Selong Hill in Sembalun.') ?></p>
    </div>
</section>

<!-- ========== ITINERARY SECTION ========== -->
<section class="tour-content">
    <div class="container">
        <h2 class="section-title">🗺️ <?= __('Itinerary Tour Senaru & Sembalun', 'Senaru & Sembalun Tour Itinerary') ?></h2>
        <p class="section-subtitle"><?= __('Rute perjalanan wisata alam yang akan Anda nikmati', 'Nature tour route you will enjoy') ?></p>
        
        <div class="itinerary-card">
            <h2><i class="fas fa-map-marked-alt" style="color: #10b981;"></i> <?= __('Rute Perjalanan', 'Tour Route') ?></h2>
            <ul class="itinerary-list">
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">07:00</span></div><div class="itinerary-icon"><i class="fas fa-car"></i></div><div class="itinerary-content"><div class="itinerary-title">🚐 <?= __('Jemput di hotel/bandara', 'Pick up at hotel/airport') ?></div><div class="itinerary-desc"><?= __('Tim kami menjemput Anda', 'Our team picks you up') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">09:30</span></div><div class="itinerary-icon"><i class="fas fa-water"></i></div><div class="itinerary-content"><div class="itinerary-title">💧 <?= __('Sendang Gile', 'Sendang Gile') ?></div><div class="itinerary-desc"><?= __('Air terjun 50 meter', '50m waterfall') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">11:00</span></div><div class="itinerary-icon"><i class="fas fa-fan"></i></div><div class="itinerary-content"><div class="itinerary-title">💨 <?= __('Tiu Kelep', 'Tiu Kelep') ?></div><div class="itinerary-desc"><?= __('Air terjun spektakuler', 'Spectacular waterfall') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">12:30</span></div><div class="itinerary-icon"><i class="fas fa-utensils"></i></div><div class="itinerary-content"><div class="itinerary-title">🍴 <?= __('Makan siang', 'Lunch') ?></div><div class="itinerary-desc"><?= __('Istirahat makan', 'Lunch break') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">14:00</span></div><div class="itinerary-icon"><i class="fas fa-mountain"></i></div><div class="itinerary-content"><div class="itinerary-title">🌄 <?= __('Bukit Selong', 'Selong Hill') ?></div><div class="itinerary-desc"><?= __('Panorama sawah', 'Rice field view') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">16:00</span></div><div class="itinerary-icon"><i class="fas fa-home"></i></div><div class="itinerary-content"><div class="itinerary-title">🚐 <?= __('Kembali ke hotel', 'Return to hotel') ?></div><div class="itinerary-desc"><?= __('Tour selesai', 'Tour finished') ?></div></div></li>
            </ul>
        </div>
        
        <div class="info-grid">
            <div class="info-card include"><h3><i class="fas fa-check-circle"></i> ✅ <?= __('PAKET INCLUDE', 'INCLUDE') ?></h3><ul><li><i class="fas fa-check"></i> 🔸 <?= __('Mobil AC', 'AC Car') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('BBM', 'Fuel') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Driver guide', 'Driver Guide') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Air mineral', 'Mineral Water') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Tiket parkir', 'Parking') ?></li></ul></div>
            <div class="info-card exclude"><h3><i class="fas fa-times-circle"></i> ❌ <?= __('HARGA TIDAK TERMASUK', 'EXCLUDED') ?></h3><ul><li><i class="fas fa-times"></i> 🔴 <?= __('Tiket pesawat', 'Flight') ?></li><li><i class="fas fa-times"></i> 🟤 <?= __('Pengeluaran pribadi', 'Personal') ?></li><li><i class="fas fa-times"></i> 🟡 <?= __('Tips guide', 'Tips') ?></li><li><i class="fas fa-times"></i> 🟢 <?= __('Makan siang', 'Lunch') ?></li><li><i class="fas fa-times"></i> 🔵 <?= __('Tiket masuk', 'Entrance') ?></li></ul></div>
        </div>
        
        <div class="price-card">
            <div class="price-label"><?= __('Harga Mulai Dari', 'Price Starts From') ?></div>
            <div class="price-value">Rp 350.000</div>
            <div class="price-note"><?= __('*Minimal 2 orang | Diskon rombongan', '*Min 2 persons | Group discount') ?></div>
            <a href="booking.php?service=tour-senaru-sembalun&package=<?= urlencode('Tour Senaru & Sembalun') ?>" class="btn-book"><i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?></a>
        </div>
    </div>
</section>

<!-- ========== DESTINATIONS SECTION ========== -->
<section class="destinations">
    <div class="container">
        <h2 class="section-title">📍 <?= __('Destinasi Wisata', 'Tourist Destinations') ?></h2>
        <p class="section-subtitle"><?= __('Spot wisata yang akan Anda kunjungi', 'Tourist spots you will visit') ?></p>
        
        <div class="destinations-grid">
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/sendang-gile.jpg" alt="Sendang Gile" loading="lazy" onerror="this.src='https://placehold.co/400x250/10b981/white?text=Sendang+Gile'"></div><div class="dest-content"><h3><?= __('Sendang Gile', 'Sendang Gile') ?></h3><p><?= __('Air terjun 50 meter', '50m waterfall') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/tiu-kelep.jpg" alt="Tiu Kelep" loading="lazy" onerror="this.src='https://placehold.co/400x250/10b981/white?text=Tiu+Kelep'"></div><div class="dest-content"><h3><?= __('Tiu Kelep', 'Tiu Kelep') ?></h3><p><?= __('Air terjun spektakuler', 'Spectacular waterfall') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/bukit-selong.jpg" alt="Bukit Selong" loading="lazy" onerror="this.src='https://placehold.co/400x250/10b981/white?text=Bukit+Selong'"></div><div class="dest-content"><h3><?= __('Bukit Selong', 'Selong Hill') ?></h3><p><?= __('Panorama sawah', 'Rice field view') ?></p></div></div>
        </div>
    </div>
</section>

<!-- ========== WHY THIS TOUR SECTION ========== -->
<section class="why-section">
    <div class="container">
        <h2 class="section-title">✨ <?= __('Kenapa Tour Ini Wajib Dicoba?', 'Why This Tour is a Must Try?') ?></h2>
        <p class="section-subtitle"><?= __('Keistimewaan tour ini', 'Tour special features') ?></p>
        
        <div class="why-grid">
            <div class="why-card"><div class="why-number">1</div><h3><?= __('2 Air Terjun', '2 Waterfalls') ?></h3><p><?= __('Sendang Gile & Tiu Kelep', 'Both waterfalls') ?></p></div>
            <div class="why-card"><div class="why-number">2</div><h3><?= __('Pemandangan Sawah', 'Rice View') ?></h3><p><?= __('Bukit Selong', 'Selong Hill') ?></p></div>
            <div class="why-card"><div class="why-number">3</div><h3><?= __('Udara Sejuk', 'Cool Air') ?></h3><p><?= __('800mdpl', '800m altitude') ?></p></div>
            <div class="why-card"><div class="why-number">4</div><h3><?= __('Trekking Ringan', 'Light Trekking') ?></h3><p><?= __('Cocok semua usia', 'All ages') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== TIPS SECTION ========== -->
<section class="tips-section">
    <div class="container">
        <h2 class="section-title">💡 <?= __('Tips Sebelum Berangkat', 'Tips Before Going') ?></h2>
        <p class="section-subtitle"><?= __('Agar perjalanan nyaman', 'For comfortable trip') ?></p>
        
        <div class="tips-grid">
            <div class="tip-card"><div class="tip-number">1</div><h3><?= __('Pakaian Nyaman', 'Comfortable Clothes') ?></h3><p><?= __('Sepatu trekking', 'Trekking shoes') ?></p></div>
            <div class="tip-card"><div class="tip-number">2</div><h3><?= __('Baju Ganti', 'Change Clothes') ?></h3><p><?= __('Karena basah', 'Get wet') ?></p></div>
            <div class="tip-card"><div class="tip-number">3</div><h3><?= __('Kamera', 'Camera') ?></h3><p><?= __('Spot instagramable', 'Instagramable') ?></p></div>
            <div class="tip-card"><div class="tip-number">4</div><h3><?= __('Air Minum', 'Drinking Water') ?></h3><p><?= __('Bawa tambahan', 'Extra water') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== FAQ SECTION ========== -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">❓ <?= __('Pertanyaan Umum', 'Frequently Asked Questions') ?></h2>
        <div class="faq-grid">
            <div class="faq-item"><div class="faq-question"><?= __('Tinggi air terjun?', 'Waterfall height?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Sendang Gile 50m, Tiu Kelep 45m.', 'Sendang Gile 50m, Tiu Kelep 45m.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Berapa harga?', 'How much?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Rp350.000 per orang, include mobil AC, BBM, driver guide, air mineral, parkir.', 'Rp350,000 per person, includes AC car, fuel, driver guide, mineral water, parking.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Sulit kah trekking?', 'Difficult trek?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Ringan-sedang, Sendang Gile 15 menit, Tiu Kelep 30 menit.', 'Easy-moderate, Sendang Gile 15min, Tiu Kelep 30min.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Bisa jemput bandara?', 'Airport pickup?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Ya, bisa jemput Bandara Lombok (LOP).', 'Yes, pickup from Lombok Airport (LOP).') ?></p></div></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2>🎉 <?= __('Siap Berpetualang?', 'Ready for Adventure?') ?> 🎉</h2>
        <a href="booking.php?service=tour-senaru-sembalun&package=<?= urlencode('Tour Senaru & Sembalun') ?>" class="btn-primary"><i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?></a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>