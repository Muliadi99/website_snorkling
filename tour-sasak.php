<?php
// ============================================
// LIN KIM GUIDE - HALAMAN SASAK TOUR
// SEO OPTIMIZED | MOBILE FRIENDLY | 2 KOLOM HP
// ============================================

require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<style>
    /* ========== HERO SECTION ========== */
    .page-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
        padding: 50px 0;
        text-align: center;
    }
    
    .page-hero h1 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 12px;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .page-hero p {
        font-size: 14px;
        color: #94a3b8;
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
        border-left: 4px solid #f59e0b;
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
        background: linear-gradient(135deg, #f59e0b, #ef4444);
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
        background: #fef3c7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .itinerary-icon i {
        font-size: 18px;
        color: #f59e0b;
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
        background: linear-gradient(135deg, #f59e0b, #ef4444);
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
    
    /* GRID 3 KOLOM DESKTOP, 2 KOLOM HP */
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
    
    /* GAMBAR DESTINASI */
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
    
    /* ========== TIPS SECTION ========== */
    .tips-section {
        padding: 50px 0;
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
        background: linear-gradient(135deg, #f59e0b, #ef4444);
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
        background: #f8fafc;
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
        color: #f59e0b;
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
        background: linear-gradient(135deg, #f59e0b, #ef4444);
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
        color: #f59e0b;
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
    
    /* ========== RESPONSIVE: 2 KOLOM DI HP ========== */
    @media (max-width: 992px) {
        .destinations-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
        }
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
    }
    
    @media (max-width: 768px) {
        .page-hero { padding: 35px 0; }
        .page-hero h1 { font-size: 28px; }
        .page-hero p { font-size: 13px; }
        .section-title { font-size: 24px; }
        .section-subtitle { font-size: 12px; margin-bottom: 25px; }
        
        .itinerary-card { padding: 15px; }
        .itinerary-item { flex-direction: column; gap: 8px; }
        .itinerary-time { text-align: left; }
        .itinerary-icon { width: 35px; height: 35px; }
        .itinerary-icon i { font-size: 16px; }
        .price-value { font-size: 32px; }
        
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
        
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>🏘️ <?= __('Sasak Tour - Wisata Budaya Lombok', 'Sasak Tour - Lombok Cultural Tour') ?></h1>
        <p><?= __('Jelajahi kekayaan budaya Suku Sasak, kunjungi desa tradisional, dan nikmati keindahan pantai selatan Lombok', 'Explore the rich culture of the Sasak Tribe, visit traditional villages, and enjoy the beauty of south Lombok beaches') ?></p>
    </div>
</section>

<!-- ========== ITINERARY SECTION ========== -->
<section class="tour-content">
    <div class="container">
        <h2 class="section-title">🗺️ <?= __('Itinerary Sasak Tour', 'Sasak Tour Itinerary') ?></h2>
        <p class="section-subtitle"><?= __('Rute perjalanan wisata budaya yang akan Anda nikmati', 'Cultural tour route you will enjoy') ?></p>
        
        <div class="itinerary-card">
            <h2><i class="fas fa-map-marked-alt" style="color: #f59e0b;"></i> <?= __('Rute Perjalanan', 'Tour Route') ?></h2>
            <ul class="itinerary-list">
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">08:00</span></div><div class="itinerary-icon"><i class="fas fa-car"></i></div><div class="itinerary-content"><div class="itinerary-title">🚐 <?= __('Jemput di hotel atau pelabuhan', 'Pick up at hotel or port') ?></div><div class="itinerary-desc"><?= __('Direkomendasikan pagi hari', 'Morning recommended') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">09:30</span></div><div class="itinerary-icon"><i class="fas fa-landmark"></i></div><div class="itinerary-content"><div class="itinerary-title">🏘️ <?= __('Desa Sukarara', 'Sukarara Village') ?></div><div class="itinerary-desc"><?= __('Belajar tenun ikat khas Lombok', 'Learn typical Lombok ikat weaving') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">11:00</span></div><div class="itinerary-icon"><i class="fas fa-home"></i></div><div class="itinerary-content"><div class="itinerary-title">🏠 <?= __('Desa Sade', 'Sade Village') ?></div><div class="itinerary-desc"><?= __('Rumah adat Suku Sasak asli', 'Authentic Sasak traditional houses') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">12:30</span></div><div class="itinerary-icon"><i class="fas fa-utensils"></i></div><div class="itinerary-content"><div class="itinerary-title">🍴 <?= __('Makan siang', 'Lunch') ?></div><div class="itinerary-desc"><?= __('Istirahat makan siang (opsional)', 'Lunch break (optional)') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">14:00</span></div><div class="itinerary-icon"><i class="fas fa-water"></i></div><div class="itinerary-content"><div class="itinerary-title">🏖️ <?= __('Kuta Mandalika', 'Kuta Mandalika') ?></div><div class="itinerary-desc"><?= __('Pantai pasir putih', 'White sand beach') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">15:00</span></div><div class="itinerary-icon"><i class="fas fa-umbrella-beach"></i></div><div class="itinerary-content"><div class="itinerary-title">🌊 <?= __('Pantai Aan', 'Aan Beach') ?></div><div class="itinerary-desc"><?= __('Bukit pasir unik', 'Unique sand dunes') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">16:30</span></div><div class="itinerary-icon"><i class="fas fa-mountain"></i></div><div class="itinerary-content"><div class="itinerary-title">⛰️ <?= __('Bukit Merese', 'Merese Hill') ?></div><div class="itinerary-desc"><?= __('Spot sunset terbaik', 'Best sunset spot') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">18:00</span></div><div class="itinerary-icon"><i class="fas fa-home"></i></div><div class="itinerary-content"><div class="itinerary-title">🚐 <?= __('Kembali ke hotel', 'Return to hotel') ?></div><div class="itinerary-desc"><?= __('Tour selesai', 'Tour finished') ?></div></div></li>
            </ul>
        </div>
        
        <div class="info-grid">
            <div class="info-card include"><h3><i class="fas fa-check-circle"></i> ✅ <?= __('PAKET INCLUDE', 'INCLUDE') ?></h3><ul><li><i class="fas fa-check"></i> 🔸 <?= __('Mobil AC nyaman', 'Comfortable AC car') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('BBM (bahan bakar)', 'Fuel included') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Driver guide', 'Driver as tour guide') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Air mineral', 'Mineral water') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Tiket parkir', 'Parking tickets') ?></li></ul></div>
            <div class="info-card exclude"><h3><i class="fas fa-times-circle"></i> ❌ <?= __('HARGA TIDAK TERMASUK', 'EXCLUDED') ?></h3><ul><li><i class="fas fa-times"></i> 🔴 <?= __('Tiket pesawat', 'Flight tickets') ?></li><li><i class="fas fa-times"></i> 🟤 <?= __('Pengeluaran pribadi', 'Personal expenses') ?></li><li><i class="fas fa-times"></i> 🟡 <?= __('Tips guide', 'Guide tips') ?></li><li><i class="fas fa-times"></i> 🟢 <?= __('Makan siang', 'Lunch') ?></li><li><i class="fas fa-times"></i> 🔵 <?= __('Tiket masuk', 'Entrance tickets') ?></li></ul></div>
        </div>
        
        <div class="price-card">
            <div class="price-label"><?= __('Harga Mulai Dari', 'Price Starts From') ?></div>
            <div class="price-value">Rp 1.800.000</div>
            <div class="price-note"><?= __('*Minimal 2 orang | Diskon rombongan', '*Min 2 persons | Group discount') ?></div>
            <a href="booking.php?service=tour-sasak&package=<?= urlencode('Sasak Tour Full Package') ?>" class="btn-book"><i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?></a>
        </div>
    </div>
</section>

<!-- ========== DESTINATIONS SECTION ========== -->
<section class="destinations">
    <div class="container">
        <h2 class="section-title">📍 <?= __('Destinasi Wisata', 'Tourist Destinations') ?></h2>
        <p class="section-subtitle"><?= __('Spot wisata yang akan Anda kunjungi', 'Tourist spots you will visit') ?></p>
        
        <div class="destinations-grid">
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/sukarara.jpg" alt="Desa Sukarara" loading="lazy" onerror="this.src='https://placehold.co/400x250/f59e0b/white?text=Sukarara'"></div><div class="dest-content"><h3><?= __('Desa Sukarara', 'Sukarara Village') ?></h3><p><?= __('Desa wisata tenun ikat', 'Weaving tourism village') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/sade.jpg" alt="Desa Sade" loading="lazy" onerror="this.src='https://placehold.co/400x250/f59e0b/white?text=Sade'"></div><div class="dest-content"><h3><?= __('Desa Sade', 'Sade Village') ?></h3><p><?= __('Desa tradisional Suku Sasak', 'Traditional Sasak village') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/kuta-mandalika.jpg" alt="Kuta Mandalika" loading="lazy" onerror="this.src='https://placehold.co/400x250/f59e0b/white?text=Kuta+Mandalika'"></div><div class="dest-content"><h3><?= __('Kuta Mandalika', 'Kuta Mandalika') ?></h3><p><?= __('Pantai pasir putih', 'White sand beach') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/pantai-aan.jpg" alt="Pantai Aan" loading="lazy" onerror="this.src='https://placehold.co/400x250/f59e0b/white?text=Pantai+Aan'"></div><div class="dest-content"><h3><?= __('Pantai Aan', 'Aan Beach') ?></h3><p><?= __('Bukit pasir unik', 'Unique sand dunes') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/bukit-merese.jpg" alt="Bukit Merese" loading="lazy" onerror="this.src='https://placehold.co/400x250/f59e0b/white?text=Merese'"></div><div class="dest-content"><h3><?= __('Bukit Merese', 'Merese Hill') ?></h3><p><?= __('Spot sunset terbaik', 'Best sunset spot') ?></p></div></div>
        </div>
    </div>
</section>

<!-- ========== TIPS SECTION ========== -->
<section class="tips-section">
    <div class="container">
        <h2 class="section-title">💡 <?= __('Tips Wisata', 'Travel Tips') ?></h2>
        <p class="section-subtitle"><?= __('Agar perjalanan Anda lebih nyaman', 'For a more comfortable trip') ?></p>
        
        <div class="tips-grid">
            <div class="tip-card"><div class="tip-number">1</div><h3><?= __('Pakaian Nyaman', 'Comfortable Clothes') ?></h3><p><?= __('Pakaian & alas kaki nyaman', 'Comfortable clothes & footwear') ?></p></div>
            <div class="tip-card"><div class="tip-number">2</div><h3><?= __('Bawa Kamera', 'Bring Camera') ?></h3><p><?= __('Banyak spot fotogenik', 'Many photogenic spots') ?></p></div>
            <div class="tip-card"><div class="tip-number">3</div><h3><?= __('Topi & Sunscreen', 'Hat & Sunscreen') ?></h3><p><?= __('Lindungi kulit dari matahari', 'Protect your skin') ?></p></div>
            <div class="tip-card"><div class="tip-number">4</div><h3><?= __('Uang Tunai', 'Cash') ?></h3><p><?= __('Beli oleh-oleh', 'Buy souvenirs') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== FAQ SECTION ========== -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">❓ <?= __('Pertanyaan Umum', 'Frequently Asked Questions') ?></h2>
        <div class="faq-grid">
            <div class="faq-item"><div class="faq-question"><?= __('Apa saja yang dikunjungi?', 'What is visited?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Desa Sukarara, Desa Sade, Kuta Mandalika, Pantai Aan, Bukit Merese.', 'Sukarara Village, Sade Village, Kuta Mandalika, Aan Beach, Merese Hill.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Berapa harga Sasak Tour?', 'How much?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Rp1.800.000 per grup (min 2 orang), include mobil AC, BBM, driver guide, air mineral, parkir.', 'Rp1,800,000 per group (min 2 persons), includes AC car, fuel, driver guide, mineral water, parking.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Bisa jemput bandara?', 'Airport pickup?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Ya, bisa jemput Bandara Lombok (LOP) atau pelabuhan.', 'Yes, pickup from Lombok Airport (LOP) or port.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Diskon rombongan?', 'Group discount?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Tentu, 5 orang ke atas dapat diskon spesial.', 'Yes, 5 or more people get special discount.') ?></p></div></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2>🎉 <?= __('Siap Eksplor Budaya Lombok?', 'Ready to Explore Lombok Culture?') ?> 🎉</h2>
        <a href="booking.php?service=tour-sasak&package=<?= urlencode('Sasak Tour Full Package') ?>" class="btn-primary"><i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?></a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>