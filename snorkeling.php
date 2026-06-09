<?php
// ============================================
// LIN KIM GUIDE - HALAMAN SNORKELING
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
    
    /* ========== PACKAGES SECTION ========== */
    .packages-section {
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
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    
    .package-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .package-card.featured {
        border: 2px solid #f59e0b;
        transform: scale(1.02);
    }
    
    .package-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .package-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 600;
        z-index: 2;
    }
    
    /* GAMBAR PAKET */
    .package-image {
        width: 100%;
        height: 180px;
        overflow: hidden;
    }
    
    .package-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .package-card:hover .package-image img {
        transform: scale(1.05);
    }
    
    .package-content {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .package-content h3 {
        font-size: 18px;
        margin-bottom: 10px;
        color: #1e293b;
        text-align: center;
    }
    
    .package-content p {
        color: #64748b;
        margin-bottom: 12px;
        line-height: 1.4;
        text-align: center;
        font-size: 13px;
    }
    
    .package-details {
        margin-bottom: 15px;
    }
    
    .detail {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .detail i {
        width: 20px;
        color: #f59e0b;
        font-size: 12px;
    }
    
    .detail span {
        color: #475569;
        font-size: 11px;
    }
    
    .price {
        font-size: 20px;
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
    
    /* ========== SPOTS SECTION ========== */
    .spots {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        padding: 60px 0;
    }
    
    .spots .section-title {
        color: white;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .spots-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    
    .spot-card {
        background: rgba(255,255,255,0.05);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        text-align: center;
        padding: 20px;
    }
    
    .spot-card:hover {
        transform: translateY(-5px);
        background: rgba(255,255,255,0.1);
    }
    
    .spot-image {
        font-size: 50px;
        margin-bottom: 10px;
    }
    
    .spot-info h3 {
        color: white;
        margin-bottom: 8px;
        font-size: 16px;
    }
    
    .spot-info p {
        color: #94a3b8;
        font-size: 12px;
    }
    
    /* ========== INCLUDED SECTION ========== */
    .included {
        padding: 60px 0;
    }
    
    .included-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .included-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: white;
        padding: 12px 16px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .included-item:hover {
        transform: translateX(5px);
    }
    
    .included-item i {
        font-size: 20px;
        color: #10b981;
    }
    
    .included-item span {
        font-size: 13px;
        color: #1e293b;
        font-weight: 500;
    }
    
    /* ========== TIPS SECTION ========== */
    .tips {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        padding: 50px 0;
    }
    
    .tips-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    
    .tip-card {
        background: white;
        padding: 25px 20px;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .tip-card:hover {
        transform: translateY(-5px);
    }
    
    .tip-number {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: bold;
        margin: 0 auto 12px;
    }
    
    .tip-card h3 {
        margin-bottom: 8px;
        font-size: 16px;
        color: #1e293b;
    }
    
    .tip-card p {
        color: #64748b;
        font-size: 12px;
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
    
    .cta .btn-primary {
        background: white;
        color: #f59e0b;
        padding: 12px 30px;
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
        .packages-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
        }
        .spots-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
    
    @media (max-width: 768px) {
        .page-hero { padding: 40px 0; }
        .page-hero h1 { font-size: 28px; }
        .page-hero p { font-size: 14px; }
        .section-title { font-size: 24px; }
        .section-subtitle { font-size: 12px; margin-bottom: 25px; }
        
        .packages-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
        
        .package-image {
            height: 120px !important;
        }
        
        .package-content {
            padding: 12px !important;
        }
        
        .package-content h3 {
            font-size: 13px !important;
            margin-bottom: 6px !important;
        }
        
        .package-content p {
            font-size: 10px !important;
            margin-bottom: 8px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .detail {
            padding: 4px 0 !important;
        }
        
        .detail i {
            width: 16px !important;
            font-size: 10px !important;
        }
        
        .detail span {
            font-size: 9px !important;
        }
        
        .price {
            font-size: 14px !important;
            margin: 6px 0 !important;
        }
        
        .btn-book {
            padding: 6px 10px !important;
            font-size: 10px !important;
        }
        
        .spots-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .spot-image {
            font-size: 35px !important;
        }
        
        .spot-info h3 {
            font-size: 13px !important;
        }
        
        .spot-info p {
            font-size: 10px !important;
        }
        
        .included-grid {
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }
        
        .included-item {
            padding: 10px 12px !important;
        }
        
        .included-item i {
            font-size: 16px !important;
        }
        
        .included-item span {
            font-size: 11px !important;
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
            margin-bottom: 8px !important;
        }
        
        .tip-card h3 {
            font-size: 13px !important;
        }
        
        .tip-card p {
            font-size: 10px !important;
        }
        
        .cta { padding: 40px 0; }
        .cta h2 { font-size: 22px; }
        .cta .btn-primary { padding: 10px 25px; font-size: 13px; }
    }
    
    @media (max-width: 480px) {
        .packages-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .package-image {
            height: 100px !important;
        }
        
        .package-content h3 {
            font-size: 11px !important;
        }
        
        .price {
            font-size: 12px !important;
        }
        
        .spots-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        
        .tips-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>🤿 <?= __('Snorkeling Trip', 'Snorkeling Trip') ?></h1>
        <p><?= __('Jelajahi keindahan bawah laut Lombok & Gili. Lihat penyu, terumbu karang, dan patung bawah laut yang ikonik.', 'Explore the underwater beauty of Lombok & Gili. See turtles, coral reefs, and iconic underwater statues.') ?></p>
    </div>
</section>

<!-- ========== PACKAGES SECTION ========== -->
<section class="packages-section">
    <div class="container">
        <h2 class="section-title"><?= __('✨ Paket Snorkeling ✨', '✨ Snorkeling Packages ✨') ?></h2>
        <p class="section-subtitle"><?= __('Pilih paket yang sesuai dengan kebutuhan Anda', 'Choose the package that suits your needs') ?></p>
        
        <div class="packages-grid">
            <!-- SUNSET TRIP + SNORKELING -->
            <div class="package-card">
                <div class="package-image">
                    <img src="<?= SITE_URL ?>assets/images/sunset-snorkeling.jpg" alt="Sunset Snorkeling" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Sunset+Snorkeling'">
                </div>
                <div class="package-content">
                    <h3><?= __('Sunset Trip + Snorkeling', 'Sunset Trip + Snorkeling') ?></h3>
                    <p><?= __('Nikmati snorkeling di sore hari sambil menikmati keindahan matahari terbenam', 'Enjoy snorkeling in the afternoon while enjoying the beautiful sunset') ?></p>
                    <div class="package-details">
                        <div class="detail"><i class="fas fa-clock"></i> <span><?= __('Berangkat: 16:00', 'Departure: 04:00 PM') ?></span></div>
                        <div class="detail"><i class="fas fa-mask"></i> <span><?= __('Masker + Fin', 'Mask + Fin') ?></span></div>
                        <div class="detail"><i class="fas fa-camera"></i> <span><?= __('GoPro', 'GoPro') ?></span></div>
                    </div>
                    <div class="price">Rp1.200.000</div>
                    <a href="booking.php?service=snorkeling&package=<?= urlencode('Sunset Trip + Snorkeling') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- SUNRISE TRIP + SNORKELING -->
            <div class="package-card featured">
                <div class="package-badge">⭐ <?= __('Best Seller', 'Best Seller') ?></div>
                <div class="package-image">
                    <img src="<?= SITE_URL ?>assets/images/sunrise-snorkeling.jpg" alt="Sunrise Snorkeling" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Sunrise+Snorkeling'">
                </div>
                <div class="package-content">
                    <h3><?= __('Sunrise Trip + Snorkeling', 'Sunrise Trip + Snorkeling') ?></h3>
                    <p><?= __('Nikmati snorkeling di pagi hari sambil menyaksikan matahari terbit yang indah', 'Enjoy snorkeling in the morning while watching the beautiful sunrise') ?></p>
                    <div class="package-details">
                        <div class="detail"><i class="fas fa-clock"></i> <span><?= __('Berangkat: 06:00', 'Departure: 06:00 AM') ?></span></div>
                        <div class="detail"><i class="fas fa-mask"></i> <span><?= __('Masker + Fin', 'Mask + Fin') ?></span></div>
                        <div class="detail"><i class="fas fa-camera"></i> <span><?= __('GoPro', 'GoPro') ?></span></div>
                    </div>
                    <div class="price">Rp1.400.000</div>
                    <a href="booking.php?service=snorkeling&package=<?= urlencode('Sunrise Trip + Snorkeling') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- Paket Lengkap (Best Deal) -->
            <div class="package-card">
                <div class="package-badge">🔥 <?= __('BEST DEAL', 'BEST DEAL') ?></div>
                <div class="package-image">
                    <img src="<?= SITE_URL ?>assets/images/snorkeling-package.jpg" alt="Snorkeling Package" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Complete+Package'">
                </div>
                <div class="package-content">
                    <h3><?= __('Snorkeling + Cidomo + Fast Boat', 'Snorkeling + Cidomo + Fast Boat') ?></h3>
                    <p><?= __('Paket lengkap snorkeling 3 Gili, wisata Cidomo, dan Fast Boat Lombok - Bali', 'Complete package: snorkeling 3 Gilis, Cidomo tour, and Fast Boat Lombok - Bali') ?></p>
                    <div class="package-details">
                        <div class="detail"><i class="fas fa-clock"></i> <span><?= __('Full Day', 'Full Day') ?></span></div>
                        <div class="detail"><i class="fas fa-ship"></i> <span><?= __('Fast Boat', 'Fast Boat') ?></span></div>
                        <div class="detail"><i class="fas fa-horse"></i> <span><?= __('Cidomo Tour', 'Cidomo Tour') ?></span></div>
                    </div>
                    <div class="price">Rp2.750.000</div>
                    <a href="booking.php?service=snorkeling&package=<?= urlencode('Paket Lengkap Snorkeling + Cidomo + Fast Boat') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SNORKELING SPOTS SECTION ========== -->
<section class="spots">
    <div class="container">
        <h2 class="section-title"><?= __('📍 Spot Snorkeling Terbaik', '📍 Best Snorkeling Spots') ?></h2>
        <p class="section-subtitle"><?= __('Destinasi favorit yang wajib Anda kunjungi', 'Favorite destinations you must visit') ?></p>
        
        <div class="spots-grid">
            <div class="spot-card">
                <div class="spot-image">🐢</div>
                <div class="spot-info">
                    <h3><?= __('Turtle Point', 'Turtle Point') ?></h3>
                    <p><?= __('Berenang bersama penyu hijau', 'Swim with green turtles') ?></p>
                </div>
            </div>
            <div class="spot-card">
                <div class="spot-image">🗿</div>
                <div class="spot-info">
                    <h3><?= __('Underwater Statue', 'Underwater Statue') ?></h3>
                    <p><?= __('Patung unik di dasar laut', 'Unique statues on seabed') ?></p>
                </div>
            </div>
            <div class="spot-card">
                <div class="spot-image">🐠</div>
                <div class="spot-info">
                    <h3><?= __('Coral Garden', 'Coral Garden') ?></h3>
                    <p><?= __('Terumbu karang terjaga', 'Preserved coral reefs') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== WHAT'S INCLUDED SECTION ========== -->
<section class="included">
    <div class="container">
        <h2 class="section-title"><?= __('✅ Yang Termasuk dalam Paket', '✅ What\'s Included') ?></h2>
        <p class="section-subtitle"><?= __('Semua fasilitas ini sudah kami siapkan untuk kenyamanan Anda', 'All these facilities are prepared for your comfort') ?></p>
        
        <div class="included-grid">
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Perlengkapan Snorkeling', 'Snorkeling Equipment') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Boat Transfer', 'Boat Transfer') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Guide Berpengalaman', 'Experienced Guide') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Air Mineral', 'Mineral Water') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Dokumentasi GoPro', 'GoPro Documentation') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Free Snack', 'Free Snack') ?></span></div>
        </div>
    </div>
</section>

<!-- ========== TIPS SECTION ========== -->
<section class="tips">
    <div class="container">
        <h2 class="section-title"><?= __('💡 Tips Snorkeling untuk Pemula', '💡 Snorkeling Tips for Beginners') ?></h2>
        <p class="section-subtitle"><?= __('Agar pengalaman snorkeling Anda lebih menyenangkan dan aman', 'To make your snorkeling experience more enjoyable and safe') ?></p>
        
        <div class="tips-grid">
            <div class="tip-card"><div class="tip-number">1</div><h3><?= __('Perlengkapan Tepat', 'Right Equipment') ?></h3><p><?= __('Pastikan masker tidak bocor', 'Make sure mask doesn\'t leak') ?></p></div>
            <div class="tip-card"><div class="tip-number">2</div><h3><?= __('Jaga Jarak', 'Keep Distance') ?></h3><p><?= __('Jangan sentuh terumbu karang', 'Don\'t touch coral reefs') ?></p></div>
            <div class="tip-card"><div class="tip-number">3</div><h3><?= __('Sunscreen Ramah', 'Reef-safe Sunscreen') ?></h3><p><?= __('Pilih sunscreen aman terumbu karang', 'Choose reef-safe sunscreen') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2><?= __('🎉 Siap Snorkeling? 🎉', '🎉 Ready for Snorkeling? 🎉') ?></h2>
        <p><?= __('Booking sekarang dan dapatkan pengalaman snorkeling tak terlupakan!', 'Book now and get an unforgettable snorkeling experience!') ?></p>
        <a href="booking.php?service=snorkeling" class="btn-primary">
            <i class="fas fa-calendar-check"></i> <?= __('Booking Sekarang', 'Book Now') ?>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>