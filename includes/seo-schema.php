<?php
// ============================================
// LIN KIM GUIDE - SCHEMA.ORG JSON-LD
// Untuk meningkatkan SEO (Rich Snippets)
// UPDATE: Harga sesuai terbaru
// ============================================
?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "TravelAgency",
    "@id": "<?= SITE_URL ?>#organization",
    "name": "Lin Kim Guide",
    "url": "<?= SITE_URL ?>",
    "logo": "<?= SITE_URL ?>assets/images/logo.png",
    "description": "<?= addslashes(SITE_NAME . ' - Layanan speedboat, snorkeling, private boat, dan tour wisata di Lombok & Bali.') ?>",
    "telephone": "+62<?= SITE_PHONE ?>",
    "email": "<?= SITE_EMAIL ?>",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Jl. Raya Senggigi, Malaka",
        "addressLocality": "Lombok Utara",
        "addressRegion": "NTB",
        "postalCode": "83117",
        "addressCountry": "ID"
    },
    "priceRange": "Rp150.000 - Rp15.000.000",
    "openingHours": "Mo-Su 08:00-20:00",
    "sameAs": [
        "<?= SOCIAL_INSTAGRAM ?>",
        "<?= SOCIAL_FACEBOOK ?>",
        "<?= SOCIAL_TIKTOK ?>",
        "<?= SOCIAL_YOUTUBE ?>"
    ],
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Layanan Wisata Lombok & Bali",
        "itemListElement": [
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Speedboat Antar Jemput 3 Gili",
                    "price": "1000000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Sunset Trip + Snorkeling",
                    "price": "1200000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Sunrise Trip + Snorkeling",
                    "price": "1400000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Snorkeling + Cidomo + Fast Boat",
                    "price": "2750000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Trekking Rinjani 2D1N",
                    "price": "2500000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Sasak Tour",
                    "price": "1800000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "One Day Tour Pantai Pink",
                    "price": "2500000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Senaru & Sembalun Tour",
                    "price": "350000",
                    "priceCurrency": "IDR"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Airport Pickup Lombok",
                    "price": "200000",
                    "priceCurrency": "IDR"
                }
            }
        ]
    },
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "ratingCount": "127",
        "bestRating": "5",
        "worstRating": "1"
    }
}
</script>

<!-- LocalBusiness Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Lin Kim Guide",
    "image": "<?= SITE_URL ?>assets/images/hero-image.jpg",
    "priceRange": "$$",
    "servesCuisine": "Travel & Tour",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Jl. Raya Senggigi, Malaka",
        "addressLocality": "Lombok Utara",
        "addressRegion": "NTB",
        "postalCode": "83117",
        "addressCountry": "ID"
    },
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "ratingCount": "127"
    }
}
</script>

<!-- Breadcrumb Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Beranda",
            "item": "<?= SITE_URL ?>"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "<?= ucfirst(basename($_SERVER['PHP_SELF'], '.php')) ?>",
            "item": "<?= SITE_URL . basename($_SERVER['PHP_SELF']) ?>"
        }
    ]
}
</script>

<!-- Website Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "Lin Kim Guide",
    "url": "<?= SITE_URL ?>",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "<?= SITE_URL ?>?search={search_term_string}",
        "query-input": "required name=search_term_string"
    }
}
</script>