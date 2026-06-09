<?php
// ============================================
// LIN KIM GUIDE - HALAMAN UTAMA (ROOT)
// ============================================

require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<style>
/* ========== HERO SECTION ========== */
.hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
    position: relative;
    overflow: hidden;
    padding: 120px 0;
    text-align: center;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><path fill="rgba(245,158,11,0.05)" d="M100 0L200 200H0L100 0z"/></svg>') repeat;
    opacity: 0.3;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
    margin: 0 auto;
    padding: 0 20px;
}

.price-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 10px 24px;
    border-radius: 50px;
    margin-bottom: 30px;
    border: 1px solid rgba(255,255,255,0.2);
}

.price-highlight {
    font-size: 28px;
    font-weight: 800;
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.hero h1 {
    font-size: 56px;
    font-weight: 800;
    margin-bottom: 20px;
    background: linear-gradient(135deg, #ffffff, #cbd5e1);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.hero p {
    font-size: 20px;
    margin-bottom: 40px;
    color: #94a3b8;
}

.hero-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 50px;
}

.btn-primary {
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    color: white;
    padding: 16px 42px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    transition: 0.3s;
    box-shadow: 0 10px 30px rgba(245,158,11,0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 40px rgba(245,158,11,0.4);
}

.btn-secondary {
    background: transparent;
    border: 2px solid #f59e0b;
    color: #f59e0b;
    padding: 14px 38px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-secondary:hover {
    background: rgba(245,158,11,0.1);
    transform: translateY(-3px);
}

.trust-badges {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.trust-badges span {
    font-size: 14px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 8px;
}

.trust-badges i {
    color: #10b981;
    font-size: 18px;
}

/* ========== SERVICES SECTION ========== */
.services {
    padding: 80px 0;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
}

.section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 16px;
    background: linear-gradient(135deg, #1e293b, #0f172a);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.section-subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 40px;
    font-size: 16px;
}

/* GRID 3 KOLOM - DESKTOP */
.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

/* SERVICE CARD */
.service-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: 0.4s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.service-image {
    width: 100%;
    height: 180px;
    overflow: hidden;
    flex-shrink: 0;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.service-card:hover .service-image img {
    transform: scale(1.05);
}

.service-icon {
    font-size: 40px;
    text-align: center;
    margin-top: -25px;
    margin-bottom: 8px;
    position: relative;
    z-index: 2;
    background: white;
    width: 65px;
    height: 65px;
    line-height: 65px;
    border-radius: 50%;
    margin-left: auto;
    margin-right: auto;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.service-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
    padding: 0 12px;
    text-align: center;
    color: #1e293b;
    line-height: 1.3;
    min-height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.service-card p {
    color: #64748b;
    padding: 0 12px;
    margin-bottom: 10px;
    line-height: 1.4;
    text-align: center;
    font-size: 13px;
    min-height: 36px;
}

.service-price {
    font-size: 18px;
    font-weight: 800;
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin: 8px 0;
    text-align: center;
}

.btn-service {
    display: block;
    background: #f1f5f9;
    color: #1e293b;
    padding: 10px 16px;
    margin: 5px 12px 16px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    transition: 0.3s;
    font-size: 13px;
}

.btn-service:hover {
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    color: white;
}

/* ========== RESPONSIVE: 2 KOLOM DI HP ========== */
@media (max-width: 992px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
}

@media (max-width: 768px) {
    .hero { padding: 60px 0; }
    .hero h1 { font-size: 28px; }
    .hero p { font-size: 14px; }
    .price-highlight { font-size: 20px; }
    .btn-primary, .btn-secondary { padding: 12px 24px; font-size: 14px; }
    .trust-badges span { font-size: 11px; }
    .section-title { font-size: 28px; }
    .section-subtitle { font-size: 14px; margin-bottom: 30px; }
    
    .services-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 15px !important;
    }
    
    .service-image {
        height: 120px !important;
    }
    
    .service-icon {
        width: 45px !important;
        height: 45px !important;
        line-height: 45px !important;
        font-size: 22px !important;
        margin-top: -18px !important;
        margin-bottom: 5px !important;
    }
    
    .service-card h3 {
        font-size: 13px !important;
        min-height: 38px !important;
        padding: 0 6px !important;
        margin-bottom: 4px !important;
    }
    
    .service-card p {
        font-size: 10px !important;
        padding: 0 6px !important;
        margin-bottom: 6px !important;
        min-height: 28px !important;
    }
    
    .service-price {
        font-size: 12px !important;
        margin: 3px 0 !important;
    }
    
    .btn-service {
        padding: 6px 10px !important;
        font-size: 10px !important;
        margin: 4px 8px 12px !important;
    }
}

@media (max-width: 480px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
    }
    
    .service-image {
        height: 100px !important;
    }
    
    .service-icon {
        width: 40px !important;
        height: 40px !important;
        line-height: 40px !important;
        font-size: 18px !important;
        margin-top: -15px !important;
    }
    
    .service-card h3 {
        font-size: 11px !important;
        min-height: 32px !important;
    }
    
    .service-card p {
        font-size: 9px !important;
        min-height: 24px !important;
    }
    
    .service-price {
        font-size: 10px !important;
    }
    
    .btn-service {
        padding: 4px 8px !important;
        font-size: 9px !important;
    }
}

/* ========== FEATURES SECTION ========== */
.features {
    padding: 80px 0;
    background: linear-gradient(135deg, #0f172a, #1e293b);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.feature {
    text-align: center;
    padding: 30px;
    background: rgba(255,255,255,0.05);
    border-radius: 20px;
    transition: 0.3s;
}

.feature:hover {
    background: rgba(255,255,255,0.1);
    transform: translateY(-5px);
}

.feature i {
    font-size: 45px;
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 15px;
}

.feature h3 {
    margin-bottom: 10px;
    color: white;
    font-size: 18px;
}

.feature p {
    color: #94a3b8;
    font-size: 13px;
}

/* ========== TESTIMONIALS SLIDER ========== */
.testimonials {
    padding: 80px 0;
    background: linear-gradient(135deg, #ffffff, #f8fafc);
}

.testimonial-slider-container {
    position: relative;
    max-width: 900px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 24px;
}

.testimonial-slider {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.testimonial-card {
    flex: 0 0 100%;
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin: 0 10px;
    text-align: center;
}

.stars {
    color: #fbbf24;
    margin-bottom: 15px;
    font-size: 16px;
}

.testimonial-card p {
    font-style: italic;
    margin-bottom: 15px;
    color: #475569;
    line-height: 1.6;
    font-size: 14px;
}

.slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    background: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.slider-btn:hover {
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    color: white;
}

.prev-btn { left: -15px; }
.next-btn { right: -15px; }

.slider-dots {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 25px;
}

.dot {
    width: 10px;
    height: 10px;
    background: #cbd5e1;
    border-radius: 50%;
    cursor: pointer;
    transition: 0.3s;
}

.dot.active {
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    width: 25px;
    border-radius: 10px;
}

/* ========== FAQ SECTION ========== */
.faq {
    padding: 80px 0;
    background: linear-gradient(135deg, #0f172a, #1e293b);
}

.faq-grid {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: rgba(255,255,255,0.05);
    border-radius: 16px;
    margin-bottom: 15px;
    padding: 20px 25px;
    cursor: pointer;
    border: 1px solid rgba(255,255,255,0.1);
}

.faq-question {
    font-weight: 600;
    font-size: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.faq-question i {
    color: #f59e0b;
    transition: 0.3s;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    display: none;
    margin-top: 15px;
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.6;
}

.faq-item.active .faq-answer {
    display: block;
}

/* ========== CTA SECTION ========== */
.cta {
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    text-align: center;
    padding: 60px 0;
    position: relative;
    overflow: hidden;
}

.cta::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: pulse 8s ease infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.3; }
}

.cta h2 {
    font-size: 32px;
    margin-bottom: 20px;
    color: white;
    position: relative;
    z-index: 1;
}

.cta .btn-primary {
    background: white;
    color: #f59e0b;
    box-shadow: none;
    position: relative;
    z-index: 1;
}

.cta .btn-primary:hover {
    background: #1e293b;
    color: white;
}

/* ========== RESPONSIVE HERO ========== */
@media (max-width: 768px) {
    .features-grid { grid-template-columns: 1fr; }
    .prev-btn { left: -5px; }
    .next-btn { right: -5px; }
    .slider-btn { width: 30px; height: 30px; font-size: 12px; }
    .faq-question { font-size: 14px; }
    .faq-item { padding: 15px 18px; }
    .cta h2 { font-size: 24px; }
    .cta { padding: 40px 0; }
}
</style>

<!-- ========== HERO SECTION ========== -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="price-badge">
                <i class="fas fa-gem"></i> <?= __('Mulai dari', 'Starting from') ?>
                <span class="price-highlight">Rp 150.000</span>
                <i class="fas fa-tag"></i>
            </div>
            <h1><?= __('Lin Kim Guide', 'Lin Kim Guide') ?><br><?= __('Wisata Lombok & Bali', 'Lombok & Bali Tours') ?></h1>
            <p><?= __('Speedboat ke Gili • Snorkeling • Trekking Rinjani • Airport Pickup', 'Speedboat to Gili • Snorkeling • Trekking Rinjani • Airport Pickup') ?></p>
            <div class="hero-buttons">
                <a href="booking.php" class="btn-primary">
                    <i class="fab fa-whatsapp"></i> <?= __('Booking Sekarang', 'Book Now') ?>
                </a>
                <a href="#services" class="btn-secondary">
                    <?= __('Lihat Layanan', 'See Services') ?> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="trust-badges">
                <span><i class="fas fa-check-circle"></i> <?= __('Garansi Harga Terbaik', 'Best Price Guarantee') ?></span>
                <span><i class="fas fa-clock"></i> <?= __('Respon Cepat 24/7', 'Fast Response 24/7') ?></span>
                <span><i class="fas fa-shield-alt"></i> <?= __('Guide Berpengalaman', 'Experienced Guide') ?></span>
                <span><i class="fas fa-smile"></i> <?= __('+1000 Pelanggan Puas', '+1000 Happy Customers') ?></span>
            </div>
        </div>
    </div>
</section>

<!-- ========== SERVICES SECTION ========== -->
<section id="services" class="services">
    <div class="container">
        <h2 class="section-title"><?= __('✨ Layanan Unggulan Kami ✨', '✨ Our Premium Services ✨') ?></h2>
        <p class="section-subtitle"><?= __('Nikmati pengalaman wisata terbaik bersama Lin Kim Guide', 'Enjoy the best travel experience with Lin Kim Guide') ?></p>
        
        <div class="services-grid">
            <!-- Speedboat -->
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= SITE_URL ?>assets/images/speedboat.jpg" alt="Speedboat Carter" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Speedboat'">
                </div>
                <h3><?= __('Speedboat Carter', 'Speedboat Charter') ?></h3>
                <p><?= __('Perjalanan cepat 30-45 menit ke Gili', 'Fast trip 30-45 min to Gili') ?></p>
                <div class="service-price"><?= __('Mulai', 'Start') ?> Rp1.000.000</div>
                <a href="speedboat.php" class="btn-service"><?= __('Detail →', 'Details →') ?></a>
            </div>
            
            <!-- Snorkeling -->
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= SITE_URL ?>assets/images/snorkeling.jpg" alt="Snorkeling Trip" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Snorkeling'">
                </div>
                <h3><?= __('Snorkeling Trip', 'Snorkeling Trip') ?></h3>
                <p><?= __('Sunset & Sunrise Trip + GoPro', 'Sunset & Sunrise Trip + GoPro') ?></p>
                <div class="service-price"><?= __('Mulai', 'Start') ?> Rp1.200.000</div>
                <a href="snorkeling.php" class="btn-service"><?= __('Detail →', 'Details →') ?></a>
            </div>
            
            <!-- Trekking Rinjani -->
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= SITE_URL ?>assets/images/rinjani.jpg" alt="Trekking Rinjani" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Rinjani'">
                </div>
                <h3><?= __('Trekking Rinjani', 'Trekking Rinjani') ?></h3>
                <p><?= __('Pendakian 2D1N & 3D2N', 'Trekking 2D1N & 3D2N') ?></p>
                <div class="service-price"><?= __('Mulai', 'Start') ?> Rp2.500.000</div>
                <a href="trekking-rinjani.php" class="btn-service"><?= __('Detail →', 'Details →') ?></a>
            </div>
            
            <!-- Airport Pickup -->
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= SITE_URL ?>assets/images/airport-pickup.jpg" alt="Airport Pickup" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Airport+Pickup'">
                </div>
                <h3><?= __('Airport Pickup', 'Airport Pickup') ?></h3>
                <p><?= __('Antar jemput Bandara Lombok', 'Lombok Airport Transfer') ?></p>
                <div class="service-price"><?= __('Mulai', 'Start') ?> Rp200.000</div>
                <a href="airport-pickup.php" class="btn-service"><?= __('Detail →', 'Details →') ?></a>
            </div>
            
            <!-- Sasak Tour -->
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= SITE_URL ?>assets/images/sasak-tour.jpg" alt="Sasak Tour" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Sasak+Tour'">
                </div>
                <h3><?= __('Sasak Tour', 'Sasak Tour') ?></h3>
                <p><?= __('Wisata budaya Suku Sasak', 'Sasak Cultural Tour') ?></p>
                <div class="service-price"><?= __('Mulai', 'Start') ?> Rp1.800.000</div>
                <a href="tour-sasak.php" class="btn-service"><?= __('Detail →', 'Details →') ?></a>
            </div>
            
            <!-- Pink Beach Tour -->
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= SITE_URL ?>assets/images/pink-beach.jpg" alt="Pink Beach" loading="lazy" onerror="this.src='https://placehold.co/400x250/0a4a6e/white?text=Pink+Beach'">
                </div>
                <h3><?= __('Pink Beach Tour', 'Pink Beach Tour') ?></h3>
                <p><?= __('One Day Tour Pantai Pink', 'One Day Pink Beach Tour') ?></p>
                <div class="service-price"><?= __('Mulai', 'Start') ?> Rp2.500.000</div>
                <a href="tour-pink-beach.php" class="btn-service"><?= __('Detail →', 'Details →') ?></a>
            </div>
        </div>
    </div>
</section>

<!-- ========== FEATURES SECTION ========== -->
<section class="features">
    <div class="container">
        <h2 class="section-title"><?= __('⭐ Kenapa Pilih Lin Kim Guide? ⭐', '⭐ Why Choose Lin Kim Guide? ⭐') ?></h2>
        <p class="section-subtitle"><?= __('Lebih dari 1000+ pelanggan puas dengan layanan kami', 'More than 1000+ satisfied customers with our service') ?></p>
        
        <div class="features-grid">
            <div class="feature"><i class="fas fa-medal"></i><h3><?= __('Berpengalaman 5+ Tahun', '5+ Years Experience') ?></h3><p><?= __('Sudah melayani ribuan wisatawan', 'Served thousands of tourists') ?></p></div>
            <div class="feature"><i class="fas fa-tag"></i><h3><?= __('Harga Terbaik', 'Best Price') ?></h3><p><?= __('Garansi termurah, no hidden fee', 'Best price guarantee, no hidden fees') ?></p></div>
            <div class="feature"><i class="fas fa-clock"></i><h3><?= __('Respon Cepat 24/7', 'Fast Response 24/7') ?></h3><p><?= __('Customer service online 24 jam', '24/7 customer service') ?></p></div>
            <div class="feature"><i class="fas fa-shield-alt"></i><h3><?= __('Aman & Terpercaya', 'Safe & Trusted') ?></h3><p><?= __('Berlisensi resmi & berasuransi', 'Officially licensed & insured') ?></p></div>
        </div>
    </div>
</section>

<!-- ========== TESTIMONIALS SECTION ========== -->
<section class="testimonials">
    <div class="container">
        <h2 class="section-title"><?= __('💬 Apa Kata Pelanggan Kami? 💬', '💬 What Our Customers Say? 💬') ?></h2>
        <div class="testimonial-slider-container">
            <div class="testimonial-slider" id="testimonialSlider">
                <div class="testimonial-card"><div class="stars">★★★★★</div><p>"Speedboat nya nyaman dan tepat waktu. Snorkeling lihat banyak penyu. Recommended!"</p><h4>- Budi Santoso</h4><span>Jakarta</span></div>
                <div class="testimonial-card"><div class="stars">★★★★★</div><p>"Private boat dari Lombok ke Sanur sangat eksklusif. Crew ramah. Makasih Lin Kim Guide!"</p><h4>- Sarah Wijaya</h4><span>Surabaya</span></div>
                <div class="testimonial-card"><div class="stars">★★★★★</div><p>"Trekking Rinjani 2D1N terorganisir dengan baik. Guide expert. Worth it!"</p><h4>- Michael Tan</h4><span>Singapore</span></div>
            </div>
            <button class="slider-btn prev-btn" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
            <button class="slider-btn next-btn" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
            <div class="slider-dots" id="sliderDots"></div>
        </div>
    </div>
</div>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2><?= __('🎉 Siap Liburan ke Lombok & Bali? 🎉', '🎉 Ready for Vacation to Lombok & Bali? 🎉') ?></h2>
        <a href="booking.php" class="btn-primary">
            <i class="fab fa-whatsapp"></i> <?= __('Booking Sekarang', 'Book Now') ?>
        </a>
    </div>
</section>

<script>
// Testimonial Slider
const slider = document.getElementById('testimonialSlider');
const slides = document.querySelectorAll('.testimonial-card');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const dotsContainer = document.getElementById('sliderDots');

let currentIndex = 0;
let autoSlideInterval;
const slideCount = slides.length;

function createDots() {
    dotsContainer.innerHTML = '';
    for (let i = 0; i < slideCount; i++) {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (i === currentIndex) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(i));
        dotsContainer.appendChild(dot);
    }
}

function updateDots() {
    const dots = document.querySelectorAll('.dot');
    dots.forEach((dot, index) => {
        if (index === currentIndex) dot.classList.add('active');
        else dot.classList.remove('active');
    });
}

function goToSlide(index) {
    if (index < 0) index = slideCount - 1;
    if (index >= slideCount) index = 0;
    currentIndex = index;
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
    updateDots();
    resetAutoSlide();
}

function nextSlide() { goToSlide(currentIndex + 1); }
function prevSlide() { goToSlide(currentIndex - 1); }

function startAutoSlide() { autoSlideInterval = setInterval(() => nextSlide(), 5000); }
function stopAutoSlide() { if (autoSlideInterval) clearInterval(autoSlideInterval); }
function resetAutoSlide() { stopAutoSlide(); startAutoSlide(); }

prevBtn.addEventListener('click', () => { stopAutoSlide(); prevSlide(); startAutoSlide(); });
nextBtn.addEventListener('click', () => { stopAutoSlide(); nextSlide(); startAutoSlide(); });
slider.addEventListener('mouseenter', stopAutoSlide);
slider.addEventListener('mouseleave', startAutoSlide);

createDots();
startAutoSlide();

// FAQ toggle
const faqItems = document.querySelectorAll('.faq-item');
faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    if (question) {
        question.addEventListener('click', () => item.classList.toggle('active'));
    }
});
</script>

<?php include 'includes/footer.php'; ?>