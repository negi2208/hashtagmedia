<?php
/**
 * ================================================================
 *  SITE SETTINGS — edit this file after uploading.
 *  Empty values ('') are simply hidden on the website.
 * ================================================================
 */
return [

    // ---- Business details -------------------------------------
    'site_name' => 'Hashtag Media',
    'legal_name' => 'Hashtag Media and Entertainment India',
    'tagline' => 'Digital Marketing & Event Management Company in Panchkula',
    'since' => 2018,
    'address' => '2nd Floor, SCF 261, Sector 16, Panchkula, Haryana 134113',
    'map_query' => 'Hashtag Media and Entertainment India, SCF 261, Sector 16, Panchkula, Haryana 134113',

    // CHANGE ME — fill these in (left empty = hidden on the site)
    'phone' => '',            // e.g. '+91 98xxx xxxxx'
    'whatsapp' => '',            // digits only with country code, e.g. '9198xxxxxxxx'
    'email' => '',            // e.g. 'info@yourdomain.com'
    'hours' => '',            // e.g. 'Mon – Sat, 10:00 AM – 7:00 PM'
    'careers_email' => '',            // shown on the careers page (optional)

    // Google rating shown across the site
    'rating' => '4.8',
    'reviews_count' => 123,
    'google_reviews_url' => 'https://www.google.com/search?q=Hashtag+Media+and+Entertainment+India+Panchkula+reviews',

    // Social links (leave '' to hide)
    'social' => [
        'instagram' => '',
        'facebook' => '',
        'linkedin' => '',
        'youtube' => '',
    ],

    // ---- Website URL ------------------------------------------
    // Leave '' to auto-detect. Set full URL for correct SEO tags, e.g. 'https://hashtaggroup.co.in'
    'site_url' => '',
    // true = clean URLs like /services/seo-services (needs .htaccess / Apache mod_rewrite)
    'pretty_urls' => true,

    // ---- Admin panel (/admin) ---------------------------------
    // CHANGE THE PASSWORD before going live!
    'admin_user' => 'admin',
    'admin_pass' => 'Hashtag@2026',

    // ---- Database ---------------------------------------------
    // 'sqlite' works with zero setup (file is stored in /storage).
    // To use MySQL (e.g. InfinityFree / cPanel), set driver to 'mysql' and fill the details.
    'db' => [
        'driver' => 'sqlite',
        'sqlite_path' => __DIR__ . '/storage/database.sqlite',
        'host' => 'localhost',
        'name' => '',
        'user' => '',
        'pass' => '',
    ],

    // ---- Email alerts for new enquiries / applications ----------
    // Uses PHP mail(). Many free hosts (InfinityFree) block mail(); leave false there —
    // everything is always saved in the admin panel anyway.
    'send_mail' => false,
    'notify_email' => '',
];
