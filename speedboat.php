<?php
// ============================================
// LIN KIM GUIDE - HALAMAN SPEEDBOAT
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
        padding: 60px 0;
        text-align: center;
    }
    
    .page-hero h1 {
        font-size: 42px;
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
        max-width: 800px;
        margin: 0 auto;
    }
    
    /* ========== ROUTES SECTION ========== */
    .routes-section {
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
    
    /* GRID 3 KOLOM DESKTOP, 2 KOLOM HP */
    .routes-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    
    .route-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .route-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    /* GAMBAR SPEEDBOAT */
    .route-image {
        width: 100%;
        height: 180px;
        overflow: hidden;
    }
    
    .route-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .route-card:hover .route-image img {
        transform: scale(1.05);
    }
    
    .route-content {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .route-content h3 {
        font-size: 20px;
        margin-bottom: 10px;
        color: #1e293b;
        text-align: center;
    }
    
    .route-content p {
        color: #64748b;
        margin-bottom: 15px;
        line-height: 1.5;
        text-align: center;
        font-size: 13px;
    }
    
    .route-details {
        margin-bottom: 15px;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .detail-item i {
        width: 22px;
        color: #f59e0b;
        font-size: 13px;
    }
    
    .detail-item span {
        color: #475569;
        font-size: 12px;
    }
    
    .price {
        font-size: 22px;
        font-weight: 800;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin: 10px 0;
        text-align: center;
    }
    
    .btn-book {
        display: block;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 10px 16px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
        margin-top: auto;
        font-size: 13px;
    }
    
    .btn-book:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245,158,11,0.3);
    }
    
    /* ========== FACILITIES SECTION ========== */
    .facilities {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        padding: 60px 0;
    }
    
    .facilities .section-title {
        color: white;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .facilities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 25px;
    }
    
    .facility {
        text-align: center;
        padding: 25px;
        background: rgba(255,255,255,0.05);
        border-radius: 16px;
        transition: all 0.3s ease;
    }
    
    .facility:hover {
        background: rgba(255,255,255,0.1);
        transform: translateY(-5px);
    }
    
    .facility i {
        font-size: 40px;
        color: #f59e0b;
        margin-bottom: 12px;
    }
    
    .facility h3 {
        color: white;
        margin-bottom: 8px;
        font-size: 16px;
    }
    
    .facility p {
        color: #94a3b8;
        font-size: 12px;
    }
    
    /* ========== SCHEDULE SECTION ========== */
    .schedule {
        padding: 60px 0;
    }
    
    .schedule-table {
        max-width: 550px;
        margin: 0 auto;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .schedule-row {
        display: flex;
        justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .schedule-row:last-child {
        border-bottom: none;
    }
    
    .schedule-time {
        font-weight: 700;
        color: #f59e0b;
    }
    
    .schedule-destination {
        color: #1e293b;
        font-size: 13px;
    }
    
    /* ========== CTA SECTION ========== */
    .cta {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        text-align: center;
        padding: 50px 0;
    }
    
    .cta h2 {
        color: white;
        margin-bottom: 15px;
        font-size: 28px;
    }
    
    .cta p {
        color: white;
        margin-bottom: 20px;
        opacity: 0.9;
        font-size: 14px;
    }
    
    .cta .btn-primary {
        background: white;
        color: #f59e0b;
        padding: 12px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    
    .cta .btn-primary:hover {
        background: #1e293b;
        color: white;
        transform: translateY(-3px);
    }
    
    /* ========== RESPONSIVE: 2 KOLOM DI HP ========== */
    @media (max-width: 992px) {
        .routes-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
        }
    }
    
    @media (max-width: 768px) {
        .page-hero { padding: 40px 0; }
        .page-hero h1 { font-size: 28px; }
        .page-hero p { font-size: 14px; }
        .section-title { font-size: 24px; }
        .section-subtitle { font-size: 12px; margin-bottom: 25px; }
        
        .routes-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
        
        .route-image {
            height: 120px !important;
        }
        
        .route-content {
            padding: 12px !important;
        }
        
        .route-content h3 {
            font-size: 14px !important;
            margin-bottom: 6px !important;
        }
        
        .route-content p {
            font-size: 10px !important;
            margin-bottom: 8px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .detail-item {
            padding: 5px 0 !important;
        }
        
        .detail-item i {
            width: 18px !important;
            font-size: 11px !important;
        }
        
        .detail-item span {
            font-size: 10px !important;
        }
        
        .price {
            font-size: 14px !important;
            margin: 6px 0 !important;
        }
        
        .btn-book {
            padding: 6px 10px !important;
            font-size: 10px !important;
        }
        
        .facilities-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .facility {
            padding: 15px !important;
        }
        
        .facility i {
            font-size: 28px !important;
        }
        
        .facility h3 {
            font-size: 13px !important;
        }
        
        .facility p {
            font-size: 10px !important;
        }
        
        .schedule-table {
            max-width: 100% !important;
        }
        
        .schedule-row {
            padding: 10px 15px !important;
        }
        
        .schedule-time, .schedule-destination {
            font-size: 12px !important;
        }
        
        .cta { padding: 40px 0; }
        .cta h2 { font-size: 22px; }
        .cta .btn-primary { padding: 10px 25px; font-size: 13px; }
    }
    
    @media (max-width: 480px) {
        .routes-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .route-image {
            height: 100px !important;
        }
        
        .route-content h3 {
            font-size: 12px !important;
        }
        
        .price {
            font-size: 12px !important;
        }
        
        .btn-book {
            padding: 5px 8px !important;
            font-size: 9px !important;
        }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>🚤 <?= __('Speedboat Carter Lombok', 'Speedboat Charter Lombok') ?></h1>
        <p><?= __('Perjalanan cepat dan nyaman dari Lombok ke Gili Islands. Kapal ber-AC, tepat waktu, dan harga terbaik.', 'Fast and comfortable trip from Lombok to Gili Islands. Air-conditioned boats, on time, best price.') ?></p>
    </div>
</section>

<!-- ========== ROUTES SECTION ========== -->
<section class="routes-section">
    <div class="container">
        <h2 class="section-title"><?= __('📍 Rute Speedboat', '📍 Speedboat Routes') ?></h2>
        <p class="section-subtitle"><?= __('Pilih destinasi favorit Anda', 'Choose your favorite destination') ?></p>
        
        <div class="routes-grid">
            <!-- Gili Trawangan -->
            <div class="route-card">
                <div class="route-image">
                    <img src="<?= SITE_URL ?>assets/images/gili-trawangan.jpg" alt="Gili Trawangan" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Gili+Trawangan'">
                </div>
                <div class="route-content">
                    <h3><?= __('Gili Trawangan', 'Gili Trawangan') ?></h3>
                    <p><?= __('Pulau terbesar dengan nightlife terbaik', 'Largest island with best nightlife') ?></p>
                    <div class="route-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('30-45 menit', '30-45 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-calendar"></i> <span><?= __('08:00 - 16:00', '08:00 - 16:00') ?></span></div>
                        <div class="detail-item"><i class="fas fa-suitcase"></i> <span><?= __('Bagasi: 25kg', 'Luggage: 25kg') ?></span></div>
                    </div>
                    <div class="price">Rp1.000.000</div>
                    <a href="booking.php?service=speedboat&destination=<?= urlencode('Gili Trawangan') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- Gili Meno -->
            <div class="route-card">
                <div class="route-image">
                    <img src="<?= SITE_URL ?>assets/images/gili-meno.jpg" alt="Gili Meno" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Gili+Meno'">
                </div>
                <div class="route-content">
                    <h3><?= __('Gili Meno', 'Gili Meno') ?></h3>
                    <p><?= __('Pulau honeymoon dengan patung bawah laut', 'Honeymoon island with underwater statues') ?></p>
                    <div class="route-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('30-45 menit', '30-45 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-calendar"></i> <span><?= __('08:00 - 16:00', '08:00 - 16:00') ?></span></div>
                        <div class="detail-item"><i class="fas fa-suitcase"></i> <span><?= __('Bagasi: 25kg', 'Luggage: 25kg') ?></span></div>
                    </div>
                    <div class="price">Rp1.000.000</div>
                    <a href="booking.php?service=speedboat&destination=<?= urlencode('Gili Meno') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- Gili Air -->
            <div class="route-card">
                <div class="route-image">
                    <img src="<?= SITE_URL ?>assets/images/gili-air.jpg" alt="Gili Air" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Gili+Air'">
                </div>
                <div class="route-content">
                    <h3><?= __('Gili Air', 'Gili Air') ?></h3>
                    <p><?= __('Perpaduan keramaian dan ketenangan', 'Perfect blend of busy and peaceful') ?></p>
                    <div class="route-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('30-45 menit', '30-45 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-calendar"></i> <span><?= __('08:00 - 16:00', '08:00 - 16:00') ?></span></div>
                        <div class="detail-item"><i class="fas fa-suitcase"></i> <span><?= __('Bagasi: 25kg', 'Luggage: 25kg') ?></span></div>
                    </div>
                    <div class="price">Rp1.000.000</div>
                    <a href="booking.php?service=speedboat&destination=<?= urlencode('Gili Air') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== FACILITIES SECTION ========== -->
<section class="facilities">
    <div class="container">
        <h2 class="section-title"><?= __('✨ Fasilitas Speedboat ✨', '✨ Speedboat Facilities ✨') ?></h2>
        <p class="section-subtitle"><?= __('Kenyamanan Anda adalah prioritas kami', 'Your comfort is our priority') ?></p>
        
        <div class="facilities-grid">
            <div class="facility"><i class="fas fa-wind"></i><h3><?= __('Full AC', 'Full AC') ?></h3><p><?= __('Ruangan ber-AC', 'Air-conditioned') ?></p></div>
            <div class="facility"><i class="fas fa-chair"></i><h3><?= __('Kursi Nyaman', 'Comfortable Seats') ?></h3><p><?= __('Reclining seat', 'Reclining seat') ?></p></div>
            <div class="facility"><i class="fas fa-tv"></i><h3><?= __('Entertainment', 'Entertainment') ?></h3><p><?= __('TV & Musik', 'TV & Music') ?></p></div>
            <div class="facility"><i class="fas fa-utensils"></i><h3><?= __('Snack & Drink', 'Snack & Drink') ?></h3><p><?= __('Free snack', 'Free snack') ?></p></div>
            <div class="facility"><i class="fas fa-life-ring"></i><h3><?= __('Safety', 'Safety') ?></h3><p><?= __('Full safety', 'Full safety') ?></p></div>
            <div class="facility"><i class="fas fa-wifi"></i><h3><?= __('WiFi', 'WiFi') ?></h3><p><?= __('Free WiFi', 'Free WiFi') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== SCHEDULE SECTION ========== -->
<section class="schedule">
    <div class="container">
        <h2 class="section-title"><?= __('🕐 Jadwal Keberangkatan', '🕐 Departure Schedule') ?></h2>
        <p class="section-subtitle"><?= __('Setiap hari dengan jadwal reguler', 'Daily with regular schedule') ?></p>
        
        <div class="schedule-table">
            <div class="schedule-row"><span class="schedule-time">08:00</span><span class="schedule-destination">Bangsal → Gili Trawangan</span></div>
            <div class="schedule-row"><span class="schedule-time">10:00</span><span class="schedule-destination">Teluk Kodek → Gili Meno</span></div>
            <div class="schedule-row"><span class="schedule-time">12:00</span><span class="schedule-destination">Bangsal → Gili Air</span></div>
            <div class="schedule-row"><span class="schedule-time">14:00</span><span class="schedule-destination">Teluk Kodek → Gili Trawangan</span></div>
            <div class="schedule-row"><span class="schedule-time">16:00</span><span class="schedule-destination">Bangsal → Gili Meno</span></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2><?= __('🎉 Siap Berlayar ke Gili? 🎉', '🎉 Ready to Sail to Gili? 🎉') ?></h2>
        <p><?= __('Booking sekarang dan dapatkan harga spesial!', 'Book now and get special price!') ?></p>
        <a href="booking.php?service=speedboat" class="btn-primary">
            <i class="fab fa-whatsapp"></i> <?= __('Booking Sekarang', 'Book Now') ?>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>