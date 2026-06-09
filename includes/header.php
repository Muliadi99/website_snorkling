<?php
// ============================================
// LIN KIM GUIDE - HEADER
// Digunakan di semua halaman
// SEO Optimized | Multi Language
// ============================================

// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Multi language
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'id');
$_SESSION['lang'] = $lang;

// Fungsi multi language
if (!function_exists('__')) {
    function __($id, $en) {
        global $lang;
        return $lang == 'id' ? $id : $en;
    }
}

// Dynamic meta berdasarkan halaman
$page_name = basename($_SERVER['PHP_SELF'], '.php');

// Meta titles
$page_titles = [
    'index' => ['id' => 'Lin Kim Guide - Speedboat, Snorkeling & Private Boat Lombok Bali', 'en' => 'Lin Kim Guide - Speedboat, Snorkeling & Private Boat Lombok Bali'],
    'speedboat' => ['id' => 'Speedboat Carter Lombok ke Gili - Harga Murah | Lin Kim Guide', 'en' => 'Speedboat Charter Lombok to Gili - Best Price | Lin Kim Guide'],
    'snorkeling' => ['id' => 'Paket Snorkeling Gili & Lombok - Lihat Penyu | Lin Kim Guide', 'en' => 'Snorkeling Package Gili & Lombok - See Turtles | Lin Kim Guide'],
    'trekking-rinjani' => ['id' => 'Trekking Rinjani 2D1N & 3D2N - Open Trip & Private | Lin Kim Guide', 'en' => 'Trekking Rinjani 2D1N & 3D2N - Open Trip & Private | Lin Kim Guide'],
    'airport-pickup' => ['id' => 'Airport Pickup Lombok - Antar Jemput Bandara | Lin Kim Guide', 'en' => 'Airport Pickup Lombok - Airport Transfer | Lin Kim Guide'],
    'tour-sasak' => ['id' => 'Sasak Tour - Wisata Budaya Lombok | Lin Kim Guide', 'en' => 'Sasak Tour - Lombok Cultural Tour | Lin Kim Guide'],
    'tour-pink-beach' => ['id' => 'One Day Tour Pantai Pink Lombok | Lin Kim Guide', 'en' => 'One Day Tour Pink Beach Lombok | Lin Kim Guide'],
    'tour-senaru-sembalun' => ['id' => 'Tour Senaru Waterfall & Sembalun Village | Lin Kim Guide', 'en' => 'Senaru Waterfall & Sembalun Village Tour | Lin Kim Guide'],
    'contact' => ['id' => 'Kontak Lin Kim Guide - Hubungi Kami', 'en' => 'Contact Lin Kim Guide - Contact Us']
];

$title = isset($page_titles[$page_name][$lang]) ? $page_titles[$page_name][$lang] : $page_titles['index'][$lang];
?>
<!DOCTYPE html>
<html lang="<?= $lang == 'id' ? 'id-ID' : 'en-US' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= $title ?></title>
    <meta name="description" content="Lin Kim Guide - Layanan speedboat ke Gili, snorkeling murah, private boat Lombok ke Bali, trekking Rinjani, dan airport pickup. Harga terbaik dan terpercaya.">
    <meta name="keywords" content="lin kim guide, speedboat lombok, snorkeling gili, trekking rinjani, sasak tour, pink beach lombok">
    <meta name="author" content="Lin Kim Guide">
    <meta name="robots" content="index, follow">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?= SITE_URL . $page_name ?>.php">
    <link rel="alternate" hreflang="id" href="<?= SITE_URL . $page_name ?>.php?lang=id">
    <link rel="alternate" hreflang="en" href="<?= SITE_URL . $page_name ?>.php?lang=en">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $title ?>">
    <meta property="og:locale" content="<?= $lang == 'id' ? 'id_ID' : 'en_US' ?>">
    <meta property="og:site_name" content="Lin Kim Guide">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= SITE_URL ?>assets/images/favicon.ico">
<link rel="shortcut icon" href="<?= SITE_URL ?>assets/images/favicon.ico">
    <link rel="shortcut icon" href="<?= SITE_URL ?>assets/images/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= SITE_URL ?>assets/images/apple-touch-icon.png">
    
    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Schema.org -->
    <?php include 'seo-schema.php'; ?>
    
    <style>
        /* ========== GLOBAL STYLE ========== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%); color: #1a2a3a; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        
        /* ========== HEADER ========== */
        .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            gap: 20px;
            flex-wrap: wrap;
            position: relative;
        }
        
        /* ========== LOGO ========== */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .logo-img {
            height: 45px;
            width: auto;
            display: block;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .logo-text span {
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Navigation Menu */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 32px;
        }
        
        .nav-menu a {
            text-decoration: none;
            color: #cbd5e1;
            font-weight: 500;
            transition: 0.3s;
            font-size: 15px;
        }
        
        .nav-menu a:hover, .nav-menu a.active { color: #f59e0b; }
        
        .has-dropdown { position: relative; }
        
        .submenu {
            position: absolute;
            top: 100%;
            left: 0;
            background: #1e293b;
            min-width: 240px;
            border-radius: 12px;
            padding: 12px 0;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
            z-index: 100;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .has-dropdown:hover .submenu { opacity: 1; visibility: visible; }
        
        .submenu li { list-style: none; }
        
        .submenu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            font-size: 14px;
        }
        
        .submenu li a:hover { background: rgba(245,158,11,0.1); padding-left: 25px; }
        
        .has-dropdown > a::after {
            content: '▼';
            font-size: 10px;
            margin-left: 5px;
            display: inline-block;
        }
        
        .btn-reservasi {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            padding: 8px 20px;
            border-radius: 40px;
        }
        
        .lang-switch { display: flex; gap: 10px; }
        
        .lang-btn {
            background: rgba(255,255,255,0.1);
            padding: 6px 14px;
            border-radius: 30px;
            text-decoration: none;
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 600;
        }
        
        .lang-btn.active {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
        }
        
        .menu-toggle {
            display: none;
            font-size: 24px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }
        
        /* ========== FLOATING WHATSAPP ========== */
        .floating-wa {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            z-index: 999;
            transition: 0.3s;
            animation: bounce 2s ease infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .floating-wa:hover { transform: scale(1.1); animation: none; }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            
            .nav-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                background: #1e293b;
                padding: 20px;
                border-radius: 16px;
                margin-top: 15px;
                text-align: center;
                position: absolute;
                top: 100%;
                left: 0;
                z-index: 999;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            }
            
            .nav-menu.active { display: flex; }
            
            .has-dropdown { width: 100%; }
            
            .has-dropdown > a {
                display: flex;
                justify-content: space-between;
                width: 100%;
                padding: 12px 20px;
            }
            
            .has-dropdown > a::after { font-size: 12px; transition: transform 0.3s; }
            .has-dropdown.open > a::after { transform: rotate(180deg); }
            
            .submenu {
                position: static;
                opacity: 1;
                visibility: visible;
                display: none;
                background: rgba(255,255,255,0.05);
                box-shadow: none;
                padding-left: 20px;
                margin-top: 10px;
                width: 100%;
                border-radius: 12px;
            }
            
            .has-dropdown.open .submenu { display: block; }
            .submenu li a { justify-content: center; }
            
            .logo-img {
                height: 35px;
            }
            
            .logo-text {
                font-size: 18px;
            }
            
            .container { padding: 0 16px; }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="container">
        <div class="header-flex">
            <!-- LOGO: Gambar + Teks -->
            <a href="<?= SITE_URL ?>" class="logo">
                <img src="<?= SITE_URL ?>assets/images/logo.png" alt="Lin Kim Guide" class="logo-img" onerror="this.style.display='none'">
                <span class="logo-text">Lin Kim <span>Guide</span></span>
            </a>
            
            <button class="menu-toggle" id="menuToggle">☰</button>
            
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= SITE_URL ?>" <?= $page_name == 'index' ? 'class="active"' : '' ?>><?= __('Beranda', 'Home') ?></a></li>
                <li class="has-dropdown">
                    <a href="#"><?= __('Layanan', 'Services') ?></a>
                    <ul class="submenu">
                        <li><a href="<?= SITE_URL ?>speedboat.php"><?= __('Speedboat Carter', 'Speedboat Charter') ?></a></li>
                        <li><a href="<?= SITE_URL ?>snorkeling.php"><?= __('Snorkeling Trip', 'Snorkeling Trip') ?></a></li>
                        <li><a href="<?= SITE_URL ?>trekking-rinjani.php"><?= __('Trekking Rinjani', 'Trekking Rinjani') ?></a></li>
                        <li><a href="<?= SITE_URL ?>airport-pickup.php"><?= __('Airport Pickup', 'Airport Pickup') ?></a></li>
                        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin: 8px 0;"></li>
                        <li><a href="<?= SITE_URL ?>tour-sasak.php"><?= __('Sasak Tour', 'Sasak Tour') ?></a></li>
                        <li><a href="<?= SITE_URL ?>tour-pink-beach.php"><?= __('Pink Beach Tour', 'Pink Beach Tour') ?></a></li>
                        <li><a href="<?= SITE_URL ?>tour-senaru-sembalun.php"><?= __('Senaru & Sembalun', 'Senaru & Sembalun') ?></a></li>
                    </ul>
                </li>
                <li><a href="<?= SITE_URL ?>contact.php" <?= $page_name == 'contact' ? 'class="active"' : '' ?>><?= __('Kontak', 'Contact') ?></a></li>
                <li><a href="<?= SITE_URL ?>booking.php" class="btn-reservasi"><?= __('Reservasi', 'Booking') ?></a></li>
            </ul>
            
            <div class="lang-switch">
                <a href="?lang=id" class="lang-btn <?= $lang == 'id' ? 'active' : '' ?>">🇮🇩 ID</a>
                <a href="?lang=en" class="lang-btn <?= $lang == 'en' ? 'active' : '' ?>">🇬🇧 EN</a>
            </div>
        </div>
    </div>
</header>

<main id="main-content">

<script>
    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            navMenu.classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        });
    }
    
    // Perbaikan DROPDOWN untuk Touch/HP
    const dropdowns = document.querySelectorAll('.has-dropdown');
    
    dropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        
        link.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                e.stopPropagation();
                
                dropdowns.forEach(other => {
                    if (other !== dropdown && other.classList.contains('open')) {
                        other.classList.remove('open');
                    }
                });
                
                dropdown.classList.toggle('open');
            }
        });
    });
    
    // Tutup menu jika klik di luar
    document.addEventListener('click', function(event) {
        if (navMenu && navMenu.classList.contains('active')) {
            const isClickInside = navMenu.contains(event.target) || menuToggle.contains(event.target);
            if (!isClickInside) {
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    });
    
    // Tutup dropdown saat resize ke desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove('open');
            });
        }
    });
    
    // FAQ toggle
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', function() {
                item.classList.toggle('active');
            });
        }
    });
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '' && href !== 'javascript:void(0)') {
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