<?php
// ============================================
// LIN KIM GUIDE - FOOTER
// Digunakan di semua halaman
// ============================================
?>

</main>

<footer class="footer" style="background: #0f172a; padding: 60px 0 30px; border-top: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
        <div class="footer-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <h4 style="color: white; margin-bottom: 20px; font-size: 18px;">🏝️ Lin Kim Guide</h4>
                <p style="color: #94a3b8; line-height: 1.7;"><?= __('Layanan speedboat, snorkeling, private boat, tour wisata terbaik di Lombok & Bali. Berpengalaman 5+ tahun dengan ribuan pelanggan puas.', 'Best speedboat, snorkeling, private boat, tour packages in Lombok & Bali. 5+ years experience with thousands of satisfied customers.') ?></p>
                <div class="social-links" style="display: flex; gap: 15px; margin-top: 20px;">
                    <a href="#" style="width: 40px; height: 40px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;"><i class="fab fa-instagram" style="color: white;"></i></a>
                    <a href="#" style="width: 40px; height: 40px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;"><i class="fab fa-facebook" style="color: white;"></i></a>
                    <a href="#" style="width: 40px; height: 40px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;"><i class="fab fa-tiktok" style="color: white;"></i></a>
                    <a href="#" style="width: 40px; height: 40px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;"><i class="fab fa-youtube" style="color: white;"></i></a>
                </div>
            </div>
            <div>
                <h4 style="color: white; margin-bottom: 20px; font-size: 18px;"><?= __('📞 Kontak', '📞 Contact') ?></h4>
                <p style="color: #94a3b8; margin-bottom: 10px;"><i class="fab fa-whatsapp" style="color: #25D366; width: 25px;"></i> +62 <?= SITE_PHONE ?></p>
                <p style="color: #94a3b8; margin-bottom: 10px;"><i class="fas fa-envelope" style="width: 25px;"></i> <?= SITE_EMAIL ?></p>
                <p style="color: #94a3b8;"><i class="fas fa-map-marker-alt" style="width: 25px;"></i> <?= SITE_ADDRESS ?></p>
            </div>
            <div>
                <h4 style="color: white; margin-bottom: 20px; font-size: 18px;"><?= __('🕒 Jam Operasional', '🕒 Hours') ?></h4>
                <p style="color: #94a3b8; margin-bottom: 5px;"><?= __('Senin - Minggu', 'Monday - Sunday') ?></p>
                <p style="color: #94a3b8; font-weight: bold; font-size: 18px;">08:00 - 20:00 WITA</p>
                <p style="color: #94a3b8; margin-top: 10px;"><?= __('24/7 Online untuk booking via WhatsApp', '24/7 Online for WhatsApp booking') ?></p>
            </div>
            <div>
                <h4 style="color: white; margin-bottom: 20px; font-size: 18px;"><?= __('🌟 Layanan Kami', 'Our Services') ?></h4>
                <p style="margin-bottom: 8px;"><a href="<?= SITE_URL ?>speedboat.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;"><?= __('Speedboat Carter', 'Speedboat Charter') ?></a></p>
                <p style="margin-bottom: 8px;"><a href="<?= SITE_URL ?>snorkeling.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;"><?= __('Snorkeling Trip', 'Snorkeling Trip') ?></a></p>
                <p style="margin-bottom: 8px;"><a href="<?= SITE_URL ?>tour-sasak.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;"><?= __('Sasak Tour', 'Sasak Tour') ?></a></p>
                <p><a href="<?= SITE_URL ?>tour-pantai-pink.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;"><?= __('Pink Beach Tour', 'Pink Beach Tour') ?></a></p>
            </div>
        </div>
        <div class="copyright" style="text-align: center; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); color: #64748b; font-size: 14px;">
            <p>&copy; <?= date('Y') ?> Lin Kim Guide. <?= __('All Rights Reserved.', 'Hak Cipta Dilindungi.') ?> | <?= __('Didesain dengan', 'Designed with') ?> <i class="fas fa-heart" style="color: #ef4444;"></i> <?= __('untuk pengalaman wisata terbaik', 'for the best travel experience') ?></p>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/<?= SITE_PHONE ?>?text=Halo%20Lin%20Kim%20Guide%2C%20saya%20mau%20booking" class="floating-wa" target="_blank" rel="noopener noreferrer">
    <i class="fab fa-whatsapp"></i>
</a>

<script>
    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // FAQ toggle (jika ada di halaman)
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(function(item) {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', function() {
                item.classList.toggle('active');
            });
        }
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                    if (navMenu) {
                        navMenu.classList.remove('active');
                    }
                }
            }
        });
    });
</script>

</body>
</html>