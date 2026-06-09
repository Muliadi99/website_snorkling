<?php
// ============================================
// LIN KIM GUIDE - HALAMAN PINK BEACH TOUR
// SEO OPTIMIZED | MOBILE FRIENDLY | 2 KOLOM HP
// ============================================

require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<style>
    /* ========== HERO SECTION ========== */
    .page-hero {
        background: linear-gradient(135deg, #0f172a 0%, #831843 50%, #0f172a 100%);
        padding: 50px 0;
        text-align: center;
    }
    
    .page-hero h1 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 12px;
        background: linear-gradient(135deg, #ffffff, #fbcfe8);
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
        border-left: 4px solid #ec4899;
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
        background: linear-gradient(135deg, #ec4899, #be185d);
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
        background: #fce7f3;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .itinerary-icon i {
        font-size: 18px;
        color: #ec4899;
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
        background: linear-gradient(135deg, #ec4899, #f59e0b);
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
    
    /* GRID 2 KOLOM DI HP */
    .destinations-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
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
    
    /* ========== UNIQUE SECTION ========== */
    .unique-section {
        padding: 50px 0;
    }
    
    .unique-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .unique-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .unique-card:hover {
        transform: translateY(-5px);
    }
    
    .unique-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #ec4899, #f59e0b);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: bold;
        margin: 0 auto 10px;
    }
    
    .unique-card h3 {
        font-size: 14px;
        margin-bottom: 6px;
        color: #1e293b;
    }
    
    .unique-card p {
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
        background: linear-gradient(135deg, #ec4899, #f59e0b);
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
        color: #ec4899;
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
        background: linear-gradient(135deg, #ec4899, #be185d);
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
        color: #ec4899;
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
        .unique-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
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
        
        .unique-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
        
        .unique-card {
            padding: 15px !important;
        }
        
        .unique-number {
            width: 35px !important;
            height: 35px !important;
            font-size: 16px !important;
        }
        
        .unique-card h3 {
            font-size: 13px !important;
        }
        
        .unique-card p {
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
        
        .unique-grid {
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
        <h1>💗 <?= __('One Day Tour Pantai Pink Lombok', 'One Day Tour Pink Beach Lombok') ?></h1>
        <p><?= __('Jelajahi keindahan Pantai Pink, salah satu pantai dengan pasir merah muda terindah di Indonesia. Nikmati pemandangan eksotis dan air laut yang jernih.', 'Explore the beauty of Pink Beach, one of the most beautiful pink sand beaches in Indonesia. Enjoy exotic views and crystal clear sea water.') ?></p>
    </div>
</section>

<!-- ========== ITINERARY SECTION ========== -->
<section class="tour-content">
    <div class="container">
        <h2 class="section-title">🗺️ <?= __('Itinerary One Day Tour Pink Beach', 'Pink Beach One Day Tour Itinerary') ?></h2>
        <p class="section-subtitle"><?= __('Rute perjalanan wisata Pantai Pink yang akan Anda nikmati', 'Pink Beach tour route you will enjoy') ?></p>
        
        <div class="itinerary-card">
            <h2><i class="fas fa-map-marked-alt" style="color: #ec4899;"></i> <?= __('Rute Perjalanan', 'Tour Route') ?></h2>
            <ul class="itinerary-list">
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">06:00</span></div><div class="itinerary-icon"><i class="fas fa-car"></i></div><div class="itinerary-content"><div class="itinerary-title">🚐 <?= __('Jemput di hotel atau pelabuhan', 'Pick up at hotel or port') ?></div><div class="itinerary-desc"><?= __('Tim kami menjemput Anda', 'Our team picks you up') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">08:00</span></div><div class="itinerary-icon"><i class="fas fa-ship"></i></div><div class="itinerary-content"><div class="itinerary-title">⛵ <?= __('Menuju Pelabuhan Telong-Telong', 'Depart to Telong-Telong Port') ?></div><div class="itinerary-desc"><?= __('Perjalanan darat', 'Land journey') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">09:30</span></div><div class="itinerary-icon"><i class="fas fa-water"></i></div><div class="itinerary-content"><div class="itinerary-title">💗 <?= __('Pink Beach 3', 'Pink Beach 3') ?></div><div class="itinerary-desc"><?= __('Spot pertama pasir merah muda', 'First pink sand spot') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">11:00</span></div><div class="itinerary-icon"><i class="fas fa-umbrella-beach"></i></div><div class="itinerary-content"><div class="itinerary-title">💗 <?= __('Pink Beach 2', 'Pink Beach 2') ?></div><div class="itinerary-desc"><?= __('Spot snorkeling terbaik', 'Best snorkeling spot') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">12:30</span></div><div class="itinerary-icon"><i class="fas fa-utensils"></i></div><div class="itinerary-content"><div class="itinerary-title">🍴 <?= __('Makan siang', 'Lunch') ?></div><div class="itinerary-desc"><?= __('Istirahat makan siang', 'Lunch break') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">13:30</span></div><div class="itinerary-icon"><i class="fas fa-palette"></i></div><div class="itinerary-content"><div class="itinerary-title">💗 <?= __('Pink Beach 1', 'Pink Beach 1') ?></div><div class="itinerary-desc"><?= __('Pasir merah muda paling cerah', 'Brightest pink sand') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">15:00</span></div><div class="itinerary-icon"><i class="fas fa-island-tropical"></i></div><div class="itinerary-content"><div class="itinerary-title">🏝️ <?= __('Pulau Pasir', 'Sand Island') ?></div><div class="itinerary-desc"><?= __('Gumukan pasir di tengah laut', 'Sand mounds in the sea') ?></div></div></li>
                <li class="itinerary-item"><div class="itinerary-time"><span class="time-badge">16:30</span></div><div class="itinerary-icon"><i class="fas fa-home"></i></div><div class="itinerary-content"><div class="itinerary-title">🚐 <?= __('Kembali ke hotel', 'Return to hotel') ?></div><div class="itinerary-desc"><?= __('Tour selesai', 'Tour finished') ?></div></div></li>
            </ul>
        </div>
        
        <div class="info-grid">
            <div class="info-card include"><h3><i class="fas fa-check-circle"></i> ✅ <?= __('PAKET INCLUDE', 'INCLUDE') ?></h3><ul><li><i class="fas fa-check"></i> 🔸 <?= __('Mobil AC + BBM', 'AC Car + Fuel') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Boat speedboat', 'Speedboat') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Driver + Boat crew', 'Driver + Boat crew') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Mineral water', 'Mineral water') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Makan siang', 'Lunch') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Snorkeling equipment', 'Snorkeling equipment') ?></li><li><i class="fas fa-check"></i> 🔸 <?= __('Tiket masuk', 'Entrance tickets') ?></li></ul></div>
            <div class="info-card exclude"><h3><i class="fas fa-times-circle"></i> ❌ <?= __('HARGA TIDAK TERMASUK', 'EXCLUDED') ?></h3><ul><li><i class="fas fa-times"></i> 🔴 <?= __('Tiket pesawat', 'Flight tickets') ?></li><li><i class="fas fa-times"></i> 🟤 <?= __('Pengeluaran pribadi', 'Personal expenses') ?></li><li><i class="fas fa-times"></i> 🟡 <?= __('Tips guide', 'Guide tips') ?></li></ul></div>
        </div>
        
        <div class="price-card">
            <div class="price-label"><?= __('Harga Mulai Dari', 'Price Starts From') ?></div>
            <div class="price-value">Rp 2.500.000</div>
            <div class="price-note"><?= __('*Minimal 2 orang | Diskon rombongan', '*Min 2 persons | Group discount') ?></div>
            <a href="booking.php?service=tour-pink-beach&package=<?= urlencode('One Day Tour Pantai Pink') ?>" class="btn-book"><i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?></a>
        </div>
    </div>
</section>

<!-- ========== DESTINATIONS SECTION ========== -->
<section class="destinations">
    <div class="container">
        <h2 class="section-title">📍 <?= __('Destinasi Wisata', 'Tourist Destinations') ?></h2>
        <p class="section-subtitle"><?= __('Spot wisata yang akan Anda kunjungi', 'Tourist spots you will visit') ?></p>
        
        <div class="destinations-grid">
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/pink-beach-3.jpg" alt="Pink Beach 3" loading="lazy" onerror="this.src='https://placehold.co/400x250/ec4899/white?text=Pink+Beach+3'"></div><div class="dest-content"><h3><?= __('Pink Beach 3', 'Pink Beach 3') ?></h3><p><?= __('Spot pertama', 'First spot') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/pink-beach-2.jpg" alt="Pink Beach 2" loading="lazy" onerror="this.src='https://placehold.co/400x250/ec4899/white?text=Pink+Beach+2'"></div><div class="dest-content"><h3><?= __('Pink Beach 2', 'Pink Beach 2') ?></h3><p><?= __('Snorkeling terbaik', 'Best snorkeling') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/pink-beach-1.jpg" alt="Pink Beach 1" loading="lazy" onerror="this.src='https://placehold.co/400x250/ec4899/white?text=Pink+Beach+1'"></div><div class="dest-content"><h3><?= __('Pink Beach 1', 'Pink Beach 1') ?></h3><p><?= __('Pasir paling cerah', 'Brightest sand') ?></p></div></div>
            <div class="dest-card"><div class="dest-image"><img src="<?= SITE_URL ?>assets/images/pulau-pasir.jpg" alt="Pulau Pasir" loading="lazy" onerror="this.src='https://placehold.co/400x250/ec4899/white?text=Pulau+Pasir'"></div><div class="dest-content"><h3><?= __('Pulau Pasir', 'Sand Island') ?></h3><p><?= __('Spot eksotis', 'Exotic spot') ?></p></div></div>
        </div>
    </div>
</section>

<!-- ========== WHY PINK BEACH SECTION ========== -->
<section class="unique-section">
    <div class="container">
        <h2 class="section-title">✨ <?= __('Keunikan Pantai Pink', 'Why Pink Beach?') ?></h2>
        <p class="section-subtitle"><?= __('Yang membuat Pantai Pink istimewa', 'What makes Pink Beach special') ?></p>
        
        <div class="unique-grid">
            <div class="unique-card"><div class="unique-number">1</div><h3><?= __('Pasir Merah Muda', 'Pink Sand') ?></h3><p><?= __('Warna pink alami', 'Natural pink color') ?></p></div>
            <div class="unique-card"><div class="unique-number">2</div><h3><?= __('Air Laut Jernih', 'Clear Water') ?></h3><p><?= __('Visibility bagus', 'Good visibility') ?></p></div>
            <div class="unique-card"><div class="unique-number">3</div><h3><?= __('Spot Instagramable', 'Instagramable') ?></h3><p><?= __('Banyak spot foto', 'Many photo spots') ?></p></div>
            <div class="unique-card"><div class="unique-number">4</div><h3><?= __('Masih Alami', 'Still Natural') ?></h3><p><?= __('Belum ramai', 'Not crowded') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== TIPS SECTION ========== -->
<section class="tips-section">
    <div class="container">
        <h2 class="section-title">💡 <?= __('Tips Sebelum Berangkat', 'Tips Before Going') ?></h2>
        <p class="section-subtitle"><?= __('Agar perjalanan Anda lebih nyaman', 'For a more comfortable trip') ?></p>
        
        <div class="tips-grid">
            <div class="tip-card"><div class="tip-number">1</div><h3><?= __('Pakaian Nyaman', 'Comfortable Clothes') ?></h3><p><?= __('Pakaian & alas kaki nyaman', 'Comfortable clothes') ?></p></div>
            <div class="tip-card"><div class="tip-number">2</div><h3><?= __('Bawa Kamera', 'Bring Camera') ?></h3><p><?= __('Banyak spot instagramable', 'Many spots') ?></p></div>
            <div class="tip-card"><div class="tip-number">3</div><h3><?= __('Topi & Sunscreen', 'Hat & Sunscreen') ?></h3><p><?= __('Lindungi kulit', 'Protect skin') ?></p></div>
            <div class="tip-card"><div class="tip-number">4</div><h3><?= __('Baju Ganti', 'Change Clothes') ?></h3><p><?= __('Bermain air & snorkeling', 'Water play') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== FAQ SECTION ========== -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">❓ <?= __('Pertanyaan Umum', 'Frequently Asked Questions') ?></h2>
        <div class="faq-grid">
            <div class="faq-item"><div class="faq-question"><?= __('Apa itu Pantai Pink?', 'What is Pink Beach?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Pantai dengan pasir merah muda alami di Lombok Timur.', 'Beach with natural pink sand in East Lombok.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Berapa harganya?', 'How much?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Rp2.500.000 per grup (min 2 orang), include mobil AC, boat, lunch, snorkeling equipment, tiket masuk.', 'Rp2,500,000 per group (min 2 persons), includes AC car, boat, lunch, snorkeling equipment, entrance tickets.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Bisa snorkeling?', 'Can snorkel?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Ya, spot snorkeling bagus dengan terumbu karang.', 'Yes, good snorkeling spot with coral reefs.') ?></p></div></div>
            <div class="faq-item"><div class="faq-question"><?= __('Bisa jemput bandara?', 'Airport pickup?') ?> <i class="fas fa-chevron-down"></i></div><div class="faq-answer"><p><?= __('Ya, bisa jemput Bandara Lombok (LOP) atau pelabuhan.', 'Yes, pickup from Lombok Airport (LOP) or port.') ?></p></div></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2>🎉 <?= __('Siap Liburan ke Pantai Pink?', 'Ready for Vacation to Pink Beach?') ?> 🎉</h2>
        <a href="booking.php?service=tour-pink-beach&package=<?= urlencode('One Day Tour Pantai Pink') ?>" class="btn-primary"><i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?></a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>