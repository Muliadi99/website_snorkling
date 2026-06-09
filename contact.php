<?php
// ============================================
// LIN KIM GUIDE - HALAMAN KONTAK
// SEO OPTIMIZED | MOBILE FRIENDLY
// ============================================

require_once 'includes/config.php';
include 'includes/header.php';

// Proses form kontak jika ada pengiriman
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');
    $subject = clean_input($_POST['subject'] ?? '');
    $message = clean_input($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = __('Mohon isi semua field yang wajib diisi.', 'Please fill in all required fields.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = __('Email tidak valid.', 'Invalid email address.');
    } else {
        // Kirim email (opsional - sesuaikan dengan konfigurasi server)
        $to = SITE_EMAIL;
        $email_subject = "Pesan dari $name - $subject";
        $email_body = "Nama: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Telepon: $phone\n";
        $email_body .= "Pesan:\n$message\n";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        // Simpan ke database jika diperlukan (opsional)
        
        $success_message = __('Terima kasih! Pesan Anda telah kami terima. Kami akan menghubungi Anda segera.', 'Thank you! Your message has been received. We will contact you soon.');
        
        // Reset form
        $_POST = array();
    }
}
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
    
    /* ========== CONTENT SECTION ========== */
    .contact-content {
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
    
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    @media (min-width: 992px) {
        .contact-grid {
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }
    }
    
    /* ========== CONTACT INFO CARD ========== */
    .contact-info {
        background: white;
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    
    .contact-info h2 {
        font-size: 24px;
        margin-bottom: 25px;
        color: #1e293b;
        border-left: 4px solid #f59e0b;
        padding-left: 15px;
    }
    
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        padding: 20px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        width: 55px;
        height: 55px;
        background: #fef3c7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .info-icon i {
        font-size: 24px;
        color: #f59e0b;
    }
    
    .info-details h3 {
        font-size: 18px;
        margin-bottom: 8px;
        color: #1e293b;
    }
    
    .info-details p, .info-details a {
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
        line-height: 1.6;
        transition: 0.3s;
    }
    
    .info-details a:hover {
        color: #f59e0b;
    }
    
    /* ========== SOCIAL LINKS ========== */
    .social-section {
        margin-top: 30px;
    }
    
    .social-section h3 {
        font-size: 18px;
        margin-bottom: 15px;
        color: #1e293b;
    }
    
    .social-icons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .social-icon {
        width: 45px;
        height: 45px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .social-icon i {
        font-size: 20px;
        color: #1e293b;
    }
    
    .social-icon:hover {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        transform: translateY(-3px);
    }
    
    .social-icon:hover i {
        color: white;
    }
    
    /* ========== MAP SECTION ========== */
    .map-section {
        margin-top: 25px;
    }
    
    .map-section h3 {
        font-size: 18px;
        margin-bottom: 15px;
        color: #1e293b;
    }
    
    .map-container {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .map-container iframe {
        width: 100%;
        height: 250px;
        border: 0;
        display: block;
    }
    
    /* ========== CONTACT FORM ========== */
    .contact-form {
        background: white;
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    
    .contact-form h2 {
        font-size: 24px;
        margin-bottom: 25px;
        color: #1e293b;
        border-left: 4px solid #f59e0b;
        padding-left: 15px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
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
    
    .btn-submit {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 14px 30px;
        border-radius: 50px;
        border: none;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(245,158,11,0.3);
    }
    
    /* ========== ALERT MESSAGES ========== */
    .alert {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }
    
    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }
    
    /* ========== FAQ SECTION ========== */
    .faq-section {
        padding: 60px 0;
        background: #f8fafc;
    }
    
    .faq-grid {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: white;
        border-radius: 14px;
        margin-bottom: 15px;
        padding: 20px 25px;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .faq-item:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .faq-question {
        font-weight: 600;
        font-size: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #1e293b;
    }
    
    .faq-question i {
        color: #f59e0b;
        transition: transform 0.3s ease;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        display: none;
        margin-top: 15px;
        color: #64748b;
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
    }
    
    .cta h2 {
        color: white;
        margin-bottom: 20px;
        font-size: 28px;
    }
    
    .cta .btn-primary {
        background: white;
        color: #f59e0b;
        padding: 14px 40px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
    }
    
    .cta .btn-primary:hover {
        background: #1e293b;
        color: white;
        transform: translateY(-3px);
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-hero { padding: 40px 0; }
        .page-hero h1 { font-size: 28px; }
        .section-title { font-size: 24px; }
        .contact-content { padding: 40px 0; }
        .contact-info, .contact-form { padding: 25px; }
        .info-item { gap: 15px; }
        .info-icon { width: 45px; height: 45px; }
        .info-icon i { font-size: 20px; }
        .faq-item { padding: 15px 20px; }
        .faq-question { font-size: 14px; }
    }
</style>

<!-- ========== HERO SECTION ========== -->
<section class="page-hero">
    <div class="container">
        <h1>📞 <?= __('Hubungi Kami', 'Contact Us') ?></h1>
        <p><?= __('Ada pertanyaan atau ingin booking layanan? Silakan hubungi kami melalui form di bawah atau langsung chat WhatsApp.', 'Have questions or want to book a service? Please contact us via the form below or chat directly on WhatsApp.') ?></p>
    </div>
</section>

<!-- ========== CONTACT CONTENT ========== -->
<section class="contact-content">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info">
                <h2><?= __('Informasi Kontak', 'Contact Information') ?></h2>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-details">
                        <h3><?= __('Alamat', 'Address') ?></h3>
                        <p><?= SITE_ADDRESS ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="info-details">
                        <h3><?= __('Telepon & WhatsApp', 'Phone & WhatsApp') ?></h3>
                        <p><a href="tel:+62<?= SITE_PHONE ?>">+62 <?= SITE_PHONE ?></a></p>
                        <p><a href="https://wa.me/<?= SITE_PHONE ?>"><?= __('Chat via WhatsApp', 'Chat via WhatsApp') ?></a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-details">
                        <h3><?= __('Email', 'Email') ?></h3>
                        <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-details">
                        <h3><?= __('Jam Operasional', 'Operating Hours') ?></h3>
                        <p><?= __('Senin - Minggu', 'Monday - Sunday') ?></p>
                        <p><strong>08:00 - 20:00 WITA</strong></p>
                        <p><?= __('24/7 Online untuk booking via WhatsApp', '24/7 Online for WhatsApp booking') ?></p>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="social-section">
                    <h3><?= __('Ikuti Kami', 'Follow Us') ?></h3>
                    <div class="social-icons">
                        <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" class="social-icon"><i class="fab fa-facebook"></i></a>
                        <a href="<?= SOCIAL_TIKTOK ?>" target="_blank" class="social-icon"><i class="fab fa-tiktok"></i></a>
                        <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Google Maps -->
                <div class="map-section">
                    <h3><?= __('Lokasi Kami', 'Our Location') ?></h3>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3946.9530286608774!2d116.07661467406038!3d-8.40627428483688!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dcddd185591ffa5%3A0x739311dadbc881a3!2sAritrip%20speedboat%20Gili!5e0!3m2!1sen!2sid!4v1778561128820!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form">
                <h2><?= __('Kirim Pesan', 'Send Message') ?></h2>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?= $success_message ?></div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error"><?= $error_message ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('Nama Lengkap', 'Full Name') ?> <span class="required">*</span></label>
                            <input type="text" name="name" placeholder="<?= __('Masukkan nama Anda', 'Enter your name') ?>" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label><?= __('Email', 'Email') ?> <span class="required">*</span></label>
                            <input type="email" name="email" placeholder="<?= __('Masukkan email Anda', 'Enter your email') ?>" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('Nomor Telepon', 'Phone Number') ?></label>
                            <input type="tel" name="phone" placeholder="<?= __('Masukkan nomor telepon', 'Enter your phone number') ?>" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label><?= __('Subjek', 'Subject') ?></label>
                            <select name="subject">
                                <option value=""><?= __('Pilih subjek', 'Select subject') ?></option>
                                <option value="Booking" <?= (($_POST['subject'] ?? '') == 'Booking') ? 'selected' : '' ?>><?= __('Booking Layanan', 'Booking Service') ?></option>
                                <option value="Informasi" <?= (($_POST['subject'] ?? '') == 'Informasi') ? 'selected' : '' ?>><?= __('Informasi Layanan', 'Service Information') ?></option>
                                <option value="Keluhan" <?= (($_POST['subject'] ?? '') == 'Keluhan') ? 'selected' : '' ?>><?= __('Keluhan / Saran', 'Complaint / Suggestion') ?></option>
                                <option value="Kerjasama" <?= (($_POST['subject'] ?? '') == 'Kerjasama') ? 'selected' : '' ?>><?= __('Kerjasama', 'Partnership') ?></option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><?= __('Pesan', 'Message') ?> <span class="required">*</span></label>
                        <textarea name="message" rows="5" placeholder="<?= __('Tulis pesan Anda di sini...', 'Write your message here...') ?>" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> <?= __('Kirim Pesan', 'Send Message') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ========== FAQ SECTION ========== -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">❓ <?= __('Pertanyaan Umum', 'Frequently Asked Questions') ?></h2>
        <p class="section-subtitle"><?= __('Informasi yang sering ditanyakan seputar layanan kami', 'Information frequently asked about our services') ?></p>
        
        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-question"><?= __('Bagaimana cara booking layanan?', 'How to book a service?') ?> <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer"><p><?= __('Anda bisa booking langsung melalui WhatsApp di nomor +62 <?= SITE_PHONE ?> atau melalui form kontak di atas.', 'You can book directly via WhatsApp at +62 <?= SITE_PHONE ?> or via the contact form above.') ?></p></div>
            </div>
            <div class="faq-item">
                <div class="faq-question"><?= __('Apakah ada biaya tambahan?', 'Are there any additional fees?') ?> <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer"><p><?= __('Tidak ada biaya tersembunyi. Harga yang kami tawarkan sudah termasuk semua yang tertera di paket.', 'There are no hidden fees. The price we offer includes everything listed in the package.') ?></p></div>
            </div>
            <div class="faq-item">
                <div class="faq-question"><?= __('Berapa lama respon dari customer service?', 'How long does customer service respond?') ?> <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer"><p><?= __('Kami akan merespon pesan Anda dalam waktu kurang dari 30 menit di jam operasional.', 'We will respond to your message within 30 minutes during operating hours.') ?></p></div>
            </div>
            <div class="faq-item">
                <div class="faq-question"><?= __('Apakah bisa booking untuk hari ini?', 'Can I book for today?') ?> <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer"><p><?= __('Ya, bisa. Silakan hubungi kami via WhatsApp untuk ketersediaan jadwal terbaru.', 'Yes, you can. Please contact us via WhatsApp for latest schedule availability.') ?></p></div>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <h2>🎉 <?= __('Butuh Bantuan? Langsung Chat Kami!', 'Need Help? Chat With Us!') ?> 🎉</h2>
        <a href="https://wa.me/<?= SITE_PHONE ?>?text=Halo%20Lin%20Kim%20Guide%2C%20saya%20mau%20bertanya%20tentang%20layanan" class="btn-primary" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp"></i> <?= __('Chat via WhatsApp', 'Chat via WhatsApp') ?>
        </a>
    </div>
</section>

<script>
    // FAQ toggle
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', () => {
                item.classList.toggle('active');
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>