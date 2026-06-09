<?php
// ============================================
// LIN KIM GUIDE - HALAMAN TREKKING RINJANI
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
        margin-bottom: 8px;
        color: #1e293b;
        text-align: center;
    }
    
    .package-content p {
        color: #64748b;
        margin-bottom: 12px;
        line-height: 1.4;
        text-align: center;
        font-size: 12px;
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
    
    /* ========== ITINERARY SECTION ========== */
    .itineraire {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        padding: 60px 0;
    }
    
    .itineraire .section-title {
        color: white;
        background: linear-gradient(135deg, #ffffff, #cbd5e1);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .itin-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    
    .itin-card {
        background: rgba(255,255,255,0.05);
        border-radius: 16px;
        padding: 20px;
        transition: all 0.3s ease;
    }
    
    .itin-card:hover {
        background: rgba(255,255,255,0.08);
        transform: translateY(-5px);
    }
    
    .itin-card h3 {
        color: #f59e0b;
        margin-bottom: 15px;
        font-size: 18px;
    }
    
    .itin-card ul {
        list-style: none;
    }
    
    .itin-card li {
        padding: 8px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        color: #94a3b8;
        display: flex;
        gap: 10px;
        align-items: center;
        font-size: 12px;
    }
    
    .itin-card li:last-child {
        border-bottom: none;
    }
    
    .itin-card li i {
        color: #10b981;
        width: 18px;
        font-size: 12px;
    }
    
    /* ========== INCLUDED FACILITIES SECTION ========== */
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
        font-size: 12px;
        color: #1e293b;
        font-weight: 500;
    }
    
    /* ========== PRICE TABLE SECTION ========== */
    .price-table {
        background: #f8fafc;
        padding: 50px 0;
    }
    
    .price-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        max-width: 900px;
        margin: 0 auto;
    }
    
    .price-item {
        background: white;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .price-item:hover {
        transform: translateY(-5px);
    }
    
    .price-item h3 {
        margin-bottom: 8px;
        font-size: 16px;
        color: #1e293b;
    }
    
    .price-item .price-value {
        font-size: 28px;
        font-weight: 800;
        color: #f59e0b;
        margin: 10px 0;
    }
    
    .price-item .price-note {
        font-size: 11px;
        color: #94a3b8;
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
        .itin-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .price-grid {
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
            margin-bottom: 5px !important;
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
        
        .itin-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .itin-card {
            padding: 15px !important;
        }
        
        .itin-card h3 {
            font-size: 14px !important;
            margin-bottom: 10px !important;
        }
        
        .itin-card li {
            font-size: 10px !important;
            padding: 5px 0 !important;
        }
        
        .itin-card li i {
            width: 14px !important;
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
        
        .price-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        
        .price-item {
            padding: 15px !important;
        }
        
        .price-item h3 {
            font-size: 13px !important;
        }
        
        .price-item .price-value {
            font-size: 20px !important;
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
        
        .itin-grid {
            grid-template-columns: 1fr !important;
        }
        
        .price-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>⛰️ <?= __('Trekking Gunung Rinjani', 'Mount Rinjani Trekking') ?></h1>
        <p><?= __('Taklukkan puncak tertinggi kedua di Indonesia. Nikmati pemandangan Danau Segara Anak yang memukau.', 'Conquer the second highest peak in Indonesia. Enjoy the stunning view of Segara Anak Lake.') ?></p>
    </div>
</section>

<!-- ========== PACKAGES SECTION ========== -->
<section class="packages-section">
    <div class="container">
        <h2 class="section-title"><?= __('🏕️ Paket Trekking Rinjani', '🏕️ Rinjani Trekking Packages') ?></h2>
        <p class="section-subtitle"><?= __('Pilih paket yang sesuai dengan kemampuan dan waktu Anda', 'Choose the package that suits your ability and time') ?></p>
        
        <div class="packages-grid">
            <!-- Paket 2 Hari 1 Malam -->
            <div class="package-card">
                <div class="package-image">
                    <img src="<?= SITE_URL ?>assets/images/rinjani-2d1n.jpg" alt="Rinjani 2 Hari 1 Malam" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Rinjani+2D1N'">
                </div>
                <div class="package-content">
                    <h3><?= __('2 Hari 1 Malam', '2 Days 1 Night') ?></h3>
                    <p><?= __('Pendakian ke Danau Segara Anak', 'Trek to Segara Anak Lake') ?></p>
                    <div class="package-details">
                        <div class="detail"><i class="fas fa-hiking"></i> <span><?= __('Jalur Sembalun', 'Sembalun Route') ?></span></div>
                        <div class="detail"><i class="fas fa-mountain"></i> <span><?= __('Plawangan 2.639m', 'Plawangan 2.639m') ?></span></div>
                        <div class="detail"><i class="fas fa-bed"></i> <span><?= __('Camping di Danau', 'Camping at Lake') ?></span></div>
                    </div>
                    <div class="price">Rp2.500.000</div>
                    <a href="booking.php?service=trekking-rinjani&package=<?= urlencode('2 Hari 1 Malam') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- Paket 3 Hari 2 Malam (Best Seller) -->
            <div class="package-card featured">
                <div class="package-badge">⭐ <?= __('Best Seller', 'Best Seller') ?></div>
                <div class="package-image">
                    <img src="<?= SITE_URL ?>assets/images/rinjani-3d2n.jpg" alt="Rinjani 3 Hari 2 Malam" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Rinjani+3D2N'">
                </div>
                <div class="package-content">
                    <h3><?= __('3 Hari 2 Malam', '3 Days 2 Nights') ?></h3>
                    <p><?= __('Pendakian lengkap ke Puncak', 'Complete trek to Summit') ?></p>
                    <div class="package-details">
                        <div class="detail"><i class="fas fa-hiking"></i> <span><?= __('Sembalun - Senaru', 'Sembalun - Senaru') ?></span></div>
                        <div class="detail"><i class="fas fa-mountain"></i> <span><?= __('Puncak 3.726m', 'Summit 3.726m') ?></span></div>
                        <div class="detail"><i class="fas fa-bed"></i> <span><?= __('Camping Danau', 'Lake Camping') ?></span></div>
                    </div>
                    <div class="price">Rp3.500.000</div>
                    <a href="booking.php?service=trekking-rinjani&package=<?= urlencode('3 Hari 2 Malam') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
            
            <!-- Paket 4 Hari 3 Malam -->
            <div class="package-card">
                <div class="package-image">
                    <img src="<?= SITE_URL ?>assets/images/rinjani-4d3n.jpg" alt="Rinjani 4 Hari 3 Malam" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Rinjani+4D3N'">
                </div>
                <div class="package-content">
                    <h3><?= __('4 Hari 3 Malam', '4 Days 3 Nights') ?></h3>
                    <p><?= __('Eksplorasi lebih mendalam', 'Deeper exploration') ?></p>
                    <div class="package-details">
                        <div class="detail"><i class="fas fa-hiking"></i> <span><?= __('Sembalun - Torean', 'Sembalun - Torean') ?></span></div>
                        <div class="detail"><i class="fas fa-mountain"></i> <span><?= __('Puncak + Danau', 'Summit + Lake') ?></span></div>
                        <div class="detail"><i class="fas fa-water"></i> <span><?= __('Air Terjun', 'Waterfall') ?></span></div>
                    </div>
                    <div class="price">Rp4.500.000</div>
                    <a href="booking.php?service=trekking-rinjani&package=<?= urlencode('4 Hari 3 Malam') ?>" class="btn-book">
                        <?= __('Booking →', 'Book →') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== ITINERARY SECTION ========== -->
<section class="itineraire">
    <div class="container">
        <h2 class="section-title"><?= __('🗺️ Itinerary 3 Hari 2 Malam', '🗺️ 3 Days 2 Nights Itinerary') ?></h2>
        <p class="section-subtitle"><?= __('Rute pendakian yang akan Anda lalui', 'The trekking route you will take') ?></p>
        
        <div class="itin-grid">
            <div class="itin-card">
                <h3><?= __('Hari 1', 'Day 1') ?></h3>
                <ul>
                    <li><i class="fas fa-clock"></i> 06:00 - <?= __('Pick up hotel', 'Hotel pick up') ?></li>
                    <li><i class="fas fa-car"></i> 08:00 - <?= __('Registrasi Sembalun', 'Sembalun Reg') ?></li>
                    <li><i class="fas fa-hiking"></i> 09:00 - <?= __('Start trekking', 'Start trekking') ?></li>
                    <li><i class="fas fa-utensils"></i> 12:00 - <?= __('Lunch Pos 2', 'Lunch Pos 2') ?></li>
                    <li><i class="fas fa-campground"></i> 16:00 - <?= __('Camp Plawangan', 'Camp Plawangan') ?></li>
                </ul>
            </div>
            <div class="itin-card">
                <h3><?= __('Hari 2', 'Day 2') ?></h3>
                <ul>
                    <li><i class="fas fa-clock"></i> 02:00 - <?= __('Summit attack', 'Summit attack') ?></li>
                    <li><i class="fas fa-flag-checkered"></i> 06:00 - <?= __('Puncak Rinjani', 'Rinjani Summit') ?></li>
                    <li><i class="fas fa-hiking"></i> 10:00 - <?= __('Turun ke Danau', 'Down to Lake') ?></li>
                    <li><i class="fas fa-utensils"></i> 12:00 - <?= __('Lunch & Camp', 'Lunch & Camp') ?></li>
                    <li><i class="fas fa-hot-tub"></i> 15:00 - <?= __('Air Panas', 'Hot Spring') ?></li>
                </ul>
            </div>
            <div class="itin-card">
                <h3><?= __('Hari 3', 'Day 3') ?></h3>
                <ul>
                    <li><i class="fas fa-coffee"></i> 07:00 - <?= __('Breakfast', 'Breakfast') ?></li>
                    <li><i class="fas fa-hiking"></i> 08:00 - <?= __('Trek ke Senaru', 'Trek to Senaru') ?></li>
                    <li><i class="fas fa-utensils"></i> 12:00 - <?= __('Lunch Pos 2', 'Lunch Pos 2') ?></li>
                    <li><i class="fas fa-car"></i> 15:00 - <?= __('Finish & transfer', 'Finish & transfer') ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ========== INCLUDED FACILITIES SECTION ========== -->
<section class="included">
    <div class="container">
        <h2 class="section-title"><?= __('✅ Fasilitas yang Didapat', '✅ Included Facilities') ?></h2>
        <p class="section-subtitle"><?= __('Semua fasilitas ini sudah kami siapkan untuk kenyamanan Anda', 'All these facilities are prepared for your comfort') ?></p>
        
        <div class="included-grid">
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Guide & Porter', 'Guide & Porter') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Camping Equipment', 'Camping Equipment') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Makan 3x Sehari', '3x Daily Meals') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Air Minum', 'Drinking Water') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Trekking Pole', 'Trekking Pole') ?></span></div>
            <div class="included-item"><i class="fas fa-check-circle"></i> <span><?= __('Transport PP', 'Transport PP') ?></span></div>
        </div>
    </div>
</section>

<!-- ========== PRICE TABLE SECTION ========== -->
<section class="price-table">
    <div class="container">
        <h2 class="section-title"><?= __('💰 Harga Trekking Rinjani', '💰 Rinjani Trekking Prices') ?></h2>
        <p class="section-subtitle"><?= __('Harga per orang untuk paket private trip', 'Price per person for private trip package') ?></p>
        
        <div class="price-grid">
            <div class="price-item"><h3><?= __('2 Hari 1 Malam', '2 Days 1 Night') ?></h3><div class="price-value">Rp2.500.000</div><div class="price-note"><?= __('Minimal 2 orang', 'Min 2 persons') ?></div></div>
            <div class="price-item"><h3><?= __('3 Hari 2 Malam', '3 Days 2 Nights') ?></h3><div class="price-value">Rp3.500.000</div><div class="price-note"><?= __('Minimal 2 orang', 'Min 2 persons') ?></div></div>
            <div class="price-item"><h3><?= __('4 Hari 3 Malam', '4 Days 3 Nights') ?></h3><div class="price-value">Rp4.500.000</div><div class="price-note"><?= __('Minimal 2 orang', 'Min 2 persons') ?></div></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2><?= __('🎉 Siap Menaklukkan Rinjani? 🎉', '🎉 Ready to Conquer Rinjani? 🎉') ?></h2>
        <p><?= __('Booking sekarang dan dapatkan perlengkapan trekking gratis!', 'Book now and get free trekking equipment!') ?></p>
        <a href="booking.php?service=trekking-rinjani" class="btn-primary">
            <i class="fab fa-whatsapp"></i> <?= __('Booking Sekarang', 'Book Now') ?>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>