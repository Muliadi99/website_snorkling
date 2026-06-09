<?php
// ============================================
// LIN KIM GUIDE - HALAMAN AIRPORT PICKUP LOMBOK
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
    
    /* ========== SERVICES SECTION ========== */
    .services-section {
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
    
    /* GRID - 3 KOLOM DESKTOP, 2 KOLOM HP */
    .airport-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    
    .airport-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .airport-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    /* GAMBAR */
    .airport-image {
        width: 100%;
        height: 160px;
        overflow: hidden;
    }
    
    .airport-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .airport-card:hover .airport-image img {
        transform: scale(1.05);
    }
    
    .airport-content {
        padding: 18px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .airport-content h3 {
        font-size: 18px;
        margin-bottom: 8px;
        color: #1e293b;
        text-align: center;
    }
    
    .airport-content p {
        color: #64748b;
        margin-bottom: 12px;
        line-height: 1.4;
        text-align: center;
        font-size: 12px;
    }
    
    .airport-details {
        margin-bottom: 12px;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .detail-item i {
        width: 20px;
        color: #f59e0b;
        font-size: 12px;
    }
    
    .detail-item span {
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
        font-size: 12px;
    }
    
    .btn-book:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245,158,11,0.3);
    }
    
    /* ========== WHY CHOOSE US SECTION ========== */
    .why-choose {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        padding: 50px 0;
    }
    
    .why-choose .section-title {
        color: white;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .benefit {
        text-align: center;
        padding: 20px;
        background: rgba(255,255,255,0.05);
        border-radius: 16px;
        transition: all 0.3s ease;
    }
    
    .benefit:hover {
        background: rgba(255,255,255,0.1);
        transform: translateY(-5px);
    }
    
    .benefit i {
        font-size: 35px;
        color: #f59e0b;
        margin-bottom: 10px;
    }
    
    .benefit h3 {
        color: white;
        margin-bottom: 8px;
        font-size: 16px;
    }
    
    .benefit p {
        color: #94a3b8;
        font-size: 12px;
    }
    
    /* ========== RESPONSIVE: 2 KOLOM DI HP ========== */
    @media (max-width: 992px) {
        .airport-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
        }
        .benefits-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
    
    @media (max-width: 768px) {
        .page-hero { padding: 35px 0; }
        .page-hero h1 { font-size: 28px; }
        .page-hero p { font-size: 13px; }
        .section-title { font-size: 24px; }
        .section-subtitle { font-size: 12px; margin-bottom: 25px; }
        
        .airport-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 15px !important;
        }
        
        .airport-image {
            height: 110px !important;
        }
        
        .airport-content {
            padding: 12px !important;
        }
        
        .airport-content h3 {
            font-size: 14px !important;
            margin-bottom: 5px !important;
        }
        
        .airport-content p {
            font-size: 10px !important;
            margin-bottom: 8px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .detail-item {
            padding: 4px 0 !important;
        }
        
        .detail-item i {
            width: 16px !important;
            font-size: 10px !important;
        }
        
        .detail-item span {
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
        
        .benefits-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .benefit {
            padding: 15px !important;
        }
        
        .benefit i {
            font-size: 28px !important;
        }
        
        .benefit h3 {
            font-size: 13px !important;
        }
        
        .benefit p {
            font-size: 10px !important;
        }
    }
    
    @media (max-width: 480px) {
        .airport-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .airport-image {
            height: 90px !important;
        }
        
        .airport-content h3 {
            font-size: 12px !important;
        }
        
        .price {
            font-size: 12px !important;
        }
        
        .btn-book {
            font-size: 9px !important;
            padding: 5px 8px !important;
        }
        
        .benefits-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>🚖 <?= __('Airport Pickup Lombok', 'Airport Pickup Lombok') ?></h1>
        <p><?= __('Layanan antar jemput dari Bandara Internasional Lombok (LOP) ke berbagai destinasi wisata di Lombok. Mobil nyaman, driver profesional, harga terjangkau.', 'Pickup and drop-off service from Lombok International Airport (LOP) to various tourist destinations in Lombok. Comfortable car, professional driver, affordable price.') ?></p>
    </div>
</section>

<!-- ========== SERVICES SECTION ========== -->
<section class="services-section">
    <div class="container">
        <h2 class="section-title"><?= __('📍 Rute Airport Pickup Lombok', '📍 Airport Pickup Lombok Routes') ?></h2>
        <p class="section-subtitle"><?= __('Pilih destinasi tujuan Anda dari Bandara Lombok (LOP)', 'Choose your destination from Lombok Airport (LOP)') ?></p>
        
        <div class="airport-grid">
            <!-- 1. LOP → Senggigi -->
            <div class="airport-card">
                <div class="airport-image">
                    <img src="<?= SITE_URL ?>assets/images/senggigi.jpg" alt="Senggigi" loading="lazy" onerror="this.src='https://placehold.co/400x250/3b82f6/white?text=Senggigi'">
                </div>
                <div class="airport-content">
                    <h3><?= __('LOP → Senggigi', 'LOP → Senggigi') ?></h3>
                    <p><?= __('Kawasan wisata Senggigi', 'Senggigi tourist area') ?></p>
                    <div class="airport-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('45 menit', '45 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-road"></i> <span><?= __('45 km', '45 km') ?></span></div>
                    </div>
                    <div class="price">Rp200.000</div>
                    <a href="booking.php?service=airport-pickup&destination=<?= urlencode('LOP → Senggigi') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- 2. LOP → Mataram -->
            <div class="airport-card">
                <div class="airport-image">
                    <img src="<?= SITE_URL ?>assets/images/mataram.jpg" alt="Mataram" loading="lazy" onerror="this.src='https://placehold.co/400x250/3b82f6/white?text=Mataram'">
                </div>
                <div class="airport-content">
                    <h3><?= __('LOP → Mataram', 'LOP → Mataram') ?></h3>
                    <p><?= __('Pusat kota Mataram', 'Mataram city center') ?></p>
                    <div class="airport-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('30 menit', '30 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-road"></i> <span><?= __('30 km', '30 km') ?></span></div>
                    </div>
                    <div class="price">Rp200.000</div>
                    <a href="booking.php?service=airport-pickup&destination=<?= urlencode('LOP → Mataram') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- 3. LOP → Kuta Lombok -->
            <div class="airport-card">
                <div class="airport-image">
                    <img src="<?= SITE_URL ?>assets/images/kuta-lombok.jpg" alt="Kuta Lombok" loading="lazy" onerror="this.src='https://placehold.co/400x250/3b82f6/white?text=Kuta+Lombok'">
                </div>
                <div class="airport-content">
                    <h3><?= __('LOP → Kuta Lombok', 'LOP → Kuta Lombok') ?></h3>
                    <p><?= __('Kuta Mandalika', 'Kuta Mandalika') ?></p>
                    <div class="airport-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('40 menit', '40 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-road"></i> <span><?= __('35 km', '35 km') ?></span></div>
                    </div>
                    <div class="price">Rp250.000</div>
                    <a href="booking.php?service=airport-pickup&destination=<?= urlencode('LOP → Kuta Lombok') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- 4. LOP → Bangsal -->
            <div class="airport-card">
                <div class="airport-image">
                    <img src="<?= SITE_URL ?>assets/images/bangsal.jpg" alt="Bangsal" loading="lazy" onerror="this.src='https://placehold.co/400x250/3b82f6/white?text=Bangsal'">
                </div>
                <div class="airport-content">
                    <h3><?= __('LOP → Bangsal', 'LOP → Bangsal') ?></h3>
                    <p><?= __('Pelabuhan ke Gili', 'Port to Gili') ?></p>
                    <div class="airport-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('75 menit', '75 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-road"></i> <span><?= __('70 km', '70 km') ?></span></div>
                    </div>
                    <div class="price">Rp350.000</div>
                    <a href="booking.php?service=airport-pickup&destination=<?= urlencode('LOP → Bangsal') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- 5. LOP → Teluk Kodek -->
            <div class="airport-card">
                <div class="airport-image">
                    <img src="<?= SITE_URL ?>assets/images/teluk-kodek.jpg" alt="Teluk Kodek" loading="lazy" onerror="this.src='https://placehold.co/400x250/3b82f6/white?text=Teluk+Kodek'">
                </div>
                <div class="airport-content">
                    <h3><?= __('LOP → Teluk Kodek', 'LOP → Teluk Kodek') ?></h3>
                    <p><?= __('Pelabuhan alternatif ke Gili', 'Alternative port to Gili') ?></p>
                    <div class="airport-details">
                        <div class="detail-item"><i class="fas fa-clock"></i> <span><?= __('80 menit', '80 min') ?></span></div>
                        <div class="detail-item"><i class="fas fa-road"></i> <span><?= __('75 km', '75 km') ?></span></div>
                    </div>
                    <div class="price">Rp350.000</div>
                    <a href="booking.php?service=airport-pickup&destination=<?= urlencode('LOP → Teluk Kodek') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== WHY CHOOSE US SECTION ========== -->
<section class="why-choose">
    <div class="container">
        <h2 class="section-title"><?= __('✨ Kenapa Pilih Layanan Kami? ✨', '✨ Why Choose Our Service? ✨') ?></h2>
        <p class="section-subtitle"><?= __('Kenyamanan dan keamanan Anda adalah prioritas kami', 'Your comfort and safety are our priority') ?></p>
        
        <div class="benefits-grid">
            <div class="benefit"><i class="fas fa-clock"></i><h3><?= __('Tepat Waktu', 'On Time') ?></h3><p><?= __('Driver datang lebih awal', 'Early arrival') ?></p></div>
            <div class="benefit"><i class="fas fa-car"></i><h3><?= __('Mobil Nyaman', 'Comfortable Car') ?></h3><p><?= __('AC & kursi nyaman', 'AC & comfy seats') ?></p></div>
            <div class="benefit"><i class="fas fa-id-card"></i><h3><?= __('Driver Profesional', 'Professional Driver') ?></h3><p><?= __('Berpengalaman', 'Experienced') ?></p></div>
            <div class="benefit"><i class="fas fa-tag"></i><h3><?= __('Harga Transparan', 'Transparent Price') ?></h3><p><?= __('No hidden fees', 'No hidden fees') ?></p></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>