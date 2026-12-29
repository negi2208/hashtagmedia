<?php
/** @var array $page  keys: title, description, active, schema[], og_image, home(bool), canonical, body_class */
$page = $page ?? [];
$title = $page['title'] ?? (config('site_name') . ' | ' . config('tagline'));
$desc = $page['description'] ?? 'Hashtag Media is a digital marketing and event management company in Sector 16, Panchkula — social media, performance marketing, SEO, websites, video, events, activations and more. Rated 4.8★ on Google.';
$active = $page['active'] ?? '';
$isHome = !empty($page['home']);
$canonical = $page['canonical'] ?? abs_url(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
$og = abs_url($page['og_image'] ?? url('assets/img/og-image.jpg'));
$digital = services('digital');
$events = services('events');

$orgSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'ProfessionalService',
  '@id' => rtrim(site_origin(), '/') . '/#organization',
  'name' => config('legal_name'),
  'alternateName' => config('site_name'),
  'url' => rtrim(site_origin(), '/') . '/',
  'logo' => abs_url(url('assets/img/Hashtag-Logo.png')),
  'image' => $og,
  'description' => $desc,
  'foundingDate' => (string) config('since'),
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => '2nd Floor, SCF 261, Sector 16', 'addressLocality' => 'Panchkula', 'addressRegion' => 'Haryana', 'postalCode' => '134113', 'addressCountry' => 'IN'],
  'areaServed' => ['Panchkula', 'Chandigarh', 'Mohali', 'India'],
  'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => config('rating'), 'reviewCount' => config('reviews_count'), 'bestRating' => '5'],
];
if (config('phone')) $orgSchema['telephone'] = config('phone');
if (config('email')) $orgSchema['email'] = config('email');
$same = array_values(array_filter(config('social', [])));
if ($same) $orgSchema['sameAs'] = $same;
$schemas = array_merge([$orgSchema], $page['schema'] ?? []);
?>
<!doctype html>
<html lang="en-IN" class="no-js">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta name="theme-color" content="#1c1b22">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(config('site_name')) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($desc) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($og) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="apple-touch-icon" href="<?= e(asset('img/logo-mark.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..800&family=Geist+Mono:wght@400;500&family=Anton&family=Instrument+Serif:ital@0;1&family=Caveat:wght@500;700&family=Caveat+Brush&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('vendor/lenis/lenis.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/rope.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/footer.css')) ?>">
  <?php if ($isHome): ?><link rel="stylesheet" href="<?= e(asset('css/home.css')) ?>"><?php else: ?><link rel="stylesheet" href="<?= e(asset('css/book.css')) ?>"><?php endif; ?>
  <?php foreach ($page['styles'] ?? [] as $st): ?><link rel="stylesheet" href="<?= e(asset($st)) ?>"><?php endforeach; ?>
  <script>
    /* JS flag + loading state (the preloader / book intro waits for this) */
    (function (h) {
      h.classList.replace('no-js', 'js');
      h.classList.add('is-loading');
      if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) h.classList.add('reduce-motion');
      /* Book intro (every page): when the site is opened fresh or refreshed — not when you come from another page of this site.
         When it plays, the page starts at the top: the browser must not jump back to where you were before the refresh. */
      try {
        var nav = (performance.getEntriesByType && performance.getEntriesByType('navigation')[0]) || {};
        var type = nav.type || (performance.navigation && performance.navigation.type === 1 ? 'reload' : 'navigate');
        var internal = !!document.referrer && new URL(document.referrer).host === location.host;
        if (type === 'back_forward' || (type !== 'reload' && (internal || location.hash))) h.classList.add('skip-book');
        else if (!h.classList.contains('reduce-motion') && 'scrollRestoration' in history) history.scrollRestoration = 'manual';
      } catch (e) {}
    })(document.documentElement);
  </script>
  <?php foreach ($schemas as $schemaItem): ?>
  <script type="application/ld+json"><?= json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  <?php endforeach; ?>
</head>

<body class="<?= e(trim(($page['body_class'] ?? '') . ($isHome ? ' is-home' : ' is-inner'))) ?>">
  <?php if (!$isHome): ?>
  <!-- ============ Preloader (inner pages): animated logo + counter, then the curtain lifts ============ -->
  <div class="intro" id="intro" aria-hidden="true">
    <div class="intro-logo">
      <?= file_get_contents(APP_ROOT . '/includes/logo-cube.svg') ?>
      <div class="intro-word"><img src="<?= e(asset('img/logo-word.png')) ?>" alt="" width="820" height="171"></div>
    </div>
    <div class="intro-meta"><span>Media &amp; Entertainment India · Est. <?= (int) config('since') ?></span><span class="intro-count"><b data-intro-count>00</b>%</span></div>
    <span class="intro-bar"><i data-intro-bar></i></span>
  </div>
  <!-- ============ Book intro (inner pages): fresh open / refresh only — book.js ============ -->
  <?php require APP_ROOT . '/includes/book-intro.php'; ?>
  <?php endif; ?>

  <a class="skip-link" href="#main">Skip to content</a>
  <div class="grain" aria-hidden="true"></div>

  <?php
  /* Main menu — same list on desktop and mobile */
  $navItems = [
    ['Home',          page_url(),               'home'],
    ['About',         page_url('about'),        'about'],
    ['Services',      page_url('services'),     'services'],
    ['Career',        page_url('careers'),      'careers'],
    ['Contact',       page_url('contact'),      'contact'],
  ];
  $navActive = in_array($active, ['services', 'digital', 'events'], true) ? 'services' : $active;
  $influencerUrl = service_url('influencer-marketing');
  $gLogo = '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>';
  ?>
  <header class="site-header" id="top">
    <div class="hdr-wrap">
      <nav class="hdr" aria-label="Main">
        <a class="hdr-brand" href="<?= e(page_url()) ?>" aria-label="<?= e(config('site_name')) ?> home">
          <img src="<?= e(asset('img/Hashtag-white-logo.png')) ?>" alt="Hashtag Media &amp; Entertainment India" width="2158" height="472">
        </a>

        <ul class="hdr-links">
          <?php foreach ($navItems as [$label, $href, $key]): ?>
          <li><a href="<?= e($href) ?>" class="<?= $navActive === $key ? 'is-active' : '' ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>

        <div class="hdr-actions">
          <a class="hdr-rating" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" title="See our Google reviews">
            <span class="g"><?= $gLogo ?></span>
            <span class="hr-txt"><b><?= e(config('rating')) ?></b><span class="hr-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><small><?= (int) config('reviews_count') ?> reviews</small></span>
          </a>

          <a class="hdr-infl" href="<?= e($influencerUrl) ?>" aria-label="Influencers">
            <span class="infl-buddy" aria-hidden="true">
              <svg viewBox="0 0 46 42">
                <path d="M23 9c0-4 2-6 5-7" fill="none" stroke="#3a2a12" stroke-width="1.6" stroke-linecap="round"/>
                <ellipse cx="29.5" cy="2.8" rx="3.4" ry="2.2" fill="#3ddc97" stroke="#3a2a12" stroke-width="1.2" transform="rotate(-20 29.5 2.8)"/>
                <g class="bd-wave"><path d="M7 28c-3-3-4-7-2-10" fill="none" stroke="#3a2a12" stroke-width="1.6" stroke-linecap="round"/><circle cx="5" cy="15.5" r="3.6" fill="#ffc94d" stroke="#3a2a12" stroke-width="1.5"/></g>
                <path d="M5 42C5 21 12 9 23 9s18 12 18 33z" fill="#ffc94d" stroke="#3a2a12" stroke-width="1.8"/>
                <g class="bd-eyes">
                  <ellipse cx="17" cy="24" rx="5" ry="5.6" fill="#fff" stroke="#3a2a12" stroke-width="1.2"/>
                  <ellipse cx="29" cy="24" rx="5" ry="5.6" fill="#fff" stroke="#3a2a12" stroke-width="1.2"/>
                  <g class="bd-pupils"><circle cx="17" cy="25" r="2.6" fill="#1b1422"/><circle cx="29" cy="25" r="2.6" fill="#1b1422"/><circle cx="18" cy="24" r=".9" fill="#fff"/><circle cx="30" cy="24" r=".9" fill="#fff"/></g>
                </g>
                <ellipse cx="11.5" cy="32" rx="2.6" ry="1.6" fill="#ff8fab"/>
                <ellipse cx="34.5" cy="32" rx="2.6" ry="1.6" fill="#ff8fab"/>
                <path d="M20 32q3 3 6 0" fill="none" stroke="#3a2a12" stroke-width="1.6" stroke-linecap="round"/>
              </svg>
            </span>
            <span class="infl-hi" aria-hidden="true">Hi!</span>
            <span class="infl-btn">
              <svg class="infl-heart" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 4.5 6.9 4.5c2.1 0 3.6 1.1 5.1 2.9 1.5-1.8 3-2.9 5.1-2.9 3.9 0 6 3.9 4.5 7.3C19.5 16.4 12 21 12 21z"/></svg>
              <span class="infl-txt">Influencers</span>
              <span class="infl-arrow"><?= icon('arrow-right', 'ic ic-sm') ?></span>
            </span>
            <span class="infl-paws" aria-hidden="true"><i></i><i></i></span>
          </a>

          <button class="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu"><span></span><span></span></button>
        </div>
      </nav>
    </div>
  </header>

  <div class="mobile-menu" id="mobile-menu" hidden>
    <div class="mm-inner">
      <div class="mm-top">
        <a class="hdr-brand" href="<?= e(page_url()) ?>"><img src="<?= e(asset('img/Hashtag-white-logo.png')) ?>" alt="Hashtag Media" width="2158" height="472"></a>
        <button class="mm-close" type="button" aria-label="Close menu"><?= icon('x') ?></button>
      </div>
      <?php foreach ($navItems as $i => [$label, $href, $key]): ?>
      <a class="mm-link<?= $navActive === $key ? ' is-active' : '' ?>" href="<?= e($href) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="mm-infl" href="<?= e($influencerUrl) ?>"><svg class="infl-heart" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 4.5 6.9 4.5c2.1 0 3.6 1.1 5.1 2.9 1.5-1.8 3-2.9 5.1-2.9 3.9 0 6 3.9 4.5 7.3C19.5 16.4 12 21 12 21z"/></svg> Influencers <span class="infl-arrow"><?= icon('arrow-right', 'ic ic-sm') ?></span></a>
      <a class="mm-rating" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"><span class="g"><?= $gLogo ?></span><b><?= e(config('rating')) ?></b><span class="hr-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><small><?= (int) config('reviews_count') ?> Google reviews</small></a>
    </div>
  </div>

  <main id="main">
