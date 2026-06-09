<?php
require_once 'includes/config.php';
include 'includes/header.php';
?>

<style>
    .error-page {
        text-align: center;
        padding: 80px 20px;
    }
    .error-page h1 {
        font-size: 100px;
        color: #f59e0b;
        margin-bottom: 20px;
    }
    .error-page h2 {
        font-size: 32px;
        margin-bottom: 20px;
    }
    .error-page p {
        color: #64748b;
        margin-bottom: 30px;
    }
    .btn-home {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-block;
    }
</style>

<section class="error-page">
    <div class="container">
        <h1>404</h1>
        <h2><?= __('Halaman Tidak Ditemukan', 'Page Not Found') ?></h2>
        <p><?= __('Maaf, halaman yang Anda cari tidak tersedia atau sedang dalam perbaikan.', 'Sorry, the page you are looking for is not available or under maintenance.') ?></p>
        <a href="<?= SITE_URL ?>" class="btn-home">
            <i class="fas fa-home"></i> <?= __('Kembali ke Beranda', 'Back to Home') ?>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>