<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['slug'] ?? '')));
$s = $slug ? service($slug) : null;
if (!$s) {
  http_response_code(404);
  require __DIR__ . '/404.php';
  exit;
}

$team = site_data()['teams'][$s['team']];
$teamUrl = page_url($team['page']);
$crumbs = [['Home', page_url()], ['Services', page_url('services')], [$team['name'], $teamUrl], [$s['name'], service_url($slug)]];
$process = $s['team'] === 'digital'
  ? [['Free consultation', 'We understand your business, goals and current setup.'], ['Custom proposal', 'A clear plan and quote built around your goals — not a fixed package.'], ['Launch & manage', 'Your dedicated team sets everything up and runs it day to day.'], ['Report & improve', 'Plain-language reporting and ongoing optimisation.']]
  : [['Share your brief', 'Tell us the occasion, city, date, audience and budget.'], ['Concept & quote', 'Theme, layout and a detailed quote after reviewing your brief.'], ['Plan & produce', 'Vendors, fabrication, branding, permissions and logistics handled.'], ['Execute & capture', 'Our team runs it on the ground — with photo and video coverage.']];

$related = array_slice(array_filter(services($s['team']), fn($k) => $k !== $slug, ARRAY_FILTER_USE_KEY), 0, 3, true);
$page = [
  'title' => $s['meta_title'],
  'description' => mb_strimwidth($s['intro'], 0, 158, '…'),
  'active' => 'services',
  'schema' => [
    breadcrumb_schema($crumbs),
    faq_schema($s['faqs']),
    [
      '@context' => 'https://schema.org',
      '@type' => 'Service',
      'name' => $s['name'],
      'serviceType' => $s['name'],
      'description' => $s['intro'],
      'provider' => ['@id' => rtrim(site_origin(), '/') . '/#organization'],
      'areaServed' => ['Panchkula', 'Chandigarh', 'Mohali', 'India'],
      'url' => abs_url(service_url($slug))
    ],
  ],
];

/* Website Development has its own page design (includes/web-dev-page.php) */
if ($slug === 'website-development') {
  $page['body_class'] = 'wdv';
  $page['styles'] = ['css/web-dev.css'];
  $page['scripts'] = ['js/web-dev.js'];
  require __DIR__ . '/includes/web-dev-page.php';
  exit;
}

/* Video Shoots & Editing has its own page design (includes/video-page.php) */
if ($slug === 'video-editing') {
  $page['body_class'] = 'vdo';
  $page['styles'] = ['css/video.css'];
  $page['scripts'] = ['js/video.js'];
  require __DIR__ . '/includes/video-page.php';
  exit;
}

/* UGC Video Creation has its own page design (includes/ugc-page.php) */
if ($slug === 'ugc-video-creation') {
  $page['body_class'] = 'ugc';
  $page['styles'] = ['css/ugc.css'];
  $page['scripts'] = ['js/ugc.js'];
  require __DIR__ . '/includes/ugc-page.php';
  exit;
}

/* Social Media Marketing has its own page design (includes/social-page.php) */
if ($slug === 'social-media-marketing') {
  $page['body_class'] = 'smm';
  $page['styles'] = ['css/social.css'];
  $page['scripts'] = ['js/social.js'];
  require __DIR__ . '/includes/social-page.php';
  exit;
}

/* Performance Marketing has its own page design (includes/perf-page.php) */
if ($slug === 'performance-marketing') {
  $page['body_class'] = 'pmk';
  $page['styles'] = ['css/perf.css'];
  $page['scripts'] = ['js/perf.js'];
  require __DIR__ . '/includes/perf-page.php';
  exit;
}

/* Graphic Design & Branding has its own page design (includes/graphic-page.php) */
if ($slug === 'graphic-design') {
  $page['body_class'] = 'gdp';
  $page['styles'] = ['css/graphic.css'];
  $page['scripts'] = ['js/graphic.js'];
  require __DIR__ . '/includes/graphic-page.php';
  exit;
}

/* SEO Services has its own page design (includes/seo-page.php) */
if ($slug === 'seo-services') {
  $page['body_class'] = 'seop';
  $page['styles'] = ['css/seo.css'];
  $page['scripts'] = ['js/seo.js'];
  require __DIR__ . '/includes/seo-page.php';
  exit;
}

/* Influencer Marketing has its own page design (includes/influencer-page.php) */
if ($slug === 'influencer-marketing') {
  $page['body_class'] = 'ifm';
  $page['styles'] = ['css/influencer.css'];
  $page['scripts'] = ['js/influencer.js'];
  require __DIR__ . '/includes/influencer-page.php';
  exit;
}

/* AEO (Answer Engine Optimization) has its own page design (includes/aeo-page.php) */
if ($slug === 'aeo-answer-engine-optimization') {
  $page['body_class'] = 'aeop';
  $page['styles'] = ['css/aeo.css'];
  $page['scripts'] = ['js/aeo.js'];
  require __DIR__ . '/includes/aeo-page.php';
  exit;
}

/* GEO (Generative Engine Optimization) has its own page design (includes/geo-page.php) */
if ($slug === 'geo-generative-engine-optimization') {
  $page['body_class'] = 'geop';
  $page['styles'] = ['css/geo.css'];
  $page['scripts'] = ['js/geo.js'];
  require __DIR__ . '/includes/geo-page.php';
  exit;
}

/* Store Launch Events has its own page design (includes/store-launch-page.php) */
if ($slug === 'store-launch-events') {
  $page['body_class'] = 'slp';
  $page['styles'] = ['css/store-launch.css'];
  $page['scripts'] = ['js/store-launch.js'];
  require __DIR__ . '/includes/store-launch-page.php';
  exit;
}

/* Product Launch Events has its own page design (includes/product-launch-page.php) */
if ($slug === 'product-launch-events') {
  $page['body_class'] = 'pdlp';
  $page['styles'] = ['css/product-launch.css'];
  $page['scripts'] = ['js/product-launch.js'];
  require __DIR__ . '/includes/product-launch-page.php';
  exit;
}

/* Wedding Planning has its own page design (includes/wedding-page.php) */
if ($slug === 'wedding-planning') {
  $page['body_class'] = 'wedp';
  $page['styles'] = ['css/wedding.css'];
  $page['scripts'] = ['js/wedding.js'];
  require __DIR__ . '/includes/wedding-page.php';
  exit;
}

/* Visual Merchandising has its own page design (includes/visual-merch-page.php) */
if ($slug === 'visual-merchandising') {
  $page['body_class'] = 'vmp';
  $page['styles'] = ['css/visual-merch.css'];
  $page['scripts'] = ['js/visual-merch.js'];
  require __DIR__ . '/includes/visual-merch-page.php';
  exit;
}

/* Thermocol 3D Structures has its own page design (includes/thermocol-page.php) */
if ($slug === 'thermocol-3d-structures') {
  $page['body_class'] = 'tcp';
  $page['styles'] = ['css/thermocol.css'];
  $page['scripts'] = ['js/thermocol.js'];
  require __DIR__ . '/includes/thermocol-page.php';
  exit;
}

/* BTL Activation has its own page design (includes/btl-page.php) */
if ($slug === 'btl-activation') {
  $page['body_class'] = 'btlp';
  $page['styles'] = ['css/btl.css'];
  $page['scripts'] = ['js/btl.js'];
  require __DIR__ . '/includes/btl-page.php';
  exit;
}

/* OOH Advertising, Vehicle Branding, Exhibition Stall Design, Brand Merchandise and
   Campus Activation have their own page designs (includes/ooh-page.php, vehicle-page.php,
   stall-page.php, merch-page.php, campus-page.php). They share includes/ev-kit.php,
   css/ev-kit.css and js/ev-kit.js. */
$ekPages = ['ooh-advertising' => 'ooh', 'vehicle-branding' => 'vehicle', 'exhibition-stall-design' => 'stall', 'brand-merchandise' => 'merch', 'campus-activation' => 'campus'];
if (isset($ekPages[$slug])) {
  $ekKey = $ekPages[$slug];
  $page['body_class'] = 'ekp ek-' . $ekKey;
  $page['styles'] = ['css/ev-kit.css', 'css/' . $ekKey . '.css'];
  $page['scripts'] = ['js/ev-kit.js', 'js/' . $ekKey . '.js'];
  require __DIR__ . '/includes/ev-kit.php';
  require __DIR__ . '/includes/' . $ekKey . '-page.php';
  exit;
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($slug === 'video-editing'):
  /* Video hero — replace assets/video/v1..v10.mp4 with your own vertical reels (9:16, muted, a few seconds each) */
  $vcols = [
    'up' => [['v1', 'Reels', 'Beauty edit'], ['v3', 'Behind the scenes', 'Content day'], ['v5', 'Event', 'Activation recap'], ['v9', 'Drone', 'City b-roll']],
    'down' => [['v2', 'Instagram', 'Brand shoot'], ['v4', 'Shorts', 'Product story'], ['v7', 'Launch', 'Night promo'], ['v6', 'UGC', 'Testimonial']],
    'up2' => [['v8', 'Social Ads', 'Fashion ad'], ['v10', 'YouTube', 'Aerial intro'], ['v1', 'Reels', 'Hook first'], ['v3', 'BTS', 'On set']],
  ];
  ?>
  <section class="vhero">
    <div class="vh-glow" aria-hidden="true"></div>
    <div class="container vh-grid">
      <div class="vh-copy">
        <?= breadcrumbs($crumbs) ?>
        <span class="vh-badge">Currently booking new clients</span>
        <h1 class="vh-title"><span class="kicker"><?= e($s['h1']) ?></span><span class="big">We shoot. We edit.<br><em>You
              grow.</em></span></h1>
        <p class="vh-sub"><?= e($s['intro']) ?></p>
        <div class="vh-ctas">
          <a class="btn-coral magnetic" href="#enquire"><?= e($s['cta']) ?>   <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <a class="vh-link" href="#included">What’s included <?= icon('arrow-right', 'ic ic-sm') ?></a>
        </div>
        <a class="vh-rating" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
          <span class="g">G</span>
          <span><span
              class="stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?>/5</b> ·
            <?= (int) config('reviews_count') ?>+ Google reviews</span>
        </a>
      </div>
      <div class="vh-cols" aria-hidden="true">
        <?php foreach ($vcols as $dir => $clips): ?>
          <div class="vh-col <?= $dir === 'down' ? 'down' : 'up' ?>">
            <?php for ($r = 0; $r < 2; $r++): ?>
              <div class="vh-set">
                <?php foreach ($clips as [$v, $tag, $cap]): ?>
                  <figure class="vh-card">
                    <video src="<?= e(asset("video/$v.mp4")) ?>" poster="<?= e(asset("video/$v.jpg")) ?>" muted loop playsinline
                      autoplay preload="metadata"></video>
                    <span class="vh-tag"><i></i><?= e($tag) ?></span>
                    <figcaption><?= e($cap) ?></figcaption>
                    <span class="vh-bar"><i></i></span>
                  </figure>
                <?php endforeach; ?>
              </div>
            <?php endfor; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php else: ?>
  <section class="page-hero">
    <span class="bg-word" aria-hidden="true"><?= e(strtoupper($team['short'])) ?></span>
    <div class="container">
      <?= breadcrumbs($crumbs) ?>
      <div class="page-hero-grid">
        <div>
          <div class="hero-pills"><span class="pill"><?= icon($s['icon'], 'ic ic-xs') ?>
              <?= e($team['name']) ?></span><span class="pill pill-tag"><?= e($s['tag']) ?></span></div>
          <h1><?= e($s['h1']) ?></h1>
          <?php if (!empty($s['hook'])): ?>
            <p class="hook"><?= e($s['hook']) ?></p><?php endif; ?>
          <p class="lead"><?= e($s['intro']) ?></p>
          <div class="btn-row" style="margin-top:28px">
            <a class="btn btn-primary" href="#enquire"><?= e($s['cta']) ?>   <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <a class="btn btn-ghost" href="#included">What’s included</a>
          </div>
          <div style="margin-top:26px"><?= rating_badge() ?></div>
        </div>
        <div class="hero-img"><img class="floaty" src="<?= e(img3d($s['img'])) ?>" alt="<?= e($s['name']) ?>" width="800"
            height="640" fetchpriority="high"></div>
      </div>
    </div>
  </section>
<?php endif; ?>

<section class="section">
  <div class="container split">
    <div class="reveal">
      <span class="eyebrow"><i></i>The problem</span>
      <h2><?= e($s['problem_title']) ?></h2>
      <?php if (!empty($s['problem_note'])): ?>
        <div class="note-quote"><?= icon('quote') ?><span><?= e($s['problem_note']) ?></span></div>
      <?php else: ?>
        <p class="lead">Sound familiar? You’re not alone — and it’s fixable with the right plan and the right team.</p>
      <?php endif; ?>
    </div>
    <ul class="problem-list">
      <?php foreach ($s['problems'] as $p): ?>
        <li class="reveal"><?= icon('x-circle', 'ic ic-sm') ?><span><?= e($p) ?></span></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" id="included">
  <div class="container">
    <?= section_head('What’s included', e($s['offer_title'])) ?>
    <div class="offer-grid<?= count($s['offers']) % 4 === 0 ? ' cols-4' : '' ?>">
      <?php foreach ($s['offers'] as $i => [$t, $d]): ?>
        <div class="offer tilt reveal"><span class="n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="why-box">
      <div class="why-side reveal">
        <div>
          <span class="eyebrow light"><i></i>Why Hashtag Media</span>
          <div class="big"><?= e(config('rating')) ?>★</div>
          <p style="margin:6px 0 0;color:#e8e4ff">Rated by <?= (int) config('reviews_count') ?>+ clients on Google ·
            Panchkula since <?= (int) config('since') ?></p>
        </div>
        <img src="<?= e(img3d($team['img'])) ?>" alt="" loading="lazy" width="800" height="640">
      </div>
      <div>
        <h2 class="reveal" style="font-size:clamp(1.6rem,2.6vw,2.2rem)"><?= e($s['why_title']) ?></h2>
        <ul class="why-list">
          <?php foreach ($s['why'] as $w): ?>
            <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span><?= e($w) ?></span></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section tight">
  <div class="container">
    <?= section_head('Our process', 'How we get it <span class="grad-text">done</span>') ?>
    <ol class="process process-wrap">
      <?php foreach ($process as [$t, $d]): ?>
        <li class="reveal"><strong><?= e($t) ?></strong><span><?= e($d) ?></span></li><?php endforeach; ?>
    </ol>
  </div>
</section>

<?= faq_block($s['faqs']) ?>

<section class="section" id="enquire">
  <div class="container enquiry-wrap">
    <div class="enquiry-copy reveal">
      <span class="eyebrow"><i></i>Custom quote</span>
      <h2><?= e($s['cta']) ?></h2>
      <p class="lead">Share a few details and our <?= e(strtolower($team['name'])) ?> team will get back with a plan and
        a custom quote for <?= e($s['name']) ?>.</p>
      <ul>
        <li><?= icon('check-circle', 'ic ic-sm') ?> No fixed packages — priced to your goals</li>
        <li><?= icon('check-circle', 'ic ic-sm') ?> A dedicated team from day one</li>
        <li><?= icon('check-circle', 'ic ic-sm') ?> Clients across Panchkula, Tricity &amp; pan India</li>
      </ul>
    </div>
    <?= enquiry_form(['id' => 'enquire-form', 'service' => $s['name'], 'page' => $s['name'], 'button' => $s['cta']]) ?>
  </div>
</section>

<?php if ($related): ?>
  <section class="section related" style="padding-top:20px">
    <div class="container">
      <?= section_head('Related', 'More from our <span class="grad-text">' . e(strtolower($team['name'])) . '</span> team') ?>
      <div class="svc-grid"><?php foreach ($related as $k => $r)
        echo svc_card($k, $r); ?></div>
    </div>
  </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>