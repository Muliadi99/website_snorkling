<?php
// ============================================
// LIN KIM GUIDE - FUNGSI GLOBAL
// ============================================

/**
 * Clean input untuk security (XSS prevention)
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Format harga ke Rupiah
 */
function format_price($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

/**
 * SEO Friendly URL (slug)
 */
function create_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Potong teks untuk meta description
 */
function truncate_text($text, $length = 155) {
    if (strlen($text) > $length) {
        $text = substr($text, 0, strpos($text, ' ', $length)) . '...';
    }
    return $text;
}

/**
 * Get current page name
 */
function current_page() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Check if mobile device
 */
function is_mobile() {
    return preg_match('/(android|iphone|ipad|tablet|mobile)/i', $_SERVER['HTTP_USER_AGENT']);
}

/**
 * Multi language helper
 */
function __($id, $en) {
    global $lang;
    return $lang == 'id' ? $id : $en;
}

/**
 * Generate random booking ID
 */
function generate_booking_id() {
    return 'LKG' . date('Ymd') . rand(1000, 9999);
}

/**
 * Get current year for copyright
 */
function current_year() {
    return date('Y');
}

/**
 * Send WhatsApp link
 */
function wa_link($message = '') {
    $text = urlencode($message);
    return "https://wa.me/" . WA_NUMBER . "?text=" . $text;
}
?>